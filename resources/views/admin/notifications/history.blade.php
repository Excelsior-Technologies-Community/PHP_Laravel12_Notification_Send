<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Notification History</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            padding: 25px;
            color: #1f2937;
        }

        .container {
            max-width: 1250px;
            margin: auto;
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
            margin-top: 5px;
            opacity: .85;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .filters {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns:
                2fr 1fr 1fr 1fr 1fr;
            gap: 10px;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #1a73e8;
        }

        .filter-buttons {
            margin-top: 12px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 9px 15px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
        }

        .btn-success {
            background: #16a34a;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-purple {
            background: #7c3aed;
            color: white;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .bulk-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            font-weight: 700;
        }

        tr:hover td {
            background: #fafafa;
        }

        .checkbox {
            width: 16px;
            height: 16px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .sent {
            background: #dcfce7;
            color: #166534;
        }

        .failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .scheduled {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .cancelled {
            background: #e5e7eb;
            color: #374151;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 7px 11px;
            margin-right: 4px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination .active {
            background: #1a73e8;
            color: white;
        }

        @media(max-width: 900px) {

            .filter-grid {
                grid-template-columns: 1fr 1fr;
            }

        }

        @media(max-width: 600px) {

            body {
                padding: 10px;
            }

            .content {
                padding: 15px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>

</head>


<body>

    <div class="container">

        <div class="header">

            <h1>
                Notification History
            </h1>

            <p>
                Search, filter, export and manage notifications.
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


        <div class="content">


            @if(session('success'))

            <div class="alert success">
                {{ session('success') }}
            </div>

            @endif


            @if(session('error'))

            <div class="alert error">
                {{ session('error') }}
            </div>

            @endif


            {{-- FILTERS --}}

            <div class="filters">

                <form
                    method="GET"
                    action="{{ route('admin.notifications.history') }}">

                    <div class="filter-grid">

                        <input
                            type="text"
                            name="search"
                            placeholder="Search title or body..."
                            value="{{ request('search') }}">


                        <select name="status">

                            <option value="">
                                All Status
                            </option>

                            <option
                                value="sent"
                                {{ request('status') === 'sent'
                                ? 'selected'
                                : '' }}>
                                Sent
                            </option>

                            <option
                                value="failed"
                                {{ request('status') === 'failed'
                                ? 'selected'
                                : '' }}>
                                Failed
                            </option>

                            <option
                                value="pending"
                                {{ request('status') === 'pending'
                                ? 'selected'
                                : '' }}>
                                Pending
                            </option>

                            <option
                                value="scheduled"
                                {{ request('status') === 'scheduled'
                                ? 'selected'
                                : '' }}>
                                Scheduled
                            </option>

                            <option
                                value="cancelled"
                                {{ request('status') === 'cancelled'
                                ? 'selected'
                                : '' }}>
                                Cancelled
                            </option>

                        </select>


                        <select name="target_type">

                            <option value="">
                                All Targets
                            </option>

                            <option
                                value="all"
                                {{ request('target_type') === 'all'
                                ? 'selected'
                                : '' }}>
                                All Users
                            </option>

                            <option
                                value="specific_user"
                                {{ request('target_type') === 'specific_user'
                                ? 'selected'
                                : '' }}>
                                Specific User
                            </option>

                            <option
                                value="role_based"
                                {{ request('target_type') === 'role_based'
                                ? 'selected'
                                : '' }}>
                                Role Based
                            </option>

                        </select>


                        <input
                            type="date"
                            name="from_date"
                            value="{{ request('from_date') }}">


                        <input
                            type="date"
                            name="to_date"
                            value="{{ request('to_date') }}">

                    </div>


                    <div class="filter-buttons">

                        <button
                            type="submit"
                            class="btn btn-primary">
                            🔎 Search
                        </button>


                        <a
                            href="{{ route('admin.notifications.history') }}"
                            class="btn btn-secondary">
                            Reset
                        </a>


                        <a
                            href="{{ route('admin.notifications.export', request()->query()) }}"
                            class="btn btn-success">
                            📥 Export CSV
                        </a>

                    </div>

                </form>

            </div>


            {{-- TOOLBAR --}}

            <div class="toolbar">

                <div>

                    <strong>
                        {{ $notifications->total() }}
                    </strong>

                    notification(s) found.

                </div>


                <div class="bulk-actions">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="deleteSelected()">
                        🗑️ Delete Selected
                    </button>

                </div>

            </div>


            {{-- BULK DELETE FORM --}}

            <form
                id="bulkDeleteForm"
                method="POST"
                action="{{ route('admin.notifications.bulk-delete') }}">

                @csrf

                @method('DELETE')


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    <input
                                        type="checkbox"
                                        class="checkbox"
                                        id="selectAll"
                                        onclick="toggleAll(this)">
                                </th>

                                <th>ID</th>

                                <th>Notification</th>

                                <th>Target</th>

                                <th>Status</th>

                                <th>Sent</th>

                                <th>Failed</th>

                                <th>Scheduled</th>

                                <th>Created</th>

                                <th>Actions</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($notifications as $notification)

                            <tr>

                                <td>

                                    <input
                                        type="checkbox"
                                        class="checkbox notification-checkbox"
                                        name="notification_ids[]"
                                        value="{{ $notification->id }}">

                                </td>


                                <td>
                                    #{{ $notification->id }}
                                </td>


                                <td>

                                    <strong>
                                        {{ $notification->title }}
                                    </strong>

                                    <div
                                        style="
                                            color:#6b7280;
                                            margin-top:4px;
                                            max-width:260px;
                                        ">

                                        {{ \Illuminate\Support\Str::limit(
                                            $notification->body,
                                            80
                                        ) }}

                                    </div>

                                </td>


                                <td>

                                    {{ ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $notification->target_type
                                        )
                                    ) }}

                                    @if($notification->target_value)

                                    <div
                                        style="
                                                font-size:11px;
                                                color:#6b7280;
                                            ">

                                        {{ $notification->target_value }}

                                    </div>

                                    @endif

                                </td>


                                <td>

                                    @if($notification->status === 'sent')

                                    <span class="badge sent">
                                        Sent
                                    </span>

                                    @elseif($notification->status === 'failed')

                                    <span class="badge failed">
                                        Failed
                                    </span>

                                    @elseif($notification->status === 'pending')

                                    <span class="badge pending">
                                        Pending
                                    </span>

                                    @elseif($notification->status === 'scheduled')

                                    <span class="badge scheduled">
                                        Scheduled
                                    </span>

                                    @elseif($notification->status === 'cancelled')

                                    <span class="badge cancelled">
                                        Cancelled
                                    </span>

                                    @else

                                    <span class="badge pending">
                                        {{ ucfirst($notification->status) }}
                                    </span>

                                    @endif

                                </td>


                                <td>
                                    {{ $notification->sent_count }}
                                </td>


                                <td>
                                    {{ $notification->failed_count }}
                                </td>


                                <td>

                                    @if($notification->scheduled_at)

                                    {{ $notification->scheduled_at->format(
                                            'M d, Y H:i'
                                        ) }}

                                    @else

                                    -

                                    @endif

                                </td>


                                <td>

                                    {{ $notification->created_at->format(
                                        'M d, Y H:i'
                                    ) }}

                                </td>


                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route(
                                                'admin.notifications.show',
                                                $notification
                                            ) }}"
                                            class="btn btn-primary">
                                            View
                                        </a>


                                        {{-- DUPLICATE --}}

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'admin.notifications.duplicate',
                                                $notification
                                            ) }}">

                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-purple">
                                                📋 Duplicate
                                            </button>

                                        </form>


                                        {{-- CANCEL --}}

                                        @if(
                                        $notification->status === 'scheduled'
                                        )

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                    'admin.notifications.cancel',
                                                    $notification
                                                ) }}">

                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-warning"
                                                onclick="
                                                        return confirm(
                                                            'Cancel this scheduled notification?'
                                                        )
                                                    ">
                                                🛑 Cancel
                                            </button>

                                        </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td
                                    colspan="10"
                                    style="
                                        text-align:center;
                                        padding:40px;
                                        color:#6b7280;
                                    ">

                                    No notifications found.

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </form>


            {{-- PAGINATION --}}

            <div class="pagination">

                {{ $notifications->links() }}

            </div>


        </div>

    </div>


    <script>
        /*
    |--------------------------------------------------------------------------
    | Select All
    |--------------------------------------------------------------------------
    */

        function toggleAll(source) {
            const checkboxes =
                document.querySelectorAll(
                    '.notification-checkbox'
                );


            checkboxes.forEach(
                function(checkbox) {

                    checkbox.checked =
                        source.checked;

                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Bulk Delete
        |--------------------------------------------------------------------------
        */

        function deleteSelected() {
            const selected =
                document.querySelectorAll(
                    '.notification-checkbox:checked'
                );


            if (selected.length === 0) {

                alert(
                    'Please select at least one notification.'
                );

                return;
            }


            const confirmed =
                confirm(
                    'Are you sure you want to delete ' +
                    selected.length +
                    ' selected notification(s)?'
                );


            if (!confirmed) {
                return;
            }


            document
                .getElementById('bulkDeleteForm')
                .submit();
        }
    </script>

</body>

</html>