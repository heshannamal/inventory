@extends('layouts.app')

@section('content')

<style>
    /* ===== POS Daily Balance  ===== */
    .db-stat-card { height: 100%; padding: 14px 16px; background: #fff; border-radius: 6px; }
    .db-stat-label { font-size: 13px; font-weight: 600; text-transform: uppercase; color: #14191D; }
    .db-stat-value { margin-top: 4px; font-size: 26px; font-weight: 600; color: #14191D; line-height: 1.2; }
    .db-stat-note { margin-top: 2px; font-size: 13px; color: #8A9198; }
    .db-card { background: #fff; border-radius: 6px; padding: 12px 16px; min-height: calc(100vh - 260px); }

    /* Tabs (underline style) */
    .db-tabs { display: flex; gap: 24px; border-bottom: 1px solid #E4E6E8; }
    .db-tab-btn { position: relative; padding: 8px 2px 10px; border: 0; background: none; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #8A9198; cursor: pointer; }
    .db-tab-btn:hover { color: #14191D; }
    .db-tab-btn.active { color: #14191D; }
    .db-tab-btn.active::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px; background: #14191D; }
    .db-help { margin: 10px 0 14px; font-size: 14px; color: #5C656D; }

    /* Search + buttons */
    .op-search { position: relative; width: 100%; max-width: 360px; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }
    .green_button, .db-btn-green { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border: 1px solid #47D6B6; border-radius: 4px; background: #47D6B6; color: #fff !important; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; white-space: nowrap; box-shadow: 0 3px 10px #196F6F29; }
    .green_button:hover, .db-btn-green:hover { background: #3cc3a5; }
    .db-btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border: 1px solid #47D6B6; border-radius: 4px; background: #fff; color: #2fb698; font-size: 14px; font-weight: 600; text-transform: uppercase; }
    .db-link { background: none; border: 0; padding: 0 6px; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #8A9198; }
    .db-link:hover { color: #E5484D; }

    /* Filter chips (history tab) */
    .op-chip {
        --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
        display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
        background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
    }
    .op-chip:focus-within { border-color: #47D6B6; }
    .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
    .op-chip select { appearance: none; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
    .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }

    /* Tables */
    .db-table { min-width: 1000px; margin: 0; }
    .db-table > :not(:first-child) { border-top: 0 !important; }
    .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 8px 10px !important; border: 0 !important; vertical-align: middle !important; }
    .db-table tbody tr { border-bottom: 1px solid #ECEDEE; }
    .user-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #E1E3E5; }
    .db-user { font-weight: 600; }
    .db-inv + .db-inv::before { content: ", "; }

    /* Pills */
    .db-pill { display: inline-block; padding: 2px 12px; border: 1px solid; border-radius: 20px; font-size: 12px; white-space: nowrap; }
    .db-pill-gray { color: #7A8187; background: #EFF0F1; border-color: #E1E3E5; }
    .db-pill-green { color: #3BAA6B; background: #E8F8EE; border-color: #CDEFD9; }
    .db-pill-blue { color: #2B7BB9; background: #E8F3FC; border-color: #CFE5F7; font-size: 11px; padding: 1px 8px; }
    .status-pill { display: inline-flex; align-items: center; gap: 5px; padding: 2px 12px; border: 1px solid; border-radius: 20px; font-size: 13px; font-weight: 400; }
    .status-pill-open { color: #3BAA6B; background: #E8F8EE; border-color: #CDEFD9; }
    .status-pill-closed { color: #E5484D; background: #FDECEC; border-color: #F8D1D2; }
    .status-pill-pending { color: #E0A800; background: #FFF6D6; border-color: #FBE6A2; }

    /* Permission switches */
    .perm-switch { width: 2.4em !important; height: 1.25em !important; cursor: pointer; background-color: #D6D8DA; border-color: #C3C7CB; box-shadow: none !important; }
    .perm-switch:checked { background-color: #47D6B6; border-color: #47D6B6; }

    /* History pagination */
    #history_pagination .pagination { gap: 4px; }
    #history_pagination .page-link { min-width: 30px; height: 30px; padding: 0 8px; display: flex; align-items: center; justify-content: center; border: 1px solid transparent; border-radius: 2px !important; color: #8A9198; font-size: 13px; box-shadow: none; }
    #history_pagination .page-item.active .page-link { background: #F4F5F6; border-color: #D6D8DA; color: #14191D; }

    /* Desktop: mobile-only title hidden */
    .db-mobile-head { display: none; }

    /* =====================================================================
       MOBILE ONLY (up to 767px) 
       ===================================================================== */
    @media (max-width: 767.98px) {
        .db-mobile-head { display: block; margin: 0 12px; padding: 16px 0 10px; font-size: 18px; font-weight: 600; color: #14191D; }

        /* 4 small cards, 2 per row */
        .db-stats { margin: 0 12px 12px !important; --bs-gutter-x: 8px; --bs-gutter-y: 8px; }
        .db-stats > [class*="col-"] { flex: 0 0 50%; max-width: 50%; padding-left: 4px !important; padding-right: 4px !important; }
        .db-stats > [class*="col-"]:nth-child(odd) { padding-left: 0 !important; }
        .db-stats > [class*="col-"]:nth-child(even) { padding-right: 0 !important; }
        .db-stat-card { padding: 8px 10px; border-radius: 6px; }
        .db-stat-label { font-size: 12px; font-weight: 400; text-transform: none; }
        .db-stat-label span { font-size: 10px; }
        .db-stat-value { margin-top: 2px; font-size: 16px; }
        .db-stat-note { font-size: 10px; margin-top: 2px !important; }
        .db-stat-card .mt-2 { margin-top: 4px !important; }
        .db-stat-card .status-pill { padding: 1px 8px; font-size: 10px; gap: 4px; }

        /* tabs card */
        body .db-card { min-height: 0; margin: 0 12px; padding: 10px; border-radius: 8px; }
        .db-tabs { gap: 0; }
        .db-tab-btn { flex: 1 1 0; padding: 6px 2px 8px; font-size: 12px; text-transform: none; }
        .db-help { margin: 8px 0 10px; font-size: 11px; line-height: 1.45; }

        /* permissions: search + full-width button */
        .db-perm-tools { flex-direction: column; align-items: stretch !important; gap: 10px !important; }
        .db-perm-tools .op-search { max-width: none; }
        .db-perm-tools .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
        .db-perm-tools .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }
        body .db-card .db-perm-tools .db-btn-green { justify-content: center; height: 36px; font-size: 13px !important; text-transform: none; }

        /* permissions: one card per user, tap to open */
        #permissionsTab .overflow-auto, #historyTab .overflow-auto { overflow: visible !important; }
        .db-table { display: block; min-width: 0; }
        .db-table thead { display: none; }
        .db-table tbody { display: block; }
        #daily_balance_perm_table tbody tr.perm-user-row {
            display: grid; grid-template-columns: 32px minmax(0, 1fr) auto; column-gap: 8px; row-gap: 0; align-items: center;
            margin-bottom: 8px; padding: 10px 12px; border: 1px solid #E1E3E5 !important; border-radius: 8px; cursor: pointer;
        }
        #daily_balance_perm_table tbody tr.perm-user-row::after {
            content: ""; grid-column: 3; grid-row: 1 / span 2; width: 8px; height: 8px; margin-right: 4px;
            border-right: 1.5px solid #14191D; border-bottom: 1.5px solid #14191D; transform: rotate(-45deg); transition: transform .2s;
        }
        #daily_balance_perm_table tbody tr.perm-user-row.db-open::after { transform: rotate(45deg); }
        body #daily_balance_perm_table tbody tr.perm-user-row > td { display: block; padding: 0 !important; font-size: 12px !important; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(1),
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(1) > div { display: contents !important; }
        #daily_balance_perm_table .user-avatar { grid-column: 1; grid-row: 1 / span 2; }
        #daily_balance_perm_table .db-user { grid-column: 2; grid-row: 1; font-size: 13px; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(2) { grid-column: 2; grid-row: 2; word-break: break-all; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(n+3) {
            grid-column: 1 / -1; display: none; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 6px;
            margin-top: 8px; text-align: right !important; max-width: none !important;
        }
        #daily_balance_perm_table tbody tr.perm-user-row.db-open > td:nth-child(n+3) { display: flex; }
        #daily_balance_perm_table tbody tr.perm-user-row.db-open > td:nth-child(3) { padding-top: 8px !important; border-top: 1px solid #ECEDEE !important; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(n+3)::before { margin-right: auto; color: #8A9198; text-align: left; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(3)::before { content: "Role"; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(4) { display: none; }
        #daily_balance_perm_table tbody tr.perm-user-row.db-open > td:nth-child(4) { display: block; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(4)::before { content: "Inventory"; float: left; margin-right: 12px; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(5)::before { content: "Can Open Daily Balance"; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(6)::before { content: "Can Close Daily Balance"; }
        #daily_balance_perm_table tbody tr.perm-user-row > td:nth-child(3) > div { width: auto; }
        #daily_balance_perm_table .db-pill { padding: 1px 8px; font-size: 10px; }
        #daily_balance_perm_table .form-check { margin: 0 !important; padding-left: 2.6em; }
        #daily_balance_perm_table tbody tr:not(.perm-user-row) { display: block; }
        #daily_balance_perm_table tbody tr:not(.perm-user-row) > td { display: block; }

        /* history filters: 2 boxes, Status full width, then Clear + Filter */
        .db-hfilters { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important; margin: 10px 0 !important; }
        body .db-hfilters .op-chip {
            position: relative; display: flex; height: 30px; min-height: 0 !important; padding: 0 !important; border: 1px solid #D6D8DA; border-radius: 4px; background: #fff;
            font-size: 0 !important; overflow: hidden;
        }
        .db-hfilters .op-chip:nth-child(3) { grid-column: 1 / -1; }
        body .db-hfilters .op-chip input { flex: 1 1 auto !important; width: 100% !important; max-width: none !important; }
        .db-hfilters .op-chip input, .db-hfilters .op-chip select { flex: 1 1 auto; width: 100%; min-width: 0; height: 100%; padding: 0 8px; font-size: 12px; color: #14191D; }
        body .db-hfilters .op-chip select { field-sizing: fixed; width: 100% !important; flex: 1 1 auto !important; min-width: 0 !important; max-width: none !important; padding: 0 24px 0 8px !important; background-position: right 8px center !important; background-size: 9px !important; }
        .db-hfilters .op-chip::before {
            position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1; display: flex; align-items: center;
            padding: 0 8px; background: #fff; font-size: 12px; color: #8A9198; pointer-events: none;
        }
        .db-hfilters .op-chip:nth-child(1)::before { content: "From Date"; }
        .db-hfilters .op-chip:nth-child(2)::before { content: "To Date"; }
        .db-hfilters .op-chip:nth-child(3)::before { content: "Status"; }
        .db-hfilters .op-chip.op-has-value::before { display: none; }
        .db-hbtns { grid-column: 1 / -1; display: grid !important; grid-template-columns: 1fr 1fr; gap: 8px !important; margin: 0 !important; }
        .db-hbtns #reset_history_btn { order: -1; }
        .db-hbtns #reset_history_btn, .db-hbtns #filter_history_btn {
            display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 10px; border-radius: 4px; font-size: 12px; text-transform: none;
        }
        .db-hbtns #reset_history_btn { border: 1px solid #D6D8DA; background: #fff; color: #14191D; }
        .db-hbtns #filter_history_btn { border: 1px solid #14191D; background: #14191D; color: #fff; }

        /* history: one card per day */
        #history_table_body > tr { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 10px; padding: 10px 12px; border: 1px solid #E1E3E5 !important; border-radius: 8px; }
        body #history_table_body > tr > td { display: block; padding: 0 !important; font-size: 12px !important; text-align: right !important; }
        body #history_table_body > tr > td[colspan] { flex: 1 1 100%; padding: 8px !important; text-align: center !important; }
        #history_table_body > tr > td:nth-child(1) { flex: 1 1 auto; text-align: left !important; font-size: 14px; }
        #history_table_body > tr > td:nth-child(2) .status-pill { padding: 1px 8px; font-size: 10px; }
        #history_table_body > tr > td:nth-child(n+3) { flex: 0 0 100%; }
        #history_table_body > tr > td:nth-child(n+3)::before { float: left; margin-right: 12px; color: #8A9198; font-weight: 400; }
        #history_table_body > tr > td:nth-child(3)::before { content: "Opening"; }
        #history_table_body > tr > td:nth-child(4)::before { content: "Cash Sales"; }
        #history_table_body > tr > td:nth-child(5)::before { content: "Expected"; }
        #history_table_body > tr > td:nth-child(6)::before { content: "Closing"; }
        #history_table_body > tr > td:nth-child(7)::before { content: "Variance"; }
        #history_table_body > tr > td:nth-child(8)::before { content: "Opened By / Auth"; }
        #history_table_body > tr > td:nth-child(9)::before { content: "Closed By / Auth"; }
        #history_table_body > tr > td:nth-child(10)::before { content: "Notes"; }
        #history_table_body > tr > td small { font-size: 10px; }
        #history_pagination { justify-content: center !important; }
    }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">POS Daily Balance</span>
    </div>
@endsection

@section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
@endsection

{{-- Mobile only: page title (the top bar hides it on phones) --}}
<div class="db-mobile-head">POS Daily Balance</div>

{{-- ===== Today's Snapshot ===== --}}
<div class="row g-3 mb-3 db-stats" style="margin: unset;">
    <div class="col-md-3 col-sm-6 ps-0">
        <div class="db-stat-card">
            <div class="db-stat-label">Today <span class="fw-normal text-secondary">({{ $todayStatus['date'] }})</span></div>
            <div class="mt-2">
                @if ($todayStatus['state'] === 'open')
                    <span class="status-pill status-pill-open"><i class="fa-solid fa-door-open"></i> Shop Open</span>
                @elseif ($todayStatus['state'] === 'closed')
                    <span class="status-pill status-pill-closed"><i class="fa-solid fa-lock"></i> Day Closed</span>
                @else
                    <span class="status-pill status-pill-pending"><i class="fa-regular fa-clock"></i> Not Open Yet</span>
                @endif
            </div>
            <div class="db-stat-note mt-2">
                @if ($todayStatus['opened_at'])
                    Opened: {{ $todayStatus['opened_at'] }}
                @else
                    Waiting to open shop
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="db-stat-card">
            <div class="db-stat-label">Opening Balance</div>
            <div class="db-stat-value">${{ number_format($todayStatus['opening_balance'], 2) }}</div>
            <div class="db-stat-note">
                {{ $todayStatus['opened_authorized_by_name'] ? 'Auth by: ' . $todayStatus['opened_authorized_by_name'] : 'Not opened yet' }}
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="db-stat-card">
            <div class="db-stat-label">Today Cash Sales</div>
            <div class="db-stat-value">${{ number_format($todayStatus['cash_sales'], 2) }}</div>
            <div class="db-stat-note">
                {{ $todayStatus['cash_orders_count'] }} Cash orders | Card: ${{ number_format($todayStatus['card_sales'], 2) }}
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 pe-0">
        <div class="db-stat-card">
            <div class="db-stat-label">Expected Drawer Balance</div>
            <div class="db-stat-value">${{ number_format($todayStatus['expected_balance'], 2) }}</div>
            <div class="db-stat-note">
                @if ($todayStatus['closing_balance'] !== null)
                    Closed at: ${{ number_format($todayStatus['closing_balance'], 2) }}
                @else
                    Opening Balance + Cash Sales
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ===== Tabs ===== --}}
<div class="db-card">
    <div class="db-tabs">
        <button type="button" class="db-tab-btn active" data-tab="permissionsTab">Daily Balance Permissions</button>
        <button type="button" class="db-tab-btn" data-tab="historyTab">Daily Balance History</button>
    </div>

    <!-- TAB 1: PERMISSIONS -->
    <div id="permissionsTab">
        <div class="db-help">Users granted access can open/close directly or approve POS staff with their account &amp; password.</div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 db-perm-tools">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="perm_user_search" placeholder="Search by name, email or role" autocomplete="off">
            </div>
            @can('manage role permissions')
                <a href="{{ route('role_permissions.index') }}" class="db-btn-green">
                    <i class="fa-solid fa-shield-halved"></i> Manage Role Based Permissions
                </a>
            @endcan
        </div>

        <div class="overflow-auto">
            <table class="table db-table" id="daily_balance_perm_table">
                <thead>
                    <tr>
                        <th class="table_header_text">User</th>
                        <th class="table_header_text">Email</th>
                        <th class="table_header_text">Role</th>
                        <th class="table_header_text">Inventory</th>
                        <th class="table_header_text text-center">Can Open Daily Balance</th>
                        <th class="table_header_text text-center">Can Close Daily Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr class="perm-user-row" data-search="{{ strtolower($u['name'] . ' ' . $u['email'] . ' ' . $u['role']) }}">
                            <td class="table_body_text_2">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $u['profile_pic_url'] }}" alt="Avatar" class="user-avatar">
                                    <span class="db-user">{{ $u['name'] }}</span>
                                </div>
                            </td>
                            <td class="table_body_text_2">{{ $u['email'] }}</td>
                            <td class="table_body_text_2">
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($u['roles'] ?? [] as $roleName)
                                        <span class="db-pill db-pill-gray">{{ $roleName }}</span>
                                    @empty
                                        <span class="db-pill db-pill-gray">{{ $u['role'] }}</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="table_body_text_2" style="max-width: 260px;">
                                @forelse ($u['inventory_types'] ?? [] as $invName)
                                    <span class="db-inv">{{ $invName }}</span>
                                @empty
                                    {{ $u['inventory_type'] }}
                                @endforelse
                            </td>
                            <td class="table_body_text_2 text-center">
                                @if ($u['is_super_admin'])
                                    <span class="db-pill db-pill-green">Always Allowed</span>
                                @else
                                    <div class="form-check form-switch d-inline-flex align-items-center justify-content-center gap-2 m-0">
                                        <input class="form-check-input perm-switch db-perm-toggle"
                                            type="checkbox"
                                            data-user-id="{{ $u['id'] }}"
                                            data-permission="open daily balance"
                                            {{ $u['direct_open'] ? 'checked' : '' }}>
                                    </div>
                                    @if ($u['via_role_open'])
                                        <div><span class="db-pill db-pill-blue mt-1">Via Role</span></div>
                                    @endif
                                @endif
                            </td>
                            <td class="table_body_text_2 text-center">
                                @if ($u['is_super_admin'])
                                    <span class="db-pill db-pill-green">Always Allowed</span>
                                @else
                                    <div class="form-check form-switch d-inline-flex align-items-center justify-content-center gap-2 m-0">
                                        <input class="form-check-input perm-switch db-perm-toggle"
                                            type="checkbox"
                                            data-user-id="{{ $u['id'] }}"
                                            data-permission="close daily balance"
                                            {{ $u['direct_close'] ? 'checked' : '' }}>
                                    </div>
                                    @if ($u['via_role_close'])
                                        <div><span class="db-pill db-pill-blue mt-1">Via Role</span></div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center table_body_text_2 py-4">No active staff users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: HISTORY -->
    <div id="historyTab" style="display: none;">
        <div class="d-flex flex-wrap align-items-center gap-2 my-3 db-hfilters">
            <label class="op-chip" for="history_start_date">From Date | <input type="date" id="history_start_date"></label>
            <label class="op-chip" for="history_end_date">To Date | <input type="date" id="history_end_date"></label>
            <label class="op-chip" for="history_status">
                Status |
                <select id="history_status">
                    <option value="all">All</option>
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
            </label>
            <div class="ms-auto d-flex align-items-center gap-2 db-hbtns">
                <button type="button" id="filter_history_btn" class="db-btn-outline"><i class="fas fa-filter"></i> Filter</button>
                <button type="button" id="reset_history_btn" class="db-link"><i class="fa-solid fa-xmark me-1"></i>Clear Filters</button>
            </div>
        </div>

        <div class="overflow-auto">
            <table class="table db-table">
                <thead>
                    <tr>
                        <th class="table_header_text">Date</th>
                        <th class="table_header_text">Status</th>
                        <th class="table_header_text text-end">Opening</th>
                        <th class="table_header_text text-end">Cash Sales</th>
                        <th class="table_header_text text-end">Expected</th>
                        <th class="table_header_text text-end">Closing</th>
                        <th class="table_header_text text-end">Variance</th>
                        <th class="table_header_text">Opened By / Auth</th>
                        <th class="table_header_text">Closed By / Auth</th>
                        <th class="table_header_text">Notes</th>
                    </tr>
                </thead>
                <tbody id="history_table_body">
                    <tr>
                        <td colspan="10" class="text-center table_body_text_2 py-4">Loading history...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div id="history_pagination" class="d-flex justify-content-end mt-3"></div>
    </div>
</div>

<script>
    $(document).ready(function () {
        let historyLoaded = false;

        // Tab Switching
        $('.db-tab-btn').on('click', function () {
            $('.db-tab-btn').removeClass('active');
            $(this).addClass('active');

            const target = $(this).data('tab');
            $('#permissionsTab, #historyTab').hide();
            $('#' + target).show();

            if (target === 'historyTab' && !historyLoaded) {
                loadHistory(1);
                historyLoaded = true;
            }
        });

        // Live search users
        $('#perm_user_search').on('keyup input', function () {
            const q = $(this).val().toLowerCase().trim();
            $('.perm-user-row').each(function () {
                const hay = $(this).data('search') || '';
                $(this).toggle(hay.includes(q));
            });
        });

        // Toggle User Permission
        $(document).on('change', '.db-perm-toggle', function () {
            const checkbox = $(this);
            const userId = checkbox.data('user-id');
            const permission = checkbox.data('permission');
            const granted = checkbox.is(':checked') ? 1 : 0;

            checkbox.prop('disabled', true);

            $.ajax({
                url: `{{ url('admin/daily-balance/permissions') }}/${userId}`,
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    permission: permission,
                    granted: granted
                },
                success: function (res) {
                    checkbox.prop('disabled', false);
                    toastr[res.status || 'success'](res.message, (res.title || 'Success') + '!');
                },
                error: function (xhr) {
                    checkbox.prop('disabled', false);
                    checkbox.prop('checked', !granted);
                    const msg = xhr.responseJSON?.message || 'Failed to update permission.';
                    toastr.error(msg, 'Error!');
                }
            });
        });

        // Load History
        function loadHistory(page = 1) {
            $('#history_table_body').html('<tr><td colspan="10" class="text-center table_body_text_2 py-4">Loading...</td></tr>');

            $.ajax({
                url: "{{ route('admin.daily_balance.history') }}",
                type: 'GET',
                data: {
                    page: page,
                    start_date: $('#history_start_date').val(),
                    end_date: $('#history_end_date').val(),
                    status: $('#history_status').val()
                },
                success: function (res) {
                    const tbody = $('#history_table_body');
                    tbody.empty();

                    if (!res.data || res.data.length === 0) {
                        tbody.append('<tr><td colspan="10" class="text-center table_body_text_2 py-4">No daily balance records found.</td></tr>');
                        $('#history_pagination').empty();
                        return;
                    }

                    res.data.forEach(function (row) {
                        const statusClass = row.status === 'Open'
                            ? 'status-pill-open'
                            : (row.status === 'Closed' ? 'status-pill-closed' : 'status-pill-pending');

                        let varianceHtml = '-';
                        if (row.variance !== null) {
                            const vColor = Math.abs(row.variance) < 0.005 ? '#0F7A4D' : (row.variance > 0 ? '#0D6EFD' : '#DC3545');
                            const prefix = row.variance > 0 ? '+' : '';
                            varianceHtml = `<span style="color:${vColor}; font-weight:600;">${prefix}$${Number(row.variance).toFixed(2)}</span>`;
                        }

                        const openedInfo = row.opened_by === row.opened_authorized_by
                            ? `${row.opened_by}<br><small class="text-muted">${row.opened_at}</small>`
                            : `${row.opened_by}<br><small class="text-muted">Auth: ${row.opened_authorized_by}</small><br><small class="text-muted">${row.opened_at}</small>`;

                        const closedInfo = row.status === 'Closed'
                            ? (row.closed_by === row.closed_authorized_by
                                ? `${row.closed_by}<br><small class="text-muted">${row.closed_at}</small>`
                                : `${row.closed_by}<br><small class="text-muted">Auth: ${row.closed_authorized_by}</small><br><small class="text-muted">${row.closed_at}</small>`)
                            : '-';

                        tbody.append(`
                            <tr style="border-bottom: 1px solid #DEDEDE;">
                                <td class="table_body_text_2" style="font-weight:600;">${row.date}</td>
                                <td class="table_body_text_2"><span class="status-pill ${statusClass}">${row.status}</span></td>
                                <td class="table_body_text_2 text-end">$${Number(row.opening_balance).toFixed(2)}</td>
                                <td class="table_body_text_2 text-end">$${Number(row.cash_sales).toFixed(2)}</td>
                                <td class="table_body_text_2 text-end" style="font-weight:600;">$${Number(row.expected_balance).toFixed(2)}</td>
                                <td class="table_body_text_2 text-end">${row.closing_balance !== null ? '$' + Number(row.closing_balance).toFixed(2) : '-'}</td>
                                <td class="table_body_text_2 text-end">${varianceHtml}</td>
                                <td class="table_body_text_2">${openedInfo}</td>
                                <td class="table_body_text_2">${closedInfo}</td>
                                <td class="table_body_text_2">${row.closing_notes ? $('<div>').text(row.closing_notes).html() : '-'}</td>
                            </tr>
                        `);
                    });

                    renderHistoryPagination(res);
                },
                error: function () {
                    $('#history_table_body').html('<tr><td colspan="10" class="text-center text-danger py-4">Failed to load history.</td></tr>');
                }
            });
        }

        function renderHistoryPagination(res) {
            const container = $('#history_pagination');
            container.empty();
            if (res.last_page <= 1) return;

            let html = '<ul class="pagination pagination-sm mb-0">';
            for (let i = 1; i <= res.last_page; i++) {
                html += `<li class="page-item ${i === res.current_page ? 'active' : ''}">
                    <a class="page-link history-page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
            }
            html += '</ul>';
            container.html(html);
        }

        $(document).on('click', '.history-page-link', function (e) {
            e.preventDefault();
            loadHistory($(this).data('page'));
        });

        $('#filter_history_btn').on('click', function () {
            loadHistory(1);
        });

        $('#reset_history_btn').on('click', function () {
            $('#history_start_date').val('');
            $('#history_end_date').val('');
            $('#history_status').val('all');
            loadHistory(1);
        });

        // Mobile only (UI): open / close a user card (taps on the switches do not close it)
        $(document).on('click', '#daily_balance_perm_table .perm-user-row', function (e) {
            if ($(e.target).closest('td:nth-child(n+3)').length) return;
            $(this).toggleClass('db-open');
        });

        // Mobile only (UI): the field name shows inside an empty history filter box
        function markFilledHistoryFilters() {
            $('.db-hfilters .op-chip').each(function () {
                var v = $(this).find('input, select').val();
                $(this).toggleClass('op-has-value', !!v && v !== 'all');
            });
        }
        $('#history_start_date, #history_end_date, #history_status').on('change input', markFilledHistoryFilters);
        $('#reset_history_btn').on('click', function () { setTimeout(markFilledHistoryFilters, 0); });
        markFilledHistoryFilters();
    });
</script>

@endsection
