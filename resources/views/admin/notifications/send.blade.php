<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Send Notification - Admin Panel</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            padding: 30px;
            color: #1f2937;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(135deg,
                    #1a73e8,
                    #1557b0);
            color: white;
            padding: 25px 30px;
            border-radius: 14px 14px 0 0;
        }

        .header h1 {
            font-size: 26px;
        }

        .header p {
            margin-top: 6px;
            opacity: .85;
            font-size: 14px;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
            font-size: 14px;
        }

        .header a:hover {
            text-decoration: underline;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
            color: #374151;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, .12);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group small {
            color: #6b7280;
            font-size: 12px;
            display: block;
            margin-top: 6px;
        }

        .required {
            color: #dc2626;
        }

        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
        }

        .btn-primary:hover {
            background: #1557b0;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-preview {
            background: #7c3aed;
            color: white;
        }

        .btn-preview:hover {
            background: #6d28d9;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .json-help {
            background: #f8fafc;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .schedule-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 22px;
        }

        .schedule-box h3 {
            margin-bottom: 15px;
            font-size: 16px;
        }

        .schedule-options {
            display: flex;
            gap: 25px;
            margin-bottom: 18px;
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

        /* Preview */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .65);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        }

        .modal-header {
            padding: 18px 22px;
            background: #1a73e8;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 18px;
        }

        .close-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 25px;
            cursor: pointer;
        }

        .notification-preview {
            padding: 22px;
        }

        .preview-device {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 15px;
        }

        .preview-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .1);
        }

        .preview-app {
            color: #64748b;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .preview-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .preview-body {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.5;
        }

        .preview-image {
            width: 100%;
            max-height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 12px;
            display: none;
        }

        .preview-action {
            margin-top: 12px;
            font-size: 12px;
            color: #7c3aed;
        }

        .preview-actions {
            margin-top: 12px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .preview-action-btn {
            border: 1px solid #1a73e8;
            color: #1a73e8;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
        }

        @media (max-width: 600px) {

            body {
                padding: 12px;
            }

            .form-container {
                padding: 20px;
            }

            .schedule-options {
                flex-direction: column;
                gap: 10px;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="header">

            <h1>Send Notification</h1>

            <p>
                Create, preview and deliver Firebase notifications.
            </p>

            <div style="margin-top:15px;">

                <a href="{{ url('/admin/notifications') }}">
                    Send
                </a>

                <a href="{{ url('/admin/notifications/history') }}">
                    History
                </a>

                <a href="{{ url('/admin/notifications/analytics') }}">
                    Analytics
                </a>

                <a href="{{ url('/admin/notifications/preferences') }}">
                    Preferences
                </a>

            </div>

        </div>


        <div class="form-container">

            @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

            @endif


            @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

            @endif


            @if($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Please fix the following errors:
                </strong>

                <ul style="margin-top:8px;padding-left:20px;">

                    @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif


            <form
                method="POST"
                action="{{ url('/admin/notifications/send') }}">

                @csrf


                {{-- TITLE --}}

                <div class="form-group">

                    <label for="title">

                        Title
                        <span class="required">*</span>

                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        maxlength="255"
                        placeholder="Enter notification title">

                </div>


                {{-- BODY --}}

                <div class="form-group">

                    <label for="body">

                        Message Body
                        <span class="required">*</span>

                    </label>

                    <textarea
                        id="body"
                        name="body"
                        required
                        placeholder="Enter notification message">{{ old('body') }}</textarea>

                </div>


                {{-- IMAGE --}}

                <div class="form-group">

                    <label for="image_url">
                        Image URL
                    </label>

                    <input
                        type="url"
                        id="image_url"
                        name="image_url"
                        value="{{ old('image_url') }}"
                        placeholder="https://example.com/banner.jpg">

                    <small>
                        Optional notification image.
                    </small>

                </div>


                {{-- TARGET TYPE --}}

                <div class="form-group">

                    <label for="target_type">

                        Target Audience
                        <span class="required">*</span>

                    </label>

                    <select
                        id="target_type"
                        name="target_type"
                        onchange="toggleTargetValue()">

                        <option
                            value="all"
                            {{ old('target_type', 'all') === 'all'
                            ? 'selected'
                            : '' }}>
                            All Users
                        </option>

                        <option
                            value="specific_user"
                            {{ old('target_type') === 'specific_user'
                            ? 'selected'
                            : '' }}>
                            Specific User
                        </option>

                        <option
                            value="role_based"
                            {{ old('target_type') === 'role_based'
                            ? 'selected'
                            : '' }}>
                            Role Based
                        </option>

                    </select>

                </div>


                {{-- TARGET VALUE --}}

                <div
                    class="form-group"
                    id="targetValueGroup"
                    style="display:none;">

                    <label for="target_value">

                        Target Value
                        <span class="required">*</span>

                    </label>

                    <input
                        type="text"
                        id="target_value"
                        name="target_value"
                        value="{{ old('target_value') }}"
                        placeholder="Enter user ID or role">

                    <small id="targetValueHelp">
                        Enter target value.
                    </small>

                </div>


                {{-- CLICK ACTION --}}

                <div class="form-group">

                    <label for="click_action">
                        Click Action / Deep Link
                    </label>

                    <input
                        type="text"
                        id="click_action"
                        name="click_action"
                        value="{{ old('click_action') }}"
                        placeholder="/products/12">

                </div>


                {{-- ACTION BUTTONS --}}

                <div class="form-group">

                    <label for="action_buttons">
                        Action Buttons
                    </label>

                    <textarea
                        id="action_buttons"
                        name="action_buttons"
                        placeholder='[{"label":"Accept","action":"accept"}]'>{{ old('action_buttons') }}</textarea>

                    <div class="json-help">

                        Example:

                        <code>
                            [{"label":"Accept","action":"accept"}]
                        </code>

                    </div>

                </div>


                {{-- DATA PAYLOAD --}}

                <div class="form-group">

                    <label for="data_payload">
                        Data Payload
                    </label>

                    <textarea
                        id="data_payload"
                        name="data_payload"
                        placeholder='{"product_id":123}'>{{ old('data_payload') }}</textarea>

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
                                {{ old('send_type', 'now') === 'now'
                                ? 'checked'
                                : '' }}
                                onchange="toggleSchedule()">

                            Send Now

                        </label>


                        <label class="radio-option">

                            <input
                                type="radio"
                                name="send_type"
                                value="scheduled"
                                {{ old('send_type') === 'scheduled'
                                ? 'checked'
                                : '' }}
                                onchange="toggleSchedule()">

                            Schedule Notification

                        </label>

                    </div>


                    <div
                        id="scheduleDateGroup"
                        style="display:none;">

                        <label for="scheduled_at">

                            Scheduled Date & Time

                            <span class="required">*</span>

                        </label>

                        <input
                            type="datetime-local"
                            id="scheduled_at"
                            name="scheduled_at"
                            value="{{ old('scheduled_at') }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}">

                        <small>
                            Select a future date and time.
                        </small>

                    </div>

                </div>


                {{-- BUTTONS --}}

                <div
                    style="
                    display:flex;
                    gap:10px;
                    flex-wrap:wrap;
                ">

                    <button
                        type="button"
                        class="btn btn-preview"
                        onclick="openPreview()">
                        👁️ Preview
                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="submitButton">
                        Send Notification
                    </button>


                    <a
                        href="{{ url('/admin/notifications/history') }}"
                        class="btn btn-secondary">
                        View History
                    </a>

                </div>

            </form>

        </div>

    </div>


    {{-- PREVIEW MODAL --}}

    <div
        id="previewModal"
        class="modal"
        onclick="closePreviewOnOutside(event)">

        <div class="modal-box">

            <div class="modal-header">

                <h2>
                    👁️ Notification Preview
                </h2>

                <button
                    class="close-btn"
                    onclick="closePreview()">
                    ×
                </button>

            </div>


            <div class="notification-preview">

                <div class="preview-device">

                    <div class="preview-card">

                        <div class="preview-app">
                            Firebase Notification
                        </div>

                        <div
                            class="preview-title"
                            id="previewTitle">
                            Notification Title
                        </div>

                        <div
                            class="preview-body"
                            id="previewBody">
                            Notification message will appear here.
                        </div>

                        <img
                            id="previewImage"
                            class="preview-image"
                            alt="Notification preview">

                        <div
                            class="preview-action"
                            id="previewAction"
                            style="display:none;"></div>

                        <div
                            class="preview-actions"
                            id="previewButtons"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <script>
        /*
    |--------------------------------------------------------------------------
    | Duplicate Notification Data
    |--------------------------------------------------------------------------
    */

        @if(session('duplicate_notification'))

        const duplicateData = @json(
            session('duplicate_notification')
        );

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                document.getElementById('title').value =
                    duplicateData.title ?? '';

                document.getElementById('body').value =
                    duplicateData.body ?? '';

                document.getElementById('image_url').value =
                    duplicateData.image_url ?? '';

                document.getElementById('target_type').value =
                    duplicateData.target_type ?? 'all';

                document.getElementById('target_value').value =
                    duplicateData.target_value ?? '';

                document.getElementById('click_action').value =
                    duplicateData.click_action ?? '';

                document.getElementById('action_buttons').value =
                    duplicateData.action_buttons ?? '';

                document.getElementById('data_payload').value =
                    duplicateData.data_payload ?? '';

                toggleTargetValue();

            }
        );

        @endif


        /*
        |--------------------------------------------------------------------------
        | Target Value
        |--------------------------------------------------------------------------
        */

        function toggleTargetValue() {
            const type =
                document.getElementById('target_type').value;

            const group =
                document.getElementById('targetValueGroup');

            const help =
                document.getElementById('targetValueHelp');

            const input =
                document.getElementById('target_value');


            if (type === 'all') {

                group.style.display = 'none';

                input.removeAttribute('required');

            } else if (type === 'specific_user') {

                group.style.display = 'block';

                input.setAttribute(
                    'required',
                    'required'
                );

                help.textContent =
                    'Enter the user ID.';

            } else {

                group.style.display = 'block';

                input.setAttribute(
                    'required',
                    'required'
                );

                help.textContent =
                    'Enter the role name.';

            }
        }


        /*
        |--------------------------------------------------------------------------
        | Schedule
        |--------------------------------------------------------------------------
        */

        function toggleSchedule() {
            const selected =
                document.querySelector(
                    'input[name="send_type"]:checked'
                );

            const group =
                document.getElementById(
                    'scheduleDateGroup'
                );

            const input =
                document.getElementById(
                    'scheduled_at'
                );

            const button =
                document.getElementById(
                    'submitButton'
                );


            if (!selected) {
                return;
            }


            if (selected.value === 'scheduled') {

                group.style.display = 'block';

                input.setAttribute(
                    'required',
                    'required'
                );

                button.textContent =
                    'Schedule Notification';

            } else {

                group.style.display = 'none';

                input.removeAttribute(
                    'required'
                );

                button.textContent =
                    'Send Notification';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Notification Preview
        |--------------------------------------------------------------------------
        */

        function openPreview() {
            const title =
                document.getElementById('title').value.trim();

            const body =
                document.getElementById('body').value.trim();

            const image =
                document.getElementById('image_url').value.trim();

            const action =
                document.getElementById('click_action').value.trim();

            const actionButtons =
                document.getElementById('action_buttons').value.trim();


            document.getElementById(
                    'previewTitle'
                ).textContent =
                title || 'Notification Title';


            document.getElementById(
                    'previewBody'
                ).textContent =
                body || 'Notification message will appear here.';


            const imageElement =
                document.getElementById(
                    'previewImage'
                );


            if (image) {

                imageElement.src = image;

                imageElement.style.display =
                    'block';

            } else {

                imageElement.style.display =
                    'none';
            }


            const actionElement =
                document.getElementById(
                    'previewAction'
                );


            if (action) {

                actionElement.textContent =
                    '🔗 Tap action: ' + action;

                actionElement.style.display =
                    'block';

            } else {

                actionElement.style.display =
                    'none';
            }


            const buttonsElement =
                document.getElementById(
                    'previewButtons'
                );


            buttonsElement.innerHTML = '';


            if (actionButtons) {

                try {

                    const buttons =
                        JSON.parse(actionButtons);


                    if (Array.isArray(buttons)) {

                        buttons.forEach(
                            function(button) {

                                const element =
                                    document.createElement(
                                        'span'
                                    );

                                element.className =
                                    'preview-action-btn';

                                element.textContent =
                                    button.label ||
                                    button.action ||
                                    'Action';

                                buttonsElement.appendChild(
                                    element
                                );
                            }
                        );
                    }

                } catch (error) {

                    const element =
                        document.createElement(
                            'span'
                        );

                    element.className =
                        'preview-action-btn';

                    element.textContent =
                        'Invalid action JSON';

                    buttonsElement.appendChild(
                        element
                    );
                }
            }


            document.getElementById(
                'previewModal'
            ).classList.add('show');
        }


        /*
        |--------------------------------------------------------------------------
        | Close Preview
        |--------------------------------------------------------------------------
        */

        function closePreview() {
            document.getElementById(
                'previewModal'
            ).classList.remove('show');
        }


        function closePreviewOnOutside(event) {
            if (
                event.target.id ===
                'previewModal'
            ) {
                closePreview();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Initialize
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                toggleTargetValue();

                toggleSchedule();

            }
        );
    </script>

</body>

</html>