<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Send Notification - Admin Panel</title>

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
            max-width: 800px;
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

        .header a:hover {
            text-decoration: underline;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group small {
            color: #888;
            font-size: 12px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
        }

        .btn-primary:hover {
            background: #1557b0;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            font-size: 13px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #1a73e8;
            color: white;
        }

        .json-help {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }

        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 13px;
        }

        /* Schedule section */
        .schedule-box {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .schedule-box h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }

        .schedule-options {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .radio-option input {
            width: auto;
        }

        #scheduleDateGroup {
            display: none;
        }

        .required {
            color: red;
        }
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

        {{-- Success --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- Error --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>

                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form method="POST"
              action="{{ url('/admin/notifications/send') }}">

            @csrf


            {{-- TITLE --}}
            <div class="form-group">

                <label for="title">
                    Title <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Enter notification title"
                    maxlength="255"
                >

            </div>


            {{-- BODY --}}
            <div class="form-group">

                <label for="body">
                    Message Body <span class="required">*</span>
                </label>

                <textarea
                    id="body"
                    name="body"
                    required
                    placeholder="Enter notification message"
                >{{ old('body') }}</textarea>

            </div>


            {{-- IMAGE --}}
            <div class="form-group">

                <label for="image_url">
                    Image URL (Optional)
                </label>

                <input
                    type="url"
                    id="image_url"
                    name="image_url"
                    value="{{ old('image_url') }}"
                    placeholder="https://example.com/banner.jpg"
                >

                <small>
                    Add a banner or promotional image URL
                </small>

            </div>


            {{-- TARGET TYPE --}}
            <div class="form-group">

                <label for="target_type">
                    Target Audience <span class="required">*</span>
                </label>

                <select
                    id="target_type"
                    name="target_type"
                    onchange="toggleTargetValue()"
                >

                    <option
                        value="all"
                        {{ old('target_type', 'all') === 'all' ? 'selected' : '' }}
                    >
                        All Users
                    </option>

                    <option
                        value="specific_user"
                        {{ old('target_type') === 'specific_user' ? 'selected' : '' }}
                    >
                        Specific User
                    </option>

                    <option
                        value="role_based"
                        {{ old('target_type') === 'role_based' ? 'selected' : '' }}
                    >
                        Role Based
                    </option>

                </select>

            </div>


            {{-- TARGET VALUE --}}
            <div
                class="form-group"
                id="targetValueGroup"
                style="display:none;"
            >

                <label for="target_value">
                    Target Value <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="target_value"
                    name="target_value"
                    value="{{ old('target_value') }}"
                    placeholder="Enter user ID or role name"
                >

                <small id="targetValueHelp">
                    Enter a specific user ID or role name.
                </small>

            </div>


            {{-- CLICK ACTION --}}
            <div class="form-group">

                <label for="click_action">
                    Click Action / Deep Link (Optional)
                </label>

                <input
                    type="text"
                    id="click_action"
                    name="click_action"
                    value="{{ old('click_action') }}"
                    placeholder="/products/12 or /orders/5"
                >

                <small>
                    URL to open when user taps the notification.
                </small>

            </div>


            {{-- ACTION BUTTONS --}}
            <div class="form-group">

                <label for="action_buttons">
                    Action Buttons (Optional)
                </label>

                <textarea
                    id="action_buttons"
                    name="action_buttons"
                    placeholder='[{"label":"Accept","action":"accept"},{"label":"Reject","action":"reject"}]'
                >{{ old('action_buttons') }}</textarea>

                <div class="json-help">
                    Format: JSON array of objects with
                    <code>label</code> and
                    <code>action</code> keys.
                </div>

            </div>


            {{-- DATA PAYLOAD --}}
            <div class="form-group">

                <label for="data_payload">
                    Data Payload (Optional)
                </label>

                <textarea
                    id="data_payload"
                    name="data_payload"
                    placeholder='{"key":"value","product_id":123}'
                >{{ old('data_payload') }}</textarea>

                <div class="json-help">
                    Custom key-value data sent with the notification.
                </div>

            </div>


            {{-- SCHEDULE --}}
            <div class="schedule-box">

                <h3>
                    Notification Delivery
                </h3>

                <div class="schedule-options">

                    <label class="radio-option">

                        <input
                            type="radio"
                            name="send_type"
                            value="now"
                            {{ old('send_type', 'now') === 'now' ? 'checked' : '' }}
                            onchange="toggleSchedule()"
                        >

                        Send Now

                    </label>


                    <label class="radio-option">

                        <input
                            type="radio"
                            name="send_type"
                            value="scheduled"
                            {{ old('send_type') === 'scheduled' ? 'checked' : '' }}
                            onchange="toggleSchedule()"
                        >

                        Schedule Notification

                    </label>

                </div>


                <div
                    id="scheduleDateGroup"
                    style="{{ old('send_type') === 'scheduled' ? 'display:block;' : 'display:none;' }}"
                >

                    <label for="scheduled_at">
                        Scheduled Date & Time
                        <span class="required">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="scheduled_at"
                        name="scheduled_at"
                        value="{{ old('scheduled_at') }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                    >

                    <small>
                        Select a future date and time for the notification.
                    </small>

                </div>

            </div>


            {{-- BUTTONS --}}
            <button
                type="submit"
                class="btn btn-primary"
                id="submitButton"
            >
                Send Notification
            </button>

            <a
                href="{{ url('/admin/notifications/history') }}"
                class="btn btn-secondary"
            >
                View History
            </a>

        </form>

    </div>

</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | Target Value
    |--------------------------------------------------------------------------
    */

    function toggleTargetValue() {

        const type = document.getElementById('target_type').value;

        const group = document.getElementById('targetValueGroup');

        const help = document.getElementById('targetValueHelp');

        const input = document.getElementById('target_value');


        if (type === 'all') {

            group.style.display = 'none';

            input.removeAttribute('required');

        }

        else if (type === 'specific_user') {

            group.style.display = 'block';

            input.setAttribute('required', 'required');

            help.textContent =
                'Enter the user ID (numeric).';

        }

        else if (type === 'role_based') {

            group.style.display = 'block';

            input.setAttribute('required', 'required');

            help.textContent =
                'Enter the role name (e.g. customer, seller).';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Schedule Toggle
    |--------------------------------------------------------------------------
    */

    function toggleSchedule() {

        const selected =
            document.querySelector(
                'input[name="send_type"]:checked'
            );

        const scheduleGroup =
            document.getElementById('scheduleDateGroup');

        const scheduledInput =
            document.getElementById('scheduled_at');

        const submitButton =
            document.getElementById('submitButton');


        if (!selected) {
            return;
        }


        if (selected.value === 'scheduled') {

            scheduleGroup.style.display = 'block';

            scheduledInput.setAttribute(
                'required',
                'required'
            );

            submitButton.textContent =
                'Schedule Notification';

        } else {

            scheduleGroup.style.display = 'none';

            scheduledInput.removeAttribute(
                'required'
            );

            submitButton.textContent =
                'Send Notification';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Initialize
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            toggleTargetValue();

            toggleSchedule();

        }
    );

</script>

</body>
</html>