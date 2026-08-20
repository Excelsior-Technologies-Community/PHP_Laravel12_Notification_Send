<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification #{{ $notification->id }} - Admin Panel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            background: #1a73e8;
            color: white;
            padding: 20px 30px;
            border-radius: 10px 10px 0 0;
        }

        .header h1 {
            font-size: 24px;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-links {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-links a {
            padding: 8px 16px;
            background: white;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            font-size: 13px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #1a73e8;
            color: white;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .detail-item {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .detail-item label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
        }

        .detail-item p {
            font-size: 14px;
            color: #333;
            margin-top: 3px;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Notification #{{ $notification->id }}</h1>
            <div style="margin-top: 10px;">
                <a href="{{ url('/admin/notifications') }}">Send</a>
                <a href="{{ url('/admin/notifications/history') }}">History</a>
                <a href="{{ url('/admin/notifications/analytics') }}">Analytics</a>
                <a href="{{ url('/admin/notifications/preferences') }}">Preferences</a>
            </div>
        </div>

        <div class="content">
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Title</label>
                    <p><strong>{{ $notification->title }}</strong></p>
                </div>
                <div class="detail-item">
                    <label>Status</label>
                    <p>
                        @if($notification->status === 'sent')
                        <span class="badge badge-success">Sent</span>
                        @elseif($notification->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                        @else
                        <span class="badge badge-danger">Failed</span>
                        @endif
                    </p>
                </div>
                <div class="detail-item">
                    <label>Target</label>
                    <p>
                        {{ ucfirst(str_replace('_', ' ', $notification->target_type)) }}
                        {{ $notification->target_value ? '(' . $notification->target_value . ')' : '' }}
                    </p>
                    <div class="detail-item">
                        <label>Sent At</label>
                        <p>{{ $notification->sent_at?->format('M d, Y H:i:s') ?? 'Not sent yet' }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Sent Count</label>
                        <p>{{ $notification->sent_count }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Failed Count</label>
                        <p>{{ $notification->failed_count }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Read Count</label>
                        <p>{{ $notification->read_count }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Created By</label>
                        <p>{{ $notification->creator?->name ?? 'System' }}</p>
                    </div>
                    @if($notification->image_url)
                    <div class="detail-item" style="grid-column: 1 / -1;">
                        <label>Image</label>
                        <p><img src="{{ $notification->image_url }}" style="max-width: 300px; border-radius: 6px;" alt="Notification Image"></p>
                    </div>
                    @endif
                    @if($notification->click_action)
                    <div class="detail-item">
                        <label>Click Action</label>
                        <p><code>{{ $notification->click_action }}</code></p>
                    </div>
                    @endif
                    @if($notification->action_buttons)
                    <div class="detail-item" style="grid-column: 1 / -1;">
                        <label>Action Buttons</label>
                        <p>{{ json_encode($notification->action_buttons, JSON_PRETTY_PRINT) }}</p>
                    </div>
                    @endif
                    @if($notification->data_payload)
                    <div class="detail-item" style="grid-column: 1 / -1;">
                        <label>Data Payload</label>
                        <p><code>{{ json_encode($notification->data_payload, JSON_PRETTY_PRINT) }}</code></p>
                    </div>
                    @endif
                </div>

                <h3 style="margin-bottom: 15px;">Delivery Logs</h3>
                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Status</th>
                            <th>Delivered At</th>
                            <th>Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>#{{ $log->user_id }}</td>
                            <td>
                                @if($log->status === 'sent')
                                <span class="badge badge-success">Sent</span>
                                @else
                                <span class="badge badge-danger">Failed</span>
                                @endif
                            </td>
                            <td>{{ $log->delivered_at?->format('M d, Y H:i') ?? '-' }}</td>
                            <td><code style="font-size: 11px; max-width: 300px; overflow: hidden; text-overflow: ellipsis; display: inline-block;">{{ $log->fcm_response }}</code></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="margin-top: 20px;">
                    <a href="{{ url('/admin/notifications/history') }}" class="btn btn-primary">Back to History</a>
                    @if($notification->failed_count > 0)
                    <form method="POST" action="{{ url('/admin/notifications/' . $notification->id . '/resend') }}" style="display:inline;">
                        @csrf @method('POST')
                        <button type="submit" class="btn btn-success" onclick="return confirm('Resend all failed notifications?')">Resend Failed</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
</body>

</html>