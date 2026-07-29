<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - Admin Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { background: #1a73e8; color: white; padding: 20px 30px; border-radius: 10px 10px 0 0; }
        .header h1 { font-size: 24px; }
        .header a { color: white; text-decoration: none; margin-right: 15px; font-size: 14px; }
        .content { background: white; padding: 30px; border-radius: 0 0 10px 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-links { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .nav-links a { padding: 8px 16px; background: white; border-radius: 6px; text-decoration: none; color: #333; box-shadow: 0 1px 3px rgba(0,0,0,0.1); font-size: 13px; }
        .nav-links a:hover, .nav-links a.active { background: #1a73e8; color: white; }
        .stats { display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 8px; flex: 1; min-width: 150px; text-align: center; border-left: 4px solid #1a73e8; }
        .stat-card.success { border-left-color: #28a745; }
        .stat-card.danger { border-left-color: #dc3545; }
        .stat-card.warning { border-left-color: #ffc107; }
        .stat-card .number { font-size: 32px; font-weight: 700; color: #333; }
        .stat-card .label { font-size: 12px; color: #888; text-transform: uppercase; margin-top: 5px; }
        .chart-container { margin-bottom: 30px; }
        .chart-container h3 { margin-bottom: 15px; color: #333; }
        .bar-chart { display: flex; align-items: end; gap: 4px; height: 200px; padding: 10px 0; border-bottom: 2px solid #ddd; }
        .bar { flex: 1; background: #1a73e8; border-radius: 3px 3px 0 0; min-width: 20px; position: relative; transition: background 0.2s; }
        .bar:hover { background: #1557b0; }
        .bar-label { position: absolute; bottom: -20px; left: 50%; transform: translateX(-50%); font-size: 10px; color: #888; white-space: nowrap; }
        .bar-value { position: absolute; top: -18px; left: 50%; transform: translateX(-50%); font-size: 10px; font-weight: 600; color: #333; }
        .table-container { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 13px; }
        th { background: #f8f9fa; font-weight: 600; }
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Analytics Dashboard</h1>
            <div style="margin-top: 10px;">
                <a href="{{ url('/admin/notifications') }}">Send</a>
                <a href="{{ url('/admin/notifications/history') }}">History</a>
                <a href="{{ url('/admin/notifications/analytics') }}" class="active">Analytics</a>
                <a href="{{ url('/admin/notifications/preferences') }}">Preferences</a>
            </div>
        </div>

        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <div class="number">{{ $totalSent }}</div>
                    <div class="label">Total Sent</div>
                </div>
                <div class="stat-card success">
                    <div class="number">{{ $totalRead }}</div>
                    <div class="label">Total Read</div>
                </div>
                <div class="stat-card danger">
                    <div class="number">{{ $totalFailed }}</div>
                    <div class="label">Total Failed</div>
                </div>
                <div class="stat-card warning">
                    <div class="number">{{ $totalNotifications }}</div>
                    <div class="label">Total Notifications</div>
                </div>
            </div>

            <div class="chart-container">
                <h3>Daily Stats (Last 30 Days)</h3>
                @if($dailyStats->isNotEmpty())
                    <div class="bar-chart">
                        @php
                            $maxVal = $dailyStats->max(function($s) { return max($s->sent, $s->failed); });
                            $maxVal = max($maxVal, 1);
                        @endphp
                        @foreach($dailyStats as $stat)
                            <div class="bar" style="height: {{ max(($stat->sent / $maxVal) * 180, 4) }}px;" title="Sent: {{ $stat->sent }}">
                                <span class="bar-value">{{ $stat->sent }}</span>
                                <span class="bar-label">{{ \Carbon\Carbon::parse($stat->date)->format('M d') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div style="display: flex; gap: 20px; margin-top: 30px; font-size: 12px;">
                        <span><span style="display: inline-block; width: 12px; height: 12px; background: #1a73e8; border-radius: 2px;"></span> Sent</span>
                        <span><span style="display: inline-block; width: 12px; height: 12px; background: #dc3545; border-radius: 2px;"></span> Failed</span>
                    </div>
                @else
                    <p style="color: #888; text-align: center; padding: 40px;">No data available yet. Send some notifications first!</p>
                @endif
            </div>

            <div class="table-container">
                <h3>Top Notifications (By Sent Count)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Sent</th>
                            <th>Failed</th>
                            <th>Read</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topNotifications as $notif)
                            <tr>
                                <td><strong>{{ Str::limit($notif->title, 50) }}</strong></td>
                                <td><span class="badge badge-success">{{ $notif->sent_count }}</span></td>
                                <td><span class="badge badge-danger">{{ $notif->failed_count }}</span></td>
                                <td>{{ $notif->read_count }}</td>
                                <td>{{ $notif->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>