<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\User;
use App\Models\UserNotificationPreference;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminNotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Send Notification Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('admin.notifications.send');
    }


    /*
    |--------------------------------------------------------------------------
    | Send / Schedule Notification
    |--------------------------------------------------------------------------
    */

    public function send(Request $request, FirebaseService $firebase)
    {
        $request->validate([
            'title' => 'required|string|max:255',

            'body' => 'required|string',

            'image_url' => 'nullable|url',

            'target_type' => 'required|in:all,specific_user,role_based',

            'target_value' => [
                'nullable',
                'string',
                'required_unless:target_type,all',
            ],

            'click_action' => 'nullable|string',

            'action_buttons' => 'nullable|json',

            'data_payload' => 'nullable|json',

            'send_type' => 'required|in:now,scheduled',

            'scheduled_at' => [
                'nullable',
                'date',
                'required_if:send_type,scheduled',
                'after:now',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Create Notification
        |--------------------------------------------------------------------------
        */

        $notification = Notification::create([
            'title' => $request->title,

            'body' => $request->body,

            'image_url' => $request->image_url,

            'target_type' => $request->target_type,

            'target_value' => $request->target_value,

            'click_action' => $request->click_action,

            'action_buttons' => $request->action_buttons
                ? json_decode($request->action_buttons, true)
                : null,

            'data_payload' => $request->data_payload
                ? json_decode($request->data_payload, true)
                : null,

            'status' => $request->send_type === 'scheduled'
                ? 'scheduled'
                : 'pending',

            'created_by' => Auth::id(),

            'scheduled_at' => $request->send_type === 'scheduled'
                ? $request->scheduled_at
                : null,

            'started_at' => null,

            'sent_count' => 0,

            'failed_count' => 0,

            'read_count' => 0,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Scheduled Notification
        |--------------------------------------------------------------------------
        */

        if ($request->send_type === 'scheduled') {

            return back()->with(
                'success',
                'Notification scheduled successfully for '
                    . $notification->scheduled_at->format('M d, Y h:i A')
                    . '.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Send Immediately
        |--------------------------------------------------------------------------
        */

        $result = $this->sendNotificationNow(
            $notification,
            $firebase
        );


        return back()->with(
            'success',
            "Notification sent! {$result['sent']} delivered, {$result['failed']} failed."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Actually Send Notification
    |--------------------------------------------------------------------------
    */

    public function sendNotificationNow(
        Notification $notification,
        FirebaseService $firebase
    ): array {

        $notification->update([
            'status' => 'pending',

            'started_at' => now(),
        ]);


        $options = [
            'image' => $notification->image_url,

            'click_action' => $notification->click_action,

            'data' => $notification->data_payload ?? [],

            'action_buttons' => $notification->action_buttons ?? [],
        ];


        $sentCount = 0;

        $failedCount = 0;


        /*
        |--------------------------------------------------------------------------
        | Get Target Users
        |--------------------------------------------------------------------------
        */

        $users = $this->getTargetUsers(
            $notification->target_type,
            $notification->target_value
        );


        /*
        |--------------------------------------------------------------------------
        | Send Notification
        |--------------------------------------------------------------------------
        */

        foreach ($users as $user) {

            if (!$user->fcm_token) {
                continue;
            }


            /*
            |--------------------------------------------------------------------------
            | Check Notification Preference
            |--------------------------------------------------------------------------
            */

            $preference = $user->preferences()
                ->where('notification_type', 'all')
                ->first();


            if ($preference && !$preference->is_enabled) {
                continue;
            }


            try {

                $result = $firebase->send(
                    $user->fcm_token,
                    $notification->title,
                    $notification->body,
                    $options
                );


                if (isset($result['error'])) {

                    $status = 'failed';

                    $failedCount++;
                } else {

                    $status = 'sent';

                    $sentCount++;
                }


                NotificationLog::create([
                    'notification_id' => $notification->id,

                    'user_id' => $user->id,

                    'status' => $status,

                    'fcm_response' => json_encode($result),

                    'delivered_at' =>
                    $status === 'sent'
                        ? now()
                        : null,
                ]);
            } catch (\Throwable $e) {

                $failedCount++;


                NotificationLog::create([
                    'notification_id' => $notification->id,

                    'user_id' => $user->id,

                    'status' => 'failed',

                    'fcm_response' =>
                    $e->getMessage(),

                    'delivered_at' => null,
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Final Status
        |--------------------------------------------------------------------------
        */

        $status =
            $failedCount > 0 && $sentCount === 0
            ? 'failed'
            : 'sent';


        $notification->update([
            'status' => $status,

            'sent_count' => $sentCount,

            'failed_count' => $failedCount,

            'sent_at' => now(),
        ]);


        return [
            'sent' => $sentCount,

            'failed' => $failedCount,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Notification History
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        $query = Notification::with('creator');

        /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        /*
    |--------------------------------------------------------------------------
    | Status Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Target Type Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('target_type')) {

            $query->where(
                'target_type',
                $request->target_type
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Created By Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('created_by')) {

            $query->where(
                'created_by',
                $request->created_by
            );
        }

        /*
    |--------------------------------------------------------------------------
    | From Date
    |--------------------------------------------------------------------------
    */

        if ($request->filled('from_date')) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->from_date
            );
        }

        /*
    |--------------------------------------------------------------------------
    | To Date
    |--------------------------------------------------------------------------
    */

        if ($request->filled('to_date')) {

            $query->whereDate(
                'created_at',
                '<=',
                $request->to_date
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Sorting
    |--------------------------------------------------------------------------
    */

        $sort = $request->get('sort', 'id_asc');

        switch ($sort) {

            case 'id_desc':

                $query->orderBy('id', 'desc');

                break;

            case 'oldest':

                $query->orderBy('created_at', 'asc');

                break;

            case 'most_sent':

                $query->orderBy('sent_count', 'desc');

                break;

            case 'most_failed':

                $query->orderBy('failed_count', 'desc');

                break;

            case 'scheduled':

                $query->orderBy('scheduled_at', 'asc');

                break;

            case 'latest':

                $query->orderBy('created_at', 'desc');

                break;

            case 'id_asc':
            default:

                $query->orderBy('id', 'asc');

                break;
        }

        /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

        $notifications = $query
            ->paginate(5)
            ->withQueryString();

        /*
    |--------------------------------------------------------------------------
    | Admin Users
    |--------------------------------------------------------------------------
    */

        $creators = User::where(
            'role',
            'admin'
        )
            ->orderBy('name', 'asc')
            ->get();

        return view(
            'admin.notifications.history',
            compact(
                'notifications',
                'creators'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 1. CANCEL SCHEDULED NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function cancel(Notification $notification)
    {
        if ($notification->status !== 'scheduled') {

            return back()->with(
                'error',
                'Only scheduled notifications can be cancelled.'
            );
        }


        if (
            $notification->scheduled_at &&
            $notification->scheduled_at->isPast()
        ) {

            return back()->with(
                'error',
                'This notification is already due for processing and cannot be cancelled.'
            );
        }


        $notification->update([
            'status' => 'cancelled',
        ]);


        return back()->with(
            'success',
            "Notification #{$notification->id} cancelled successfully."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. DUPLICATE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function duplicate(Notification $notification)
    {
        session()->put(
            'duplicate_notification',
            [
                'title' => $notification->title,

                'body' => $notification->body,

                'image_url' => $notification->image_url,

                'target_type' => $notification->target_type,

                'target_value' => $notification->target_value,

                'click_action' => $notification->click_action,

                'action_buttons' =>
                $notification->action_buttons
                    ? json_encode(
                        $notification->action_buttons,
                        JSON_PRETTY_PRINT
                    )
                    : '',

                'data_payload' =>
                $notification->data_payload
                    ? json_encode(
                        $notification->data_payload,
                        JSON_PRETTY_PRINT
                    )
                    : '',
            ]
        );


        return redirect()
            ->route('admin.notifications.send')
            ->with(
                'success',
                "Notification #{$notification->id} copied. Review the details and send it."
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 3. EXPORT NOTIFICATION HISTORY CSV
    |--------------------------------------------------------------------------
    */

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Notification::with('creator');


        /*
        |--------------------------------------------------------------------------
        | Same Filters As History
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'title',
                    'like',
                    "%{$search}%"
                )

                    ->orWhere(
                        'body',
                        'like',
                        "%{$search}%"
                    );
            });
        }


        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }


        if ($request->filled('target_type')) {

            $query->where(
                'target_type',
                $request->target_type
            );
        }


        if ($request->filled('created_by')) {

            $query->where(
                'created_by',
                $request->created_by
            );
        }


        if ($request->filled('from_date')) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->from_date
            );
        }


        if ($request->filled('to_date')) {

            $query->whereDate(
                'created_at',
                '<=',
                $request->to_date
            );
        }


        $query->orderByDesc('created_at');


        $filename =
            'notification-history-'
            . now()->format('Y-m-d-H-i-s')
            . '.csv';


        return response()->streamDownload(
            function () use ($query) {

                $handle = fopen(
                    'php://output',
                    'w'
                );


                /*
                |--------------------------------------------------------------------------
                | CSV Header
                |--------------------------------------------------------------------------
                */

                fputcsv(
                    $handle,
                    [
                        'ID',
                        'Title',
                        'Body',
                        'Target Type',
                        'Target Value',
                        'Status',
                        'Sent Count',
                        'Failed Count',
                        'Read Count',
                        'Created By',
                        'Scheduled At',
                        'Sent At',
                        'Created At',
                    ]
                );


                /*
                |--------------------------------------------------------------------------
                | CSV Rows
                |--------------------------------------------------------------------------
                */

                $query->chunkById(
                    500,
                    function ($notifications) use ($handle) {

                        foreach ($notifications as $notification) {

                            fputcsv(
                                $handle,
                                [
                                    $notification->id,

                                    $notification->title,

                                    $notification->body,

                                    $notification->target_type,

                                    $notification->target_value,

                                    $notification->status,

                                    $notification->sent_count,

                                    $notification->failed_count,

                                    $notification->read_count,

                                    $notification->creator?->name
                                        ?? 'System',

                                    $notification->scheduled_at
                                        ?->format('Y-m-d H:i:s'),

                                    $notification->sent_at
                                        ?->format('Y-m-d H:i:s'),

                                    $notification->created_at
                                        ?->format('Y-m-d H:i:s'),
                                ]
                            );
                        }
                    }
                );


                fclose($handle);
            },
            $filename,
            [
                'Content-Type' =>
                'text/csv; charset=UTF-8',
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 4. BULK DELETE NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'notification_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'notification_ids.*' => [
                'integer',
                'exists:notifications,id',
            ],
        ]);


        $ids = $validated['notification_ids'];


        DB::transaction(function () use ($ids) {

            /*
            |--------------------------------------------------------------------------
            | Delete Delivery Logs First
            |--------------------------------------------------------------------------
            */

            NotificationLog::whereIn(
                'notification_id',
                $ids
            )->delete();


            /*
            |--------------------------------------------------------------------------
            | Delete Notifications
            |--------------------------------------------------------------------------
            */

            Notification::whereIn(
                'id',
                $ids
            )->delete();
        });


        return back()->with(
            'success',
            count($ids)
                . ' notification(s) deleted successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Analytics
    |--------------------------------------------------------------------------
    */

    public function analytics()
    {
        $totalSent =
            Notification::where('status', 'sent')
            ->sum('sent_count');


        $totalFailed =
            Notification::whereIn(
                'status',
                ['sent', 'failed']
            )
            ->sum('failed_count');


        $totalRead =
            Notification::where('status', 'sent')
            ->sum('read_count');


        $totalNotifications =
            Notification::count();


        $dailyStats =
            Notification::selectRaw(
                'DATE(created_at) as date,
                 SUM(sent_count) as sent,
                 SUM(failed_count) as failed,
                 SUM(read_count) as total_read'
            )
            ->whereIn(
                'status',
                ['sent', 'failed']
            )
            ->groupBy('date')
            ->orderBy(
                'date',
                'desc'
            )
            ->limit(30)
            ->get();


        $topNotifications =
            Notification::orderByDesc(
                'sent_count'
            )
            ->limit(5)
            ->get();


        return view(
            'admin.notifications.analytics',
            compact(
                'totalSent',
                'totalFailed',
                'totalRead',
                'totalNotifications',
                'dailyStats',
                'topNotifications'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Preferences
    |--------------------------------------------------------------------------
    */

    public function preferences()
    {
        $user = Auth::user();


        if (!$user) {

            return redirect()->route('login');
        }


        $preferences = $user->preferences;


        return view(
            'admin.notifications.preferences',
            compact('preferences')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Preference
    |--------------------------------------------------------------------------
    */

    public function updatePreference(
        Request $request
    ) {

        $request->validate([
            'notification_type' =>
            'required|string',

            'is_enabled' =>
            'required|boolean',
        ]);


        UserNotificationPreference::updateOrCreate(
            [
                'user_id' => Auth::id(),

                'notification_type' =>
                $request->notification_type,
            ],
            [
                'is_enabled' =>
                $request->is_enabled,
            ]
        );


        return back()->with(
            'success',
            'Preference updated successfully!'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Show Notification
    |--------------------------------------------------------------------------
    */

    public function show(
        Notification $notification
    ) {

        $logs = $notification
            ->logs()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(20);


        return view(
            'admin.notifications.show',
            compact(
                'notification',
                'logs'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Resend Failed Notifications
    |--------------------------------------------------------------------------
    */

    public function resend(
        Notification $notification,
        FirebaseService $firebase
    ) {

        $failedLogs =
            $notification
            ->logs()
            ->where('status', 'failed')
            ->where('user_id', '!=', 0)
            ->get();


        $options = [
            'image' =>
            $notification->image_url,

            'click_action' =>
            $notification->click_action,

            'data' =>
            $notification->data_payload ?? [],

            'action_buttons' =>
            $notification->action_buttons ?? [],
        ];


        $resentCount = 0;


        foreach ($failedLogs as $log) {

            $user = $log->user;


            if (
                !$user ||
                !$user->fcm_token
            ) {
                continue;
            }


            try {

                $result = $firebase->send(
                    $user->fcm_token,
                    $notification->title,
                    $notification->body,
                    $options
                );


                $success =
                    !isset($result['error']);


                $log->update([
                    'status' =>
                    $success
                        ? 'sent'
                        : 'failed',

                    'fcm_response' =>
                    json_encode($result),

                    'delivered_at' =>
                    $success
                        ? now()
                        : null,
                ]);


                if ($success) {
                    $resentCount++;
                }
            } catch (\Throwable $e) {

                $log->update([
                    'status' => 'failed',

                    'fcm_response' =>
                    $e->getMessage(),

                    'delivered_at' => null,
                ]);
            }
        }


        $notification->update([
            'sent_count' =>
            $notification->sent_count
                + $resentCount,

            'failed_count' =>
            max(
                0,
                $notification->failed_count
                    - $resentCount
            ),
        ]);


        return back()->with(
            'success',
            "Resent {$resentCount} failed notifications!"
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Get Target Users
    |--------------------------------------------------------------------------
    */

    private function getTargetUsers(
        string $targetType,
        ?string $targetValue
    ): \Illuminate\Database\Eloquent\Collection {

        return match ($targetType) {

            'all' =>
            User::whereNotNull(
                'fcm_token'
            )->get(),

            'specific_user' =>
            User::where(
                'id',
                $targetValue
            )
                ->whereNotNull(
                    'fcm_token'
                )
                ->get(),

            'role_based' =>
            User::where(
                'role',
                $targetValue
            )
                ->whereNotNull(
                    'fcm_token'
                )
                ->get(),

            default =>
            User::whereNotNull(
                'fcm_token'
            )->get(),
        };
    }
}
