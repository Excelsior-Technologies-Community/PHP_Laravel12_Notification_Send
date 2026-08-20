<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notification History - Admin Panel</title>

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
            max-width: 1200px;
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

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        /* Stats */

        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 150px;
            border: 1px solid #eee;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: 700;
            color: #1a73e8;
        }

        .stat-card .label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            margin-top: 3px;
        }

        /* Search and Filters */

        .filter-box {
            background: #f8f9fa;
            border: 1px solid #e1e5e9;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filter-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 12px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #d5d9dd;
            border-radius: 6px;
            font-size: 13px;
            background: white;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 2px rgba(26,115,232,0.1);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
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

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
        }

        /* Active filter information */

        .filter-summary {
            margin-bottom: 15px;
            font-size: 13px;
            color: #666;
        }

        .filter-summary strong {
            color: #333;
        }

        /* Table */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            font-size: 13px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Badges */

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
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

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
        }

        /* Empty state */

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #777;
        }

        .empty-state h3 {
            color: #555;
            margin-bottom: 8px;
        }

        /* Pagination */

        .pagination-wrapper {
            margin-top: 20px;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: center;
        }

        /* Responsive */

        @media (max-width: 1000px) {
            .filter-form {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 18px;
            }

            .table-container {
                padding: 12px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .stats {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- Header --}}
    <div class="header">

        <h1>Notification History</h1>

        <div style="margin-top: 10px;">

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


    <div class="table-container">

        {{-- Statistics --}}
        <div class="stats">

            <div class="stat-card">
                <div class="number">
                    {{ $notifications->total() }}
                </div>

                <div class="label">
                    Matching Notifications
                </div>
            </div>


            <div class="stat-card">
                <div class="number">
                    {{ $notifications->where('status', 'sent')->count() }}
                </div>

                <div class="label">
                    Sent On Current Page
                </div>
            </div>


            <div class="stat-card">
                <div class="number">
                    {{ $notifications->where('status', 'pending')->count() }}
                </div>

                <div class="label">
                    Pending On Current Page
                </div>
            </div>


            <div class="stat-card">
                <div class="number">
                    {{ $notifications->where('status', 'failed')->count() }}
                </div>

                <div class="label">
                    Failed On Current Page
                </div>
            </div>

        </div>


        {{-- Advanced Search & Filters --}}
        <div class="filter-box">

            <div class="filter-title">
                🔎 Advanced Notification Search & Filtering
            </div>


            <form method="GET"
                  action="{{ url('/admin/notifications/history') }}">

                <div class="filter-form">

                    {{-- Search --}}
                    <div class="filter-group">

                        <label for="search">
                            Search
                        </label>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search title or message..."
                        >

                    </div>


                    {{-- Status --}}
                    <div class="filter-group">

                        <label for="status">
                            Status
                        </label>

                        <select name="status" id="status">

                            <option value="">
                                All Statuses
                            </option>

                            <option value="sent"
                                {{ request('status') === 'sent' ? 'selected' : '' }}>
                                Sent
                            </option>

                            <option value="pending"
                                {{ request('status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="failed"
                                {{ request('status') === 'failed' ? 'selected' : '' }}>
                                Failed
                            </option>

                        </select>

                    </div>


                    {{-- Target Type --}}
                    <div class="filter-group">

                        <label for="target_type">
                            Target Type
                        </label>

                        <select name="target_type" id="target_type">

                            <option value="">
                                All Targets
                            </option>

                            <option value="all"
                                {{ request('target_type') === 'all' ? 'selected' : '' }}>
                                All Users
                            </option>

                            <option value="specific_user"
                                {{ request('target_type') === 'specific_user' ? 'selected' : '' }}>
                                Specific User
                            </option>

                            <option value="role_based"
                                {{ request('target_type') === 'role_based' ? 'selected' : '' }}>
                                Role Based
                            </option>

                        </select>

                    </div>


                    {{-- From Date --}}
                    <div class="filter-group">

                        <label for="from_date">
                            From Date
                        </label>

                        <input
                            type="date"
                            id="from_date"
                            name="from_date"
                            value="{{ request('from_date') }}"
                        >

                    </div>


                    {{-- To Date --}}
                    <div class="filter-group">

                        <label for="to_date">
                            To Date
                        </label>

                        <input
                            type="date"
                            id="to_date"
                            name="to_date"
                            value="{{ request('to_date') }}"
                        >

                    </div>

                </div>


                {{-- Second row --}}
                <div class="filter-form"
                     style="margin-top: 12px;">

                    {{-- Creator --}}
                    <div class="filter-group">

                        <label for="created_by">
                            Created By
                        </label>

                        <select name="created_by" id="created_by">

                            <option value="">
                                All Creators
                            </option>

                            @if(isset($creators))

                                @foreach($creators as $creator)

                                    <option
                                        value="{{ $creator->id }}"
                                        {{ (string) request('created_by') === (string) $creator->id ? 'selected' : '' }}
                                    >
                                        {{ $creator->name }}
                                    </option>

                                @endforeach

                            @endif

                        </select>

                    </div>


                    {{-- Sort --}}
                    <div class="filter-group">

                        <label for="sort">
                            Sort
                        </label>

<select name="sort" id="sort">

    <option value="latest"
        {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>
        Newest First
    </option>

    <option value="oldest"
        {{ request('sort') === 'oldest' ? 'selected' : '' }}>
        Oldest First
    </option>

    <option value="most_sent"
        {{ request('sort') === 'most_sent' ? 'selected' : '' }}>
        Most Sent
    </option>

    <option value="most_failed"
        {{ request('sort') === 'most_failed' ? 'selected' : '' }}>
        Most Failed
    </option>

    <option value="scheduled"
        {{ request('sort') === 'scheduled' ? 'selected' : '' }}>
        Scheduled Date
    </option>

</select>

                    </div>

                </div>


                {{-- Buttons --}}
                <div class="filter-actions">

                    <button type="submit"
                            class="btn btn-primary">
                        🔎 Search & Filter
                    </button>


                    <a href="{{ url('/admin/notifications/history') }}"
                       class="btn btn-secondary">
                        ♻️ Reset Filters
                    </a>

                </div>

            </form>

        </div>


        {{-- Filter Summary --}}
        @if(
            request()->filled('search') ||
            request()->filled('status') ||
            request()->filled('target_type') ||
            request()->filled('created_by') ||
            request()->filled('from_date') ||
            request()->filled('to_date')
        )

            <div class="filter-summary">

                Showing
                <strong>{{ $notifications->total() }}</strong>
                notification(s) matching your filters.

                @if(request('search'))
                    Search:
                    <strong>"{{ request('search') }}"</strong>
                @endif

            </div>

        @endif


        {{-- Notification Table --}}
        @if($notifications->count() > 0)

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

                        <th>Scheduled</th>

                        <th>Created</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($notifications as $notif)

                        <tr>

                            {{-- ID --}}
                            <td>
                                #{{ $notif->id }}
                            </td>


                            {{-- Title --}}
                            <td>

                                <strong>
                                    {{ Str::limit($notif->title, 40) }}
                                </strong>

                                @if($notif->body)

                                    <div style="
                                        color:#888;
                                        font-size:11px;
                                        margin-top:4px;
                                    ">
                                        {{ Str::limit($notif->body, 50) }}
                                    </div>

                                @endif

                            </td>


                            {{-- Target --}}
                            <td>

                                @if($notif->target_type === 'all')

                                    <span class="badge badge-info">
                                        All Users
                                    </span>

                                @elseif($notif->target_type === 'specific_user')

                                    <span class="badge badge-secondary">
                                        User #{{ $notif->target_value }}
                                    </span>

                                @elseif($notif->target_type === 'role_based')

                                    <span class="badge badge-secondary">
                                        Role: {{ $notif->target_value }}
                                    </span>

                                @else

                                    {{ ucfirst(str_replace('_', ' ', $notif->target_type)) }}

                                @endif

                            </td>


                            {{-- Sent --}}
                            <td>

                                <span class="badge badge-success">
                                    {{ $notif->sent_count }}
                                </span>

                            </td>


                            {{-- Failed --}}
                            <td>

                                <span class="badge badge-danger">
                                    {{ $notif->failed_count }}
                                </span>

                            </td>


                            {{-- Status --}}
                            <td>

                                @if($notif->status === 'sent')

                                    <span class="badge badge-success">
                                        Sent
                                    </span>

                                @elseif($notif->status === 'pending')

                                    <span class="badge badge-warning">
                                        Pending
                                    </span>

                                @elseif($notif->status === 'failed')

                                    <span class="badge badge-danger">
                                        Failed
                                    </span>

                                @elseif($notif->status === 'processing')

                                    <span class="badge badge-info">
                                        Processing
                                    </span>

                                @else

                                    <span class="badge badge-secondary">
                                        {{ ucfirst($notif->status) }}
                                    </span>

                                @endif

                            </td>


                            {{-- Created By --}}
                            <td>

                                {{ $notif->creator?->name ?? 'System' }}

                            </td>


                            {{-- Scheduled At --}}
                            <td>

                                @if($notif->scheduled_at)

                                    <span class="badge badge-info">

                                        {{ $notif->scheduled_at->format('M d, Y H:i') }}

                                    </span>

                                @else

                                    <span style="color:#999;">
                                        Immediate
                                    </span>

                                @endif

                            </td>


                            {{-- Created At --}}
                            <td>

                                {{ $notif->created_at->format('M d, Y H:i') }}

                            </td>


                            {{-- Actions --}}
                            <td style="white-space: nowrap;">

                                <a
                                    href="{{ url('/admin/notifications/' . $notif->id) }}"
                                    class="btn btn-primary btn-sm"
                                >
                                    View
                                </a>


                                @if($notif->failed_count > 0)

                                    <form
                                        method="POST"
                                        action="{{ url('/admin/notifications/' . $notif->id . '/resend') }}"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        @method('POST')

                                        <button
                                            type="submit"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Resend failed notifications?')"
                                        >
                                            Resend
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="pagination-wrapper">

                {{ $notifications->appends(request()->query())->links() }}

            </div>


        @else

            {{-- Empty State --}}
            <div class="empty-state">

                <h3>
                    No Notifications Found
                </h3>

                <p>
                    No notifications match your current search or filter criteria.
                </p>

                <br>

                <a
                    href="{{ url('/admin/notifications/history') }}"
                    class="btn btn-secondary"
                >
                    Reset Filters
                </a>

            </div>

        @endif

    </div>

</div>

</body>
</html>