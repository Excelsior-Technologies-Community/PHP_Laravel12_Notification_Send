<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\User;
use App\Models\UserNotificationPreference;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function index()
    {
        return view('admin.notifications.send');
    }

    public function send(Request $request, FirebaseService $firebase)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image_url' => 'nullable|url',
            'target_type' => 'required|in:all,specific_user,role_based',
            'target_value' => 'nullable|string',
            'click_action' => 'nullable|string',
            'action_buttons' => 'nullable|json',
            'data_payload' => 'nullable|json',
        ]);

        $notification = Notification::create([
            'title' => $request->title,
            'body' => $request->body,
            'image_url' => $request->image_url,
            'target_type' => $request->target_type,
            'target_value' => $request->target_value,
            'click_action' => $request->click_action,
            'action_buttons' => $request->action_buttons ? json_decode($request->action_buttons, true) : null,
            'data_payload' => $request->data_payload ? json_decode($request->data_payload, true) : null,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        $options = [
            'image' => $request->image_url,
            'click_action' => $request->click_action,
            'data' => $request->data_payload ? json_decode($request->data_payload, true) : [],
            'action_buttons' => $request->action_buttons ? json_decode($request->action_buttons, true) : [],
        ];

        $sentCount = 0;
        $failedCount = 0;

        if ($request->target_type === 'all') {
            try {
                $result = $firebase->sendToTopic('all_users', $request->title, $request->body, $options);

                $logStatus = 'sent';
                if (isset($result['error'])) {
                    $logStatus = 'failed';
                    $failedCount++;
                } else {
                    $sentCount = User::whereNotNull('fcm_token')->count();
                }

                NotificationLog::create([
                    'notification_id' => $notification->id,
                    'user_id' => 0,
                    'status' => $logStatus,
                    'fcm_response' => json_encode($result),
                    'delivered_at' => now(),
                ]);
            } catch (\Exception $e) {
                $failedCount++;
                NotificationLog::create([
                    'notification_id' => $notification->id,
                    'user_id' => 0,
                    'status' => 'failed',
                    'fcm_response' => $e->getMessage(),
                ]);
            }
        } else {
            $users = $this->getTargetUsers($request->target_type, $request->target_value);

            foreach ($users as $user) {
                if (!$user->fcm_token) {
                    continue;
                }

                $preference = $user->preferences()->where('notification_type', 'all')->first();
                if ($preference && !$preference->is_enabled) {
                    continue;
                }

                try {
                    $result = $firebase->send($user->fcm_token, $request->title, $request->body, $options);

                    $logStatus = 'sent';
                    if (isset($result['error'])) {
                        $logStatus = 'failed';
                        $failedCount++;
                    } else {
                        $sentCount++;
                    }

                    NotificationLog::create([
                        'notification_id' => $notification->id,
                        'user_id' => $user->id,
                        'status' => $logStatus,
                        'fcm_response' => json_encode($result),
                        'delivered_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    $failedCount++;
                    NotificationLog::create([
                        'notification_id' => $notification->id,
                        'user_id' => $user->id,
                        'status' => 'failed',
                        'fcm_response' => $e->getMessage(),
                    ]);
                }
            }
        }

        $notification->update([
            'status' => 'sent',
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
            'sent_at' => now(),
        ]);

        return back()->with('success', "Notification sent! {$sentCount} delivered, {$failedCount} failed.");
    }

    public function history()
    {
        $notifications = Notification::with('creator')->orderByDesc('created_at')->paginate(20);

        return view('admin.notifications.history', compact('notifications'));
    }

    public function analytics()
    {
        $totalSent = Notification::where('status', 'sent')->sum('sent_count');
        $totalFailed = Notification::where('status', 'sent')->sum('failed_count');
        $totalRead = Notification::where('status', 'sent')->sum('read_count');
        $totalNotifications = Notification::count();

        $dailyStats = Notification::selectRaw('DATE(created_at) as date, SUM(sent_count) as sent, SUM(failed_count) as failed, SUM(read_count) as total_read')
            ->where('status', 'sent')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $topNotifications = Notification::orderByDesc('sent_count')->limit(5)->get();

        return view('admin.notifications.analytics', compact(
            'totalSent',
            'totalFailed',
            'totalRead',
            'totalNotifications',
            'dailyStats',
            'topNotifications'
        ));
    }

    public function preferences()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $preferences = $user->preferences;

        return view('admin.notifications.preferences', compact('preferences'));
    }

    public function updatePreference(Request $request)
    {
        $request->validate([
            'notification_type' => 'required|string',
            'is_enabled' => 'required|boolean',
        ]);

        UserNotificationPreference::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'notification_type' => $request->notification_type,
            ],
            [
                'is_enabled' => $request->is_enabled,
            ]
        );

        return back()->with('success', 'Preference updated successfully!');
    }

    public function show(Notification $notification)
    {
        $logs = $notification->logs()->with('user')->orderByDesc('created_at')->paginate(20);

        return view('admin.notifications.show', compact('notification', 'logs'));
    }

    public function resend(Notification $notification, FirebaseService $firebase)
    {
        $failedLogs = $notification->logs()->where('status', 'failed')->where('user_id', '!=', 0)->get();

        $options = [
            'image' => $notification->image_url,
            'click_action' => $notification->click_action,
            'data' => $notification->data_payload ?? [],
            'action_buttons' => $notification->action_buttons ?? [],
        ];

        $resentCount = 0;
        foreach ($failedLogs as $log) {
            $user = $log->user;
            if (!$user || !$user->fcm_token) {
                continue;
            }

            try {
                $result = $firebase->send(
                    $user->fcm_token,
                    $notification->title,
                    $notification->body,
                    $options
                );

                $log->update([
                    'status' => isset($result['error']) ? 'failed' : 'sent',
                    'fcm_response' => json_encode($result),
                    'delivered_at' => now(),
                ]);

                if (!isset($result['error'])) {
                    $resentCount++;
                }
            } catch (\Exception $e) {
                $log->update([
                    'status' => 'failed',
                    'fcm_response' => $e->getMessage(),
                ]);
            }
        }

        $notification->update([
            'sent_count' => $notification->sent_count + $resentCount,
            'failed_count' => max(0, $notification->failed_count - $resentCount),
        ]);

        return back()->with('success', "Resent {$resentCount} failed notifications!");
    }

    private function getTargetUsers(string $targetType, ?string $targetValue): \Illuminate\Database\Eloquent\Collection
    {
        return match ($targetType) {
            'all' => User::whereNotNull('fcm_token')->get(),
            'specific_user' => User::where('id', $targetValue)->whereNotNull('fcm_token')->get(),
            'role_based' => User::where('role', $targetValue)->whereNotNull('fcm_token')->get(),
            default => User::whereNotNull('fcm_token')->get(),
        };
    }
}