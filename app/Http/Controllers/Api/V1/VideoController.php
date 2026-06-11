<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class VideoController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    /**
     * Detect the video platform from a URL.
     */
    private function detectPlatform(string $url): string
    {
        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
            return 'youtube';
        }
        if (str_contains($url, 'facebook.com') || str_contains($url, 'fb.watch')) {
            return 'facebook';
        }
        if (str_contains($url, 'instagram.com')) {
            return 'instagram';
        }
        if (str_contains($url, 'vimeo.com')) {
            return 'vimeo';
        }
        return 'other';
    }

    /**
     * Handle thumbnail file upload and return the public URL.
     */
    private function uploadThumbnail(Request $request): ?string
    {
        if (!$request->hasFile('thumbnail')) {
            return null;
        }

        $thumbDir = public_path('uploads/video_thumbs');
        if (!file_exists($thumbDir)) {
            mkdir($thumbDir, 0775, true);
        }

        $file     = $request->file('thumbnail');
        $filename = time() . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($thumbDir, $filename);

        return url('uploads/video_thumbs/' . $filename);
    }

    /**
     * Delete an old thumbnail file from disk.
     */
    private function deleteThumbnailFile(?string $thumbnailUrl): void
    {
        if (!$thumbnailUrl) return;

        // Convert URL back to file path
        $path = public_path(str_replace(url('/') . '/', '', $thumbnailUrl));
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // ── PUBLIC ────────────────────────────────────────────────────────────────

    /**
     * GET /videos — published videos for the frontend.
     */
    public function index(Request $request)
    {
        $tenant = $this->getTenant();

        $query = DB::table('videos')
            ->where('tenant_id', $tenant->id)
            ->where('is_published', true)
            ->orderBy('order')
            ->orderBy('created_at', 'desc');

        if ($request->filled('limit')) {
            $query->limit((int) $request->limit);
        }

        return ApiResponse::success($query->get());
    }

    // ── ADMIN ─────────────────────────────────────────────────────────────────

    /**
     * GET /admin/videos — all videos (published + draft) for admin panel.
     */
    public function adminIndex()
    {
        $tenant = $this->getTenant();

        $videos = DB::table('videos')
            ->where('tenant_id', $tenant->id)
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return ApiResponse::success($videos);
    }

    /**
     * POST /admin/videos — create a new video.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'url'          => 'required|string|max:1000',
            'description'  => 'nullable|string',
            'thumbnail'    => 'nullable|file|image|max:5120',
            'is_published' => 'nullable',
            'order'        => 'nullable|integer',
        ]);

        $tenant       = $this->getTenant();
        $thumbnailUrl = $this->uploadThumbnail($request);
        $videoUrl     = $request->input('url');

        $id = DB::table('videos')->insertGetId([
            'tenant_id'    => $tenant->id,
            'title'        => $request->input('title'),
            'url'          => $videoUrl,
            'platform'     => $this->detectPlatform($videoUrl),
            'thumbnail'    => $thumbnailUrl,
            'description'  => $request->input('description'),
            'is_published' => filter_var($request->input('is_published', true), FILTER_VALIDATE_BOOLEAN),
            'order'        => (int) $request->input('order', 0),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return ApiResponse::success(DB::table('videos')->find($id), 'Video created', 201);
    }

    /**
     * POST /admin/videos/{id} (with _method=PUT) — update a video.
     */
    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $video  = DB::table('videos')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$video) {
            return ApiResponse::error('Video not found', 404);
        }

        // Handle new thumbnail
        $thumbnailUrl = $video->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnailFile($video->thumbnail);
            $thumbnailUrl = $this->uploadThumbnail($request);
        }

        $videoUrl = $request->input('url', $video->url);

        DB::table('videos')->where('id', $id)->update([
            'title'        => $request->input('title', $video->title),
            'url'          => $videoUrl,
            'platform'     => $this->detectPlatform($videoUrl),
            'thumbnail'    => $thumbnailUrl,
            'description'  => $request->input('description', $video->description),
            'is_published' => $request->has('is_published')
                ? filter_var($request->input('is_published'), FILTER_VALIDATE_BOOLEAN)
                : $video->is_published,
            'order'        => $request->has('order') ? (int) $request->input('order') : $video->order,
            'updated_at'   => now(),
        ]);

        return ApiResponse::success(DB::table('videos')->find($id), 'Video updated');
    }

    /**
     * DELETE /admin/videos/{id} — delete a video.
     */
    public function destroy($id)
    {
        $tenant = $this->getTenant();
        $video  = DB::table('videos')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$video) {
            return ApiResponse::error('Video not found', 404);
        }

        $this->deleteThumbnailFile($video->thumbnail);
        DB::table('videos')->where('id', $id)->delete();

        return ApiResponse::success(null, 'Video deleted');
    }
}
