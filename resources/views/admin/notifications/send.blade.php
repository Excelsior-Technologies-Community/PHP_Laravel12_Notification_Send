<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notification - Admin Panel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { background: #1a73e8; color: white; padding: 20px 30px; border-radius: 10px 10px 0 0; }
        .header h1 { font-size: 24px; }
        .header a { color: white; text-decoration: none; margin-right: 15px; font-size: 14px; }
        .form-container { background: white; padding: 30px; border-radius: 0 0 10px 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group small { color: #888; font-size: 12px; }
        .btn { padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: 600; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .nav-links { margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .nav-links a { padding: 8px 16px; background: white; border-radius: 6px; text-decoration: none; color: #333; box-shadow: 0 1px 3px rgba(0,0,0,0.1); font-size: 13px; }
        .nav-links a:hover, .nav-links a.active { background: #1a73e8; color: white; }
        .checkbox-group { display: flex; align-items: center; gap: 8px; }
        .checkbox-group input[type="checkbox"] { width: auto; }
        .json-help { background: #f8f9fa; padding: 8px 12px; border-radius: 4px; font-size: 12px; color: #666; margin-top: 4px; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Send Notification</h1>
            <div style="margin-top: 10px;">
                <a href="{{ url('/admin/notifications') }}">Send</a>
                <a href="{{ url('/admin/notifications/history') }}">History</a>
                <a href="{{ url('/admin/notifications/analytics') }}">Analytics</a>
                <a href="{{ url('/admin/notifications/preferences') }}">Preferences</a>
            </div>
        </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ url('/admin/notifications/send') }}">
                @csrf

                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required placeholder="Enter notification title" maxlength="255">
                </div>

                <div class="form-group">
                    <label for="body">Message Body *</label>
                    <textarea id="body" name="body" required placeholder="Enter notification message"></textarea>
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL (Optional)</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://example.com/banner.jpg">
                    <small>Add a banner or promotional image URL</small>
                </div>

                <div class="form-group">
                    <label for="target_type">Target Audience *</label>
                    <select id="target_type" name="target_type" onchange="toggleTargetValue()">
                        <option value="all">All Users (Topic Broadcast)</option>
                        <option value="specific_user">Specific User</option>
                        <option value="role_based">Role Based</option>
                    </select>
                </div>

                <div class="form-group" id="targetValueGroup" style="display:none;">
                    <label for="target_value">Target Value *</label>
                    <input type="text" id="target_value" name="target_value" placeholder="Enter user ID or role name">
                    <small id="targetValueHelp">Enter a specific user ID or role name (e.g., "customer", "seller")</small>
                </div>

                <div class="form-group">
                    <label for="click_action">Click Action / Deep Link (Optional)</label>
                    <input type="text" id="click_action" name="click_action" placeholder="/products/12 or /orders/5">
                    <small>URL to open when user taps the notification</small>
                </div>

                <div class="form-group">
                    <label for="action_buttons">Action Buttons (Optional)</label>
                    <textarea id="action_buttons" name="action_buttons" placeholder='[{"label": "Accept", "action": "accept"}, {"label": "Reject", "action": "reject"}]'></textarea>
                    <div class="json-help">Format: JSON array of objects with <code>label</code> and <code>action</code> keys</div>
                </div>

                <div class="form-group">
                    <label for="data_payload">Data Payload (Optional)</label>
                    <textarea id="data_payload" name="data_payload" placeholder='{"key": "value", "product_id": 123}'></textarea>
                    <div class="json-help">Custom key-value data sent with the notification</div>
                </div>

                <button type="submit" class="btn btn-primary">Send Notification</button>
                <a href="{{ url('/admin/notifications/history') }}" class="btn btn-secondary">View History</a>
            </form>
        </div>
    </div>

    <script>
        function toggleTargetValue() {
            const type = document.getElementById('target_type').value;
            const group = document.getElementById('targetValueGroup');
            const help = document.getElementById('targetValueHelp');
            const input = document.getElementById('target_value');

            if (type === 'all') {
                group.style.display = 'none';
                input.removeAttribute('required');
            } else if (type === 'specific_user') {
                group.style.display = 'block';
                input.setAttribute('required', 'required');
                help.textContent = 'Enter the user ID (numeric)';
            } else if (type === 'role_based') {
                group.style.display = 'block';
                input.setAttribute('required', 'required');
                help.textContent = 'Enter the role name (e.g., "customer", "seller")';
            }
        }
    </script>
</body>
</html>