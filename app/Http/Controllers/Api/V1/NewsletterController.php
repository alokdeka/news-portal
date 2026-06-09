<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class NewsletterController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $tenant = $this->getTenant();

        $existing = DB::table('newsletters')
            ->where('tenant_id', $tenant->id)
            ->where('email', $request->email)
            ->first();

        if ($existing) {
            if ($existing->status === 'active') {
                return ApiResponse::error('Email already subscribed', 422);
            }
            DB::table('newsletters')->where('id', $existing->id)->update([
                'status'           => 'active',
                'subscribed_at'    => now(),
                'unsubscribed_at'  => null,
            ]);
            return ApiResponse::success(null, 'Successfully re-subscribed');
        }

        DB::table('newsletters')->insert([
            'tenant_id'     => $tenant->id,
            'email'         => $request->email,
            'status'        => 'active',
            'subscribed_at' => now(),
        ]);

        return ApiResponse::success(null, 'Successfully subscribed', 201);
    }

    public function unsubscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $tenant = $this->getTenant();

        DB::table('newsletters')
            ->where('tenant_id', $tenant->id)
            ->where('email', $request->email)
            ->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);

        return ApiResponse::success(null, 'Successfully unsubscribed');
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $subscribers = DB::table('newsletters')
            ->where('tenant_id', $tenant->id)
            ->orderBy('subscribed_at', 'desc')
            ->paginate(50);

        $stats = [
            'total'        => DB::table('newsletters')->where('tenant_id', $tenant->id)->count(),
            'active'       => DB::table('newsletters')->where('tenant_id', $tenant->id)->where('status', 'active')->count(),
            'unsubscribed' => DB::table('newsletters')->where('tenant_id', $tenant->id)->where('status', 'unsubscribed')->count(),
        ];

        return ApiResponse::success($subscribers->items(), 'Success', 200, [
            'stats'        => $stats,
            'current_page' => $subscribers->currentPage(),
            'last_page'    => $subscribers->lastPage(),
            'total'        => $subscribers->total(),
        ]);
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'body'    => 'required|string'
        ]);

        $tenant = $this->getTenant();
        $subscribers = DB::table('newsletters')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->pluck('email');

        if ($subscribers->isEmpty()) {
            return ApiResponse::error('No active subscribers to send to', 400);
        }

        foreach ($subscribers as $email) {
            \Illuminate\Support\Facades\Mail::to($email)->queue(
                new \App\Mail\NewsletterBroadcastMail($request->subject, $request->body)
            );
        }

        \App\Helpers\AuditLogger::log($request, 'sent_broadcast', 'Newsletter', null, ['subject' => $request->subject, 'count' => $subscribers->count()]);

        return ApiResponse::success(null, "Broadcast queued for {$subscribers->count()} subscribers");
    }
}
