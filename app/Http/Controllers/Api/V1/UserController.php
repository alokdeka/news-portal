<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ApiResponse;

class UserController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $users  = DB::table('users')
            ->where('tenant_id', $tenant->id)
            ->select('id', 'name', 'email', 'role', 'status', 'avatar', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return ApiResponse::success($users->items(), 'Success', 200, [
            'current_page' => $users->currentPage(),
            'last_page'    => $users->lastPage(),
            'total'        => $users->total(),
        ]);
    }

    public function show($id)
    {
        $tenant = $this->getTenant();
        $user   = DB::table('users')
            ->where('id', $id)
            ->where('tenant_id', $tenant->id)
            ->select('id', 'name', 'email', 'role', 'status', 'avatar', 'bio', 'social_links', 'created_at')
            ->first();

        if (!$user) {
            return ApiResponse::error('User not found', 404);
        }

        // Fetch their articles
        $articles = DB::table('articles')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->where('articles.author_id', $id)
            ->where('articles.status', 'published')
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.excerpt', 'articles.featured_image', 'articles.view_count', 'articles.published_at', 'articles.read_time', 'categories.name as category_name', 'users.name as author_name', 'users.avatar as author_avatar')
            ->orderBy('articles.published_at', 'desc')
            ->limit(10)
            ->get();

        $user->articles = $articles;
        $user->social_links = json_decode($user->social_links ?? '{}');

        return ApiResponse::success($user);
    }

    public function store(Request $request)
    {
        $tenant = $this->getTenant();
        
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:superadmin,admin,editor,author,user',
            'status'   => 'in:active,inactive',
        ]);

        $id = DB::table('users')->insertGetId([
            'tenant_id'     => $tenant->id,
            'name'          => $request->name,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
            'role'          => $request->role,
            'status'        => $request->status ?? 'active',
            'avatar'        => $request->avatar,
            'bio'           => $request->bio,
            'social_links'  => $request->has('social_links') ? json_encode($request->social_links) : null,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $user = DB::table('users')->where('id', $id)->select('id', 'name', 'email', 'role', 'status', 'avatar', 'created_at')->first();

        \App\Helpers\AuditLogger::log($request, 'created', 'User', $id, ['email' => $user->email, 'role' => $user->role]);

        return ApiResponse::success($user, 'User created successfully', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $user   = DB::table('users')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$user) {
            return ApiResponse::error('User not found', 404);
        }

        $currentUser = $request->attributes->get('user');
        if ($currentUser->id == $id && $request->has('status') && $request->status !== $user->status) {
            return ApiResponse::error('You cannot suspend or change the status of your own account.', 403);
        }

        $updateData = [
            'name'         => $request->name ?? $user->name,
            'role'         => $request->role ?? $user->role,
            'status'       => $request->status ?? $user->status,
            'avatar'       => $request->avatar ?? $user->avatar,
            'bio'          => $request->bio ?? $user->bio,
            'social_links' => $request->has('social_links') ? json_encode($request->social_links) : $user->social_links,
            'updated_at'   => now(),
        ];

        if ($request->filled('password')) {
            $updateData['password_hash'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->update($updateData);

        \App\Helpers\AuditLogger::log($request, 'updated', 'User', $id, ['role' => $updateData['role'], 'status' => $updateData['status']]);

        return ApiResponse::success(
            DB::table('users')->where('id', $id)->select('id', 'name', 'email', 'role', 'status', 'avatar')->first(),
            'User updated'
        );
    }

    public function destroy(Request $request, $id)
    {
        $tenant  = $this->getTenant();
        $currentUser = $request->attributes->get('user');

        if ($currentUser->id == $id) {
            return ApiResponse::error('You cannot delete your own account.', 403);
        }

        $deleted = DB::table('users')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('User not found', 404);
        }

        \App\Helpers\AuditLogger::log($request, 'deleted', 'User', $id);

        return ApiResponse::success(null, 'User deleted');
    }

    public function forceResetPassword(Request $request, $id)
    {
        $tenant  = $this->getTenant();
        $user = DB::table('users')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$user) {
            return ApiResponse::error('User not found', 404);
        }

        $token = \Illuminate\Support\Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email, 'tenant_id' => $tenant->id],
            [
                'token' => hash('sha256', $token),
                'created_at' => now(),
            ]
        );

        $frontendUrl = env('VITE_FRONTEND_URL', 'http://localhost:5173');
        $resetUrl = "{$frontendUrl}/reset-password?token={$token}&email=" . urlencode($user->email);

        \Illuminate\Support\Facades\Mail::to($user->email)->queue(new \App\Mail\PasswordResetMail($resetUrl));

        \App\Helpers\AuditLogger::log($request, 'force_password_reset', 'User', $id);

        return ApiResponse::success(null, "Password reset email queued for {$user->email}");
    }
}
