<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MediaItem::query()
            ->with('uploader:id,name')
            ->search($request->search)
            ->ofType($request->type)
            ->inFolder($request->folder);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $media = $query->orderBy('created_at', 'desc')
            ->paginate(24)
            ->withQueryString();

        // Get unique folders for filter
        $folders = MediaItem::select('folder')
            ->distinct()
            ->pluck('folder');

        return Inertia::render('Admin/Media/Index', [
            'media' => $media,
            'folders' => $folders,
            'filters' => $request->only(['search', 'type', 'folder', 'status']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'caption' => 'nullable|string',
            'credit' => 'nullable|string|max:255',
            'folder' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
        $folder = $validated['folder'] ?? 'uncategorized';
        
        // Store file
        $path = $file->storeAs("media/{$folder}", $filename, 'public');

        // Determine type based on mime type
        $mimeType = $file->getMimeType();
        $type = 'document'; // default
        
        if (str_starts_with($mimeType, 'image/')) {
            $type = 'image';
        } elseif (str_starts_with($mimeType, 'video/')) {
            $type = 'video';
        } elseif (str_starts_with($mimeType, 'audio/')) {
            $type = 'audio';
        }

        // Get image dimensions if image
        $width = null;
        $height = null;
        if ($type === 'image') {
            try {
                [$width, $height] = getimagesize($file->getRealPath());
            } catch (\Exception $e) {
                // Ignore if can't get dimensions
            }
        }

        MediaItem::create([
            'title' => $validated['title'] ?? $file->getClientOriginalName(),
            'type' => $type,
            'filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $mimeType,
            'file_size' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'alt_text' => $validated['alt_text'] ?? null,
            'description' => $validated['description'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'credit' => $validated['credit'] ?? null,
            'folder' => $folder,
            'tags' => $validated['tags'] ?? null,
            'uploaded_by' => auth()->id(),
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'Media berhasil diupload.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MediaItem $media)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'caption' => 'nullable|string',
            'credit' => 'nullable|string|max:255',
            'folder' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
            'status' => 'required|in:active,archived',
        ]);

        // If folder changed, move file
        if (isset($validated['folder']) && $validated['folder'] !== $media->folder) {
            $oldPath = $media->file_path;
            $filename = basename($oldPath);
            $newPath = "media/{$validated['folder']}/{$filename}";
            
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                $validated['file_path'] = $newPath;
            }
        }

        $media->update($validated);

        return redirect()->back()->with('success', 'Media berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MediaItem $media)
    {
        // Delete file from storage
        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return redirect()->back()->with('success', 'Media berhasil dihapus.');
    }

    /**
     * Download media file
     */
    public function download(MediaItem $media)
    {
        if (!$media->file_path || !Storage::disk('public')->exists($media->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $media->incrementDownloads();

        return Storage::disk('public')->download($media->file_path, $media->filename);
    }

    /**
     * Bulk delete media
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:media_items,id',
        ]);

        $media = MediaItem::whereIn('id', $validated['ids'])->get();

        foreach ($media as $item) {
            if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                Storage::disk('public')->delete($item->file_path);
            }
            $item->delete();
        }

        return redirect()->back()->with('success', count($validated['ids']) . ' media berhasil dihapus.');
    }
}
