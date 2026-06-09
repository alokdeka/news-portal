<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class MediaController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();

        $query = DB::table('media')
            ->leftJoin('users', 'media.uploader_id', '=', 'users.id')
            ->where('media.tenant_id', $tenant->id)
            ->select('media.*', 'users.name as uploader_name');

        if ($request->filled('type')) {
            $query->where('media.mime_type', 'like', $request->type . '%');
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('media.original_name', 'like', "%$q%")->orWhere('media.alt_text', 'like', "%$q%"));
        }

        $media = $query->orderBy('media.created_at', 'desc')->paginate(30);

        return ApiResponse::success($media->items(), 'Success', 200, [
            'current_page' => $media->currentPage(),
            'last_page'    => $media->lastPage(),
            'total'        => $media->total(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:20480', // 20MB
                'mimes:jpg,jpeg,png,gif,webp,svg,ico,mp4,mov,avi,webm,mp3,wav,pdf,doc,docx,xls,xlsx,csv,zip',
            ],
        ]);

        $tenant = $this->getTenant();
        $user   = $request->attributes->get('user');
        $file   = $request->file('file');

        $uploadsDir = public_path('uploads');
        if (!file_exists($uploadsDir)) {
            mkdir($uploadsDir, 0775, true);
        }

        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getClientMimeType();
        $size = $file->getSize();

        $extension = strtolower($file->getClientOriginalExtension());
        $filename     = time() . '_' . uniqid() . '.' . $extension;
        $file->move($uploadsDir, $filename);

        // Generate WebP variant for images
        if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $sourcePath = $uploadsDir . '/' . $filename;
            $webpPath = $sourcePath . '.webp';
            
            if ($extension === 'jpg' || $extension === 'jpeg') {
                $image = @imagecreatefromjpeg($sourcePath);
            } elseif ($extension === 'png') {
                $image = @imagecreatefrompng($sourcePath);
                if ($image) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
            }

            if (isset($image) && $image) {
                imagewebp($image, $webpPath, 80); // 80% quality
                imagedestroy($image);
            }
        }

        $url = url('uploads/' . $filename);

        $id = DB::table('media')->insertGetId([
            'tenant_id'     => $tenant->id,
            'uploader_id'   => $user?->id,
            'filename'      => $filename,
            'original_name' => $originalName,
            'path'          => 'uploads/' . $filename,
            'url'           => $url,
            'mime_type'     => $mimeType,
            'size'          => $size,
            'alt_text'      => $request->alt_text,
            'caption'       => $request->caption,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return ApiResponse::success(DB::table('media')->find($id), 'File uploaded', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $media  = DB::table('media')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$media) {
            return ApiResponse::error('Media not found', 404);
        }

        DB::table('media')->where('id', $id)->update([
            'alt_text'   => $request->alt_text ?? $media->alt_text,
            'caption'    => $request->caption ?? $media->caption,
            'updated_at' => now(),
        ]);

        return ApiResponse::success(DB::table('media')->find($id), 'Media updated');
    }

    public function destroy($id)
    {
        $tenant = $this->getTenant();
        $media  = DB::table('media')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$media) {
            return ApiResponse::error('Media not found', 404);
        }

        $path = public_path($media->path);
        if (file_exists($path)) {
            unlink($path);
        }

        DB::table('media')->where('id', $id)->delete();

        return ApiResponse::success(null, 'Media deleted');
    }
}
