<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendScheduledNotifications extends Command
{
    protected $signature = 'notifications:send-scheduled';

    protected $description = 'Send scheduled Firebase notifications that are due';

    public function handle(FirebaseService $firebase): int
    {
        $notifications = Notification::where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->get();

        if ($notifications->isEmpty()) {
            $this->info('No scheduled notifications are due.');

            return self::SUCCESS;
        }

        foreach ($notifications as $notification) {

            $this->info(
                "Processing scheduled notification #{$notification->id}..."
            );

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Processing
            |--------------------------------------------------------------------------
            */

            $updated = Notification::where('id', $notification->id)
                ->where('status', 'scheduled')
                ->update([
                    'status' => 'pending',
                    'started_at' => now(),
                ]);

            if ($updated === 0) {
                $this->warn(
                    "Notification #{$notification->id} is already being processed. Skipping."
                );

                continue;
            }

            try {

                /*
                |--------------------------------------------------------------------------
                | Firebase Options
                |--------------------------------------------------------------------------
                */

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

                $users = match ($notification->target_type) {

                    'all' => User::whereNotNull('fcm_token')->get(),

                    'specific_user' => User::where(
                        'id',
                        $notification->target_value
                    )
                        ->whereNotNull('fcm_token')
                        ->get(),

                    'role_based' => User::where(
                        'role',
                        $notification->target_value
                    )
                        ->whereNotNull('fcm_token')
                        ->get(),

                    default => collect(),
                };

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

                            'delivered_at' => $status === 'sent'
                                ? now()
                                : null,
                        ]);

                    } catch (\Throwable $e) {

                        $failedCount++;

                        NotificationLog::create([
                            'notification_id' => $notification->id,

                            'user_id' => $user->id,

                            'status' => 'failed',

                            'fcm_response' => $e->getMessage(),

                            'delivered_at' => null,
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Determine Final Status
                |--------------------------------------------------------------------------
                */

                if ($sentCount > 0 && $failedCount > 0) {

                    $status = 'sent';

                } elseif ($sentCount > 0) {

                    $status = 'sent';

                } elseif ($failedCount > 0) {

                    $status = 'failed';

                } else {

                    $status = 'failed';
                }

                /*
                |--------------------------------------------------------------------------
                | Update Notification
                |--------------------------------------------------------------------------
                */

                $notification->update([
                    'status' => $status,

                    'sent_count' => $sentCount,

                    'failed_count' => $failedCount,

                    'sent_at' => now(),
                ]);

                $this->info(
                    "Notification #{$notification->id} completed: {$sentCount} sent, {$failedCount} failed."
                );

            } catch (\Throwable $e) {

                $notification->update([
                    'status' => 'failed',

                    'failed_count' => $notification->failed_count + 1,
                ]);

                $this->error(
                    "Notification #{$notification->id} failed: "
                    . $e->getMessage()
                );
            }
        }

        return self::SUCCESS;
    }
}