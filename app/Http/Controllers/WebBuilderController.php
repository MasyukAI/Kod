<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Kod;
use Aws\S3\PostObjectV4;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class WebBuilderController
{
    public function show(Kod $kod, Action $action): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        // $this->authorize('view', $web_page)

        $pageTitle = $action->name.' - < '.$kod->fullKodWithSpaces.' >';

        return view('web.builder', [
            'presignUrl' => route('web.builder.presign', ['actionId' => $action->id]),
            'pageTitle' => $pageTitle,
            'projectData' => $action->message,
            'actionUrl' => route('web.builder.update', ['kod' => $kod->id, 'action' => $action->id]),
        ]);
    }

    public function update(Request $request, Kod $kod, Action $action)
    {
        // $this->authorize('update', $web_page);

        $data = $request->validate([
            'projectData' => ['required'],
        ]);

        $action->update(['message' => $data['projectData']]);

        $this->forgetCache($kod);

        return response()->json(['status' => 'ok']);
    }

    public function presign(Request $request, string $actionId)
    {
        Log::info('Presign request received', [
            'mime' => $request->mime,
            'ext' => $request->ext,
            'environment' => app()->environment(),
        ]);

        try {
            $request->validate([
                'mime' => ['required', 'string'],
                'ext' => ['required', 'string', 'max:10'],
            ]);

            // Determine which disk to use based on environment
            $isProduction = app()->environment('production');
            $disk = $isProduction ? 'cloud' : 'public';

            Log::info('Storage configuration', [
                'environment' => app()->environment(),
                'using_disk' => $disk,
            ]);

            Log::info($request);

            // Generate unique filename
            $filename = 'actions/'.$actionId.'/'.now()->format('Y-m-').Str::random(5).'.'.$request->ext;

            if ($disk === 'cloud') {
                // Cloud storage (S3/R2) for production
                return $this->generateCloudPresignedUrl($request, $filename);
            }

            // Local storage for development
            return $this->handleLocalStorage($filename);
        } catch (Exception $e) {
            Log::error('Error generating upload URL', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'error' => 'Failed to generate upload URL: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle local file upload
     */
    public function uploadLocal(Request $request)
    {
        try {
            $request->validate([
                'file' => ['required', 'file'],
                'filename' => ['required', 'string'],
            ]);

            $file = $request->file('file');
            $filename = $request->input('filename');

            // Store the file
            $path = Storage::disk('public')->putFileAs(
                dirname((string) $filename),
                $file,
                basename((string) $filename)
            );

            throw_unless($path, Exception::class, 'Failed to store file');

            return response()->json([
                'url' => url('storage/'.$filename),
                'success' => true,
            ]);

        } catch (Exception $e) {
            Log::error('Local upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function forgetCache($record): void
    {
        $kod = $record->sub ? $record->primary->kod : $record->kod;
        $sub = $record->sub ? $record->kod : null;
        $key = 'q_'.$record->country.'$'.$kod.'$'.($sub ?? 'null');

        Cache::forget(Str::lower($key));
    }

    /**
     * Generate a presigned URL for cloud storage (S3/R2)
     */
    private function generateCloudPresignedUrl(Request $request, string $key)
    {
        // Get S3 configuration from filesystems config
        $s3Config = config('filesystems.disks.cloud');

        Log::info('S3 config check', [
            'driver' => $s3Config['driver'] ?? null,
            'bucket_exists' => isset($s3Config['bucket']),
            'region_exists' => isset($s3Config['region']),
            'key_exists' => isset($s3Config['key']),
            'secret_exists' => isset($s3Config['secret']),
            'endpoint_exists' => isset($s3Config['endpoint']),
        ]);

        // Ensure essential S3 configuration exists
        throw_if($s3Config['driver'] !== 's3' || empty($s3Config['bucket']) || empty($s3Config['region']), Exception::class, 'S3 configuration is incomplete. Check cloud disk configuration.');

        // Create S3 client directly rather than using app('aws')
        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => $s3Config['region'],
            'credentials' => [
                'key' => $s3Config['key'],
                'secret' => $s3Config['secret'],
            ],
            'endpoint' => $s3Config['endpoint'] ?? null,
            'use_path_style_endpoint' => $s3Config['use_path_style_endpoint'] ?? false,
        ]);

        Log::info('S3 client created successfully');

        // Short-lived presigned URL
        $expires = '+5 minutes';
        $bucket = $s3Config['bucket'];

        // Add CORS headers for the current request's origin
        $requestOrigin = $request->headers->get('origin') ?: 'https://builder.kod.test';
        $allowedOrigins = [
            'https://builder.kod.test',
            'https://kod.to',
            'https://kod.my',
            'https://*.kod.to',
            'https://*.kod.my',
        ];

        Log::info('CORS configuration', [
            'request_origin' => $requestOrigin,
            'allowed_origins' => $allowedOrigins,
        ]);

        // Generate the presigned POST policy with CORS settings
        $policy = new PostObjectV4(
            $s3Client,
            $bucket,
            [
                'acl' => 'public-read',
                'key' => $key,
                'Content-Type' => $request->mime,
            ],
            [
                ['acl' => 'starts-with', '$acl', 'public-read'],
                ['Content-Type' => 'starts-with', '$Content-Type', ''],
                ['success_action_status' => '201'],
            ],
            $expires
        );

        // Get the form attributes and inputs
        $formAttributes = $policy->getFormAttributes();
        $formInputs = $policy->getFormInputs();

        // Build the public URL for the uploaded file
        $baseUrl = $s3Config['url'] ?? null;
        if (empty($baseUrl)) {
            // Construct the default S3 URL if a custom URL is not provided
            $endpoint = $s3Config['endpoint'] ?? null;
            if ($endpoint) {
                // For custom endpoints (like DigitalOcean Spaces)
                $baseUrl = mb_rtrim((string) $endpoint, '/');
            } else {
                // Standard AWS S3 URL format
                $baseUrl = "https://{$bucket}.s3.{$s3Config['region']}.amazonaws.com";
            }
        }

        $publicUrl = mb_rtrim((string) $baseUrl, '/')."/{$key}";

        Log::info('Cloud presigned URL generated successfully', [
            'action_url' => $formAttributes['action'],
            'key' => $key,
            'public_url' => $publicUrl,
        ]);

        // Return presigned URL info with CORS-specific information
        return response()->json([
            'url' => $formAttributes['action'],
            'fields' => $formInputs,
            'public' => $publicUrl,
            'direct_upload' => true,
            'cors_enabled' => in_array($requestOrigin, $allowedOrigins),
            'origin' => $requestOrigin,
            'storage' => 'cloud',
        ]);
    }

    /**
     * Handle file uploads to local storage (for development)
     */
    private function handleLocalStorage(string $filename)
    {
        // Generate paths
        $storagePath = storage_path('app/public/'.$filename);
        $publicUrl = url('storage/'.$filename);

        // Ensure directory exists
        $directory = dirname($storagePath);
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        Log::info('Local storage configuration', [
            'filename' => $filename,
            'storage_path' => $storagePath,
            'public_url' => $publicUrl,
        ]);

        return response()->json([
            'url' => route('web.builder.upload-local'),
            'fields' => [
                'filename' => $filename,
                '_token' => csrf_token(),
            ],
            'public' => $publicUrl,
            'storage' => 'local',
            'direct_upload' => false,
        ]);
    }
}
