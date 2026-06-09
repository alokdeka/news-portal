<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;
use App\Helpers\JWTHelper;

class CommentController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request, $articleId)
    {
        $comments = DB::table('comments')
            ->leftJoin('users', 'comments.user_id', '=', 'users.id')
            ->where('comments.article_id', $articleId)
            ->where('comments.status', 'approved')
            ->whereNull('comments.parent_id')
            ->select('comments.*', 'users.name as user_name', 'users.avatar as user_avatar')
            ->orderBy('comments.created_at', 'asc')
            ->get();

        // Attach nested replies
        foreach ($comments as $comment) {
            $comment->replies = DB::table('comments')
                ->leftJoin('users', 'comments.user_id', '=', 'users.id')
                ->where('comments.parent_id', $comment->id)
                ->where('comments.status', 'approved')
                ->select('comments.*', 'users.name as user_name', 'users.avatar as user_avatar')
                ->orderBy('comments.created_at', 'asc')
                ->get();
        }

        return ApiResponse::success($comments);
    }

    public function adminIndex(Request $request)
    {
        $status = $request->query('status');
        
        $query = DB::table('comments')
            ->leftJoin('users', 'comments.user_id', '=', 'users.id')
            ->leftJoin('articles', 'comments.article_id', '=', 'articles.id')
            ->select(
                'comments.*',
                DB::raw('COALESCE(users.name, comments.guest_name) as author_name'),
                DB::raw('COALESCE(users.email, comments.guest_email) as author_email'),
                'articles.title as article_title',
                'articles.slug as article_slug'
            )
            ->orderBy('comments.created_at', 'desc');

        if ($status && $status !== 'all') {
            $query->where('comments.status', $status);
        }

        $comments = $query->get();

        $comments->transform(function ($comment) {
            $comment->article = [
                'id' => $comment->article_id,
                'title' => $comment->article_title,
                'slug' => $comment->article_slug,
            ];
            return $comment;
        });

        return ApiResponse::success($comments);
    }

    public function store(Request $request, $articleId)
    {
        $user = null;
        $token = JWTHelper::extractToken($request);
        if ($token) {
            $decoded = JWTHelper::decodeToken($token);
            if ($decoded) {
                $user = DB::table('users')->where('id', $decoded->sub)->first();
            }
        }

        $rules = [
            'body' => 'required|string|max:2000',
        ];

        if (!$user) {
            $rules['guest_name'] = 'required|string|max:255';
            $rules['guest_email'] = 'required|email|max:255';
        }

        $request->validate($rules);

        $tenant = $this->getTenant();
        $secretKey = DB::table('settings')->where('tenant_id', $tenant->id)->where('key', 'recaptcha_secret_key')->value('value');
        if ($secretKey) {
            $recaptchaToken = $request->input('recaptcha_token');
            if (!$recaptchaToken) {
                return ApiResponse::error('reCAPTCHA verification required', 400);
            }
            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaToken,
            ]);
            $result = $response->json();
            if (empty($result['success']) || !$result['success']) {
                return ApiResponse::error('reCAPTCHA verification failed', 400);
            }
        }

        $id = DB::table('comments')->insertGetId([
            'article_id'  => $articleId,
            'user_id'     => $user ? $user->id : null,
            'guest_name'  => $user ? null : $request->guest_name,
            'guest_email' => $user ? null : $request->guest_email,
            'parent_id'   => $request->parent_id,
            'body'        => $request->body,
            'status'      => 'pending',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // Dispatch notifications to superadmins
        $superadmins = DB::table('users')
            ->where('tenant_id', $tenant->id)
            ->where('role', 'superadmin')
            ->get();

        $commenterName = $user ? $user->name : $request->guest_name;
        $article = DB::table('articles')->where('id', $articleId)->first();
        $articleTitle = $article ? $article->title : 'an article';

        $notifications = [];
        foreach ($superadmins as $admin) {
            $notifications[] = [
                'tenant_id' => $tenant->id,
                'user_id' => $admin->id,
                'type' => 'new_comment',
                'data' => json_encode([
                    'message' => "{$commenterName} left a new comment on '{$articleTitle}'",
                    'article_id' => $articleId,
                    'comment_id' => $id,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($notifications)) {
            DB::table('notifications')->insert($notifications);
        }

        return ApiResponse::success(null, 'Comment submitted and is pending moderation', 201);
    }

    public function update(Request $request, $id)
    {
        $comment = DB::table('comments')->find($id);
        if (!$comment) {
            return ApiResponse::error('Comment not found', 404);
        }

        DB::table('comments')->where('id', $id)->update([
            'status'     => $request->status ?? $comment->status,
            'updated_at' => now(),
        ]);

        return ApiResponse::success(DB::table('comments')->find($id), 'Comment updated');
    }

    public function destroy($id)
    {
        $deleted = DB::table('comments')->where('id', $id)->delete();
        if (!$deleted) {
            return ApiResponse::error('Comment not found', 404);
        }
        return ApiResponse::success(null, 'Comment deleted');
    }

    public function reply(Request $request, $id)
    {
        $parentComment = DB::table('comments')->find($id);
        if (!$parentComment) {
            return ApiResponse::error('Comment not found', 404);
        }

        $user = $request->attributes->get('user');
        if (!$user) {
            return ApiResponse::error('Unauthorized', 401);
        }

        $request->validate([
            'body' => 'required|string|max:2000'
        ]);

        $replyId = DB::table('comments')->insertGetId([
            'article_id' => $parentComment->article_id,
            'user_id'    => $user->id,
            'guest_name' => null,
            'guest_email'=> null,
            'parent_id'  => $parentComment->id,
            'body'       => $request->body,
            'status'     => 'approved', // Admin replies are auto-approved
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \App\Helpers\AuditLogger::log($request, 'replied', 'Comment', $replyId, ['parent_id' => $id]);

        return ApiResponse::success(DB::table('comments')->find($replyId), 'Reply sent successfully', 201);
    }
}
