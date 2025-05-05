<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Kod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Aws\S3\PostObjectV4;
use Aws\S3\S3Client;

class WebBuilderController
{
    public function show(Kod $kod, Action $action)
    {
        // $this->authorize('view', $web_page)

        $pageTitle = $action->name . ' - < ' . $kod->fullKodWithSpaces . ' >';

        return view('web.builder', [
            'presignUrl'  => route('web.builder.presign', ['actionId' => $action->id]),
            'pageTitle' =>  $pageTitle,
            'projectData'   => $action->message,
            'actionUrl' => route('web.builder.update', ['kod' => $kod->id, 'action' => $action->id]),
        ]);
    }

    public function update(Request $request, Kod $kod, Action $action)
    {
        // $this->authorize('update', $web_page);

        $data = $request->validate([
            'projectData' => 'required',
        ]);

        $action->update(['message' => $data['projectData']]);

        $this->forgetCache($kod);

        return response()->json(['status' => 'ok']);
    }

    public function presign(Request $request, $actionId)
    {
        \Log::info('Presign request received', [
            'mime' => $request->mime,
            'ext' => $request->ext,
            'environment' => app()->environment()
        ]);

        try {
            $request->validate([
                'mime' => 'required|string',
                'ext'  => 'required|string|max:10',
            ]);
            
            // Determine which disk to use based on environment
            $isProduction = app()->environment('production');
            $disk = $isProduction ? 'cloud' : 'public';
            
            \Log::info('Storage configuration', [
                'environment' => app()->environment(),
                'using_disk' => $disk
            ]);

            \Log::info($request);
            
            // Generate unique filename
            $filename = 'actions/'.$actionId.'/'.now()->format('Y-m-').Str::random(8).'.'.$request->ext;
            
            if ($disk === 'cloud') {
                // Cloud storage (S3/R2) for production
                return $this->generateCloudPresignedUrl($request, $filename);
            } else {
                // Local storage for development
                return $this->handleLocalStorage($request, $filename);
            }
        } catch (\Exception $e) {
            \Log::error('Error generating upload URL', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return response()->json([
                'error' => 'Failed to generate upload URL: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Generate a presigned URL for cloud storage (S3/R2)
     */
    private function generateCloudPresignedUrl(Request $request, string $key)
    {
        // Get S3 configuration from filesystems config
        $s3Config = config('filesystems.disks.cloud');
        
        \Log::info('S3 config check', [
            'driver' => $s3Config['driver'] ?? null,
            'bucket_exists' => isset($s3Config['bucket']),
            'region_exists' => isset($s3Config['region']),
            'key_exists' => isset($s3Config['key']),
            'secret_exists' => isset($s3Config['secret']),
            'endpoint_exists' => isset($s3Config['endpoint']),
        ]);
        
        // Ensure essential S3 configuration exists
        if ($s3Config['driver'] !== 's3' || empty($s3Config['bucket']) || empty($s3Config['region'])) {
            throw new \Exception('S3 configuration is incomplete. Check cloud disk configuration.');
        }
        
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
        
        \Log::info('S3 client created successfully');
        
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
            'https://*.kod.my'
        ];
        
        \Log::info('CORS configuration', [
            'request_origin' => $requestOrigin,
            'allowed_origins' => $allowedOrigins
        ]);
        
        // Generate the presigned POST policy with CORS settings
        $policy = new PostObjectV4(
            $s3Client,
            $bucket,
            [
                'acl'          => 'public-read',
                'key'          => $key,
                'Content-Type' => $request->mime,
            ],
            [
                ['acl'          => 'starts-with', '$acl', 'public-read'],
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
                $baseUrl = rtrim($endpoint, '/');
            } else {
                // Standard AWS S3 URL format
                $baseUrl = "https://{$bucket}.s3.{$s3Config['region']}.amazonaws.com";
            }
        }
        
        $publicUrl = rtrim($baseUrl, '/')."/{$key}";
        
        \Log::info('Cloud presigned URL generated successfully', [
            'action_url' => $formAttributes['action'],
            'key' => $key,
            'public_url' => $publicUrl
        ]);

        // Return presigned URL info with CORS-specific information
        return response()->json([
            'url'    => $formAttributes['action'],
            'fields' => $formInputs,
            'public' => $publicUrl,
            'direct_upload' => true,
            'cors_enabled' => in_array($requestOrigin, $allowedOrigins),
            'origin' => $requestOrigin,
            'storage' => 'cloud'
        ]);
    }
    
    /**
     * Handle file uploads to local storage (for development)
     */
    private function handleLocalStorage(Request $request, string $filename)
    {
        // Generate paths
        $storagePath = storage_path('app/public/' . $filename);
        $publicUrl = url('storage/' . $filename);
        $uploadUrl = url('/api/upload-local');
        
        // Ensure directory exists
        $directory = dirname($storagePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        
        \Log::info('Local storage configuration', [
            'filename' => $filename,
            'storage_path' => $storagePath,
            'public_url' => $publicUrl,
            'upload_url' => $uploadUrl
        ]);
        
        return response()->json([
            'url' => $uploadUrl,
            'fields' => [
                'filename' => $filename,
                '_token' => csrf_token(),
            ],
            'public' => $publicUrl,
            'storage' => 'local',
            'direct_upload' => false
        ]);
    }

    /**
     * Handle file upload via proxy to avoid CORS issues
     */
    public function proxyUpload(Request $request)
    {
        \Log::info('Proxy upload request received');
        
        try {
            $request->validate([
                'file' => 'required|file|max:10240', // 10MB max
                's3_url' => 'required|url',
                's3_fields' => 'required',
                'public_url' => 'required|url',
            ]);
            
            $s3Url = $request->input('s3_url');
            $publicUrl = $request->input('public_url');
            $file = $request->file('file');
            
            // Handle s3_fields which may be JSON string or already decoded array
            $s3Fields = $request->input('s3_fields');
            if (is_string($s3Fields)) {
                $s3Fields = json_decode($s3Fields, true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    \Log::error('Failed to decode s3_fields JSON', [
                        'error' => json_last_error_msg(),
                        's3_fields' => $s3Fields,
                    ]);
                    throw new \Exception('Invalid s3_fields format: ' . json_last_error_msg());
                }
            }
            
            if (!is_array($s3Fields)) {
                throw new \Exception('s3_fields must be a valid JSON object');
            }
            
            \Log::info('Proxy upload details', [
                'url' => $s3Url,
                'fields_count' => count($s3Fields),
                'fields_keys' => array_keys($s3Fields),
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'public_url' => $publicUrl,
            ]);

            // Create multipart request to S3
            $client = new \GuzzleHttp\Client(['timeout' => 30]);
            
            $multipart = [];
            
            // Add all the S3 fields first
            foreach ($s3Fields as $name => $value) {
                $multipart[] = [
                    'name' => $name,
                    'contents' => $value,
                ];
            }
            
            // Add the file last (important for S3)
            $multipart[] = [
                'name' => 'file',
                'contents' => fopen($file->getRealPath(), 'r'),
                'filename' => $file->getClientOriginalName(),
                'headers' => [
                    'Content-Type' => $file->getMimeType(),
                ]
            ];
            
            // Send the request to S3
            $response = $client->post($s3Url, [
                'multipart' => $multipart,
                'http_errors' => false, // Don't throw exceptions on 4xx/5xx responses
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = (string) $response->getBody();
            
            \Log::info('S3 response', [
                'status' => $statusCode,
                'body' => $body,
            ]);
            
            // S3 returns 201 Created on successful upload with POST
            if ($statusCode === 200 || $statusCode === 201 || $statusCode === 204) {
                \Log::info('Proxy upload completed successfully');
                
                return response()->json([
                    'success' => true,
                    'url' => $publicUrl,
                ]);
            } else {
                \Log::error('S3 upload failed', [
                    'status' => $statusCode,
                    'body' => $body,
                ]);
                
                return response()->json([
                    'error' => "S3 upload failed with status: {$statusCode}"
                ], 500);
            }
        } catch (\Exception $e) {
            \Log::error('Error in proxy upload', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return response()->json([
                'error' => 'Failed to upload file via proxy: ' . $e->getMessage()
            ], 500);
        }
    }

    public function forgetCache($record): void
    {
        $kod = $record->sub ? $record->primary->kod : $record->kod;
        $sub = $record->sub ? $record->kod : null;
        $key = 'q_'.$record->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);

        Cache::forget(Str::lower($key));
    }
}
