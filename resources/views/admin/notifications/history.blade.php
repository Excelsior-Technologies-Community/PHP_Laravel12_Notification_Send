<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification History - Admin Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { background: #1a73e8; color: white; padding: 20px 30px; border-radius: 10px 10px 0 0; }
        .header h1 { font-size: 24px; }
        .header a { color: white; text-decoration: none; margin-right: 15px; font-size: 14px; }
        .table-container { background: white; padding: 20px; border-radius: 0 0 10px 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto; }
        .nav-links { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .nav-links a { padding: 8px 16px; background: white; border-radius: 6px; text-decoration: none; color: #333; box-shadow: 0 1px 3px rgba(0,0,0,0.1); font-size: 13px; }
        .nav-links a:hover, .nav-links a.active { background: #1a73e8; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; color: #333; font-size: 13px; text-transform: uppercase; }
        tr:hover { background: #f8f9fa; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-success { background: #28a745; color: white; }
        .pagination { margin-top: 20px; display: flex; gap: 5px; justify-content: center; }
        .pagination a { padding: 6px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333; font-size: 13px; }
        .pagination a.active { background: #1a73e8; color: white; border-color: #1a73e8; }
        .stats { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .stat-card { background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); flex: 1; min-width: 150px; }
        .stat-card .number { font-size: 28px; font-weight: 700; color: #1a73e8; }
        .stat-card .label { font-size: 12px; color: #888; text-transform: uppercase; }
        .filter-form { margin-bottom: 15px; display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
        .filter-form input, .filter-form select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; }
        .filter-form button { padding: 8px 16px; background: #1a73e8; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Notification History</h1>
            <div style="margin-top: 10px;">
                <a href="{{ url('/admin/notifications') }}">Send</a>
                <a href="{{ url('/admin/notifications/history') }}" class="active">History</a>
                <a href="{{ url('/admin/notifications/analytics') }}">Analytics</a>
                <a href="{{ url('/admin/notifications/preferences') }}">Preferences</a>
            </div>
        </div>

        <div class="table-container">
            <div class="stats">
                <div class="stat-card">
                    <div class="number">{{ $notifications->total() }}</div>
                    <div class="label">Total Notifications</div>
                </div>
                <div class="stat-card">
                    <div class="number">{{ $notifications->where('status', 'sent')->count() }}</div>
                    <div class="label">Sent</div>
                </div>
                <div class="stat-card">
                    <div class="number">{{ $notifications->where('status', 'pending')->count() }}</div>
                    <div class="label">Pending</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Target</th>
                        <th>Sent</th>
                        <th>Failed</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $notif)
                        <tr>
                            <td>#{{ $notif->id }}</td>
                            <td><strong>{{ Str::limit($notif->title, 40) }}</strong></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $notif->target_type)) }}</td>
                            <td><span class="badge badge-success">{{ $notif->sent_count }}</span></td>
                            <td><span class="badge badge-danger">{{ $notif->failed_count }}</span></td>
                            <td>
                                @if($notif->status === 'sent')
                                    <span class="badge badge-success">Sent</span>
                                @elseif($notif->status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-danger">Failed</span>
                                @endif
                            </td>
                            <td>{{ $notif->creator?->name ?? 'System' }}</td>
                            <td>{{ $notif->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                <a href="{{ url('/admin/notifications/' . $notif->id) }}" class="btn btn-primary btn-sm">View</a>
                                @if($notif->failed_count > 0)
                                    <form method="POST" action="{{ url('/admin/notifications/' . $notif->id . '/resend') }}" style="display:inline;">
                                        @csrf @method('POST')
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Resend failed notifications?')">Resend</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</body>
</html>