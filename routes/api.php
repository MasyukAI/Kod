<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/user', fn (Request $request) => $request->user())->middleware('auth:sanctum');

// Fallback route for image uploads in local development
Route::post('/upload-local', function (Request $request) {
    \Log::info('Local file upload requested', ['request' => $request->all()]);
    
    $request->validate([
        'filename' => 'required|string',
        'file' => 'required|file|max:5120', // 5MB max
    ]);
    
    try {
        // Store the file in the public disk
        $path = $request->file('file')->storeAs(
            dirname($request->filename),
            basename($request->filename),
            'public'
        );
        
        \Log::info('Local file upload successful', ['path' => $path]);
        
        return response()->json([
            'success' => true,
            'url' => url(Storage::disk('public')->url($path))
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in local file upload', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'error' => 'Failed to upload file: ' . $e->getMessage()
        ], 500);
    }
})->name('api.upload-local');
