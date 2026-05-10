<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdateWebBuilderProjectRequest;
use App\Http\Requests\UploadWebBuilderAssetRequest;
use App\Models\Action;
use App\Models\Kod;
use App\Support\WebBuilderProjectSecurity;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class WebBuilderController
{
    public function show(Kod $kod, Action $action): Factory|View
    {
        $this->authorizeBuilderAction('view', $action, $kod);

        $pageTitle = $action->name.' - < '.$kod->fullKodWithSpaces.' >';

        return view('web.builder', [
            'uploadUrl' => route('web.builder.upload', ['action' => $action->id]),
            'pageTitle' => $pageTitle,
            'projectData' => WebBuilderProjectSecurity::sanitizeProjectData($action->message),
            'actionUrl' => route('web.builder.update', ['kod' => $kod->id, 'action' => $action->id]),
        ]);
    }

    public function update(UpdateWebBuilderProjectRequest $request, Kod $kod, Action $action): JsonResponse
    {
        $this->authorizeBuilderAction('update', $action, $kod);

        $projectData = $request->validated('projectData');
        $sanitizedProjectData = WebBuilderProjectSecurity::sanitizeProjectData($projectData);

        if ($sanitizedProjectData !== $projectData) {
            Log::warning('Unsafe builder project data sanitized before save.', [
                'action_id' => $action->id,
                'user_id' => auth()->id(),
            ]);
        }

        $action->update(['message' => $sanitizedProjectData]);

        $this->forgetCache($kod);

        return response()->json(['status' => 'ok']);
    }

    public function upload(UploadWebBuilderAssetRequest $request, Action $action): JsonResponse
    {
        $this->authorizeBuilderAction('update', $action);

        $file = $request->file('file');
        $mimeType = (string) $file->getMimeType();
        $extension = WebBuilderProjectSecurity::extensionForMime($mimeType);
        $disk = $this->builderUploadDisk();

        throw_unless($extension !== null, RuntimeException::class, 'Unsupported file type.');

        $directory = 'actions/'.$action->id.'/'.now()->format('Y-m');
        $filename = (string) Str::uuid7().'.'.$extension;
        $path = Storage::disk($disk)->putFileAs($directory, $file, $filename);

        throw_unless(is_string($path), RuntimeException::class, 'Failed to store file.');

        if ($disk === 'cloud') {
            Storage::disk($disk)->setVisibility($path, 'public');
        }

        return response()->json([
            'success' => true,
            'url' => Storage::disk($disk)->url($path),
        ]);
    }

    public function forgetCache(Kod $record): void
    {
        $kod = $record->sub ? $record->primary->kod : $record->kod;
        $sub = $record->sub ? $record->kod : null;
        $key = 'q_'.$record->country.'$'.$kod.'$'.($sub ?? 'null');

        Cache::forget(Str::lower($key));
    }

    private function authorizeBuilderAction(string $ability, Action $action, ?Kod $kod = null): void
    {
        $action->loadMissing('kod', 'type');

        abort_unless($action->type?->action === 'Open Webpage', 404);

        if ($kod instanceof Kod) {
            abort_unless($action->kod?->is($kod), 404);
        }

        Gate::authorize($ability, $action);
    }

    private function builderUploadDisk(): string
    {
        return app()->environment('production') ? 'cloud' : 'public';
    }
}
