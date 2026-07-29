<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Preferences - Admin Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; }
        .header { background: #1a73e8; color: white; padding: 20px 30px; border-radius: 10px 10px 0 0; }
        .header h1 { font-size: 24px; }
        .header a { color: white; text-decoration: none; margin-right: 15px; font-size: 14px; }
        .form-container { background: white; padding: 30px; border-radius: 0 0 10px 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-links { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .nav-links a { padding: 8px 16px; background: white; border-radius: 6px; text-decoration: none; color: #333; box-shadow: 0 1px 3px rgba(0,0,0,0.1); font-size: 13px; }
        .nav-links a:hover, .nav-links a.active { background: #1a73e8; color: white; }
        .preference-item { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #eee; }
        .preference-item:last-child { border-bottom: none; }
        .preference-info h4 { font-size: 15px; color: #333; }
        .preference-info p { font-size: 12px; color: #888; margin-top: 3px; }
        .toggle { position: relative; width: 50px; height: 26px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #ccc; border-radius: 26px; transition: 0.3s; }
        .toggle-slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background: white; border-radius: 50%; transition: 0.3s; }
        .toggle input:checked + .toggle-slider { background: #1a73e8; }
        .toggle input:checked + .toggle-slider:before { transform: translateX(24px); }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Notification Preferences</h1>
            <div style="margin-top: 10px;">
                <a href="{{ url('/admin/notifications') }}">Send</a>
                <a href="{{ url('/admin/notifications/history') }}">History</a>
                <a href="{{ url('/admin/notifications/analytics') }}">Analytics</a>
                <a href="{{ url('/admin/notifications/preferences') }}" class="active">Preferences</a>
            </div>
        </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ url('/admin/notifications/preferences') }}">
                @csrf

                <div class="preference-item">
                    <div class="preference-info">
                        <h4>All Notifications</h4>
                        <p>Receive all types of notifications</p>
                    </div>
                    <label class="toggle">
                        <input type="checkbox" name="is_enabled" value="1" {{ $preferences->where('notification_type', 'all')->first()?->is_enabled ?? true ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <h4>Promotional Notifications</h4>
                        <p>Receive promotional offers and updates</p>
                    </div>
                    <label class="toggle">
                        <input type="checkbox" name="is_enabled" value="1" {{ $preferences->where('notification_type', 'promotional')->first()?->is_enabled ?? true ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <h4>Order Notifications</h4>
                        <p>Receive updates about your orders</p>
                    </div>
                    <label class="toggle">
                        <input type="checkbox" name="is_enabled" value="1" {{ $preferences->where('notification_type', 'order')->first()?->is_enabled ?? true ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <h4>Alert Notifications</h4>
                        <p>Receive important alerts and warnings</p>
                    </div>
                    <label class="toggle">
                        <input type="checkbox" name="is_enabled" value="1" {{ $preferences->where('notification_type', 'alert')->first()?->is_enabled ?? true ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Save Preferences</button>
            </form>
        </div>
    </div>
</body>
</html>