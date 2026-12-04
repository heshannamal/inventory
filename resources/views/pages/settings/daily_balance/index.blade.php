@extends('layouts.app')

@section('content')

<style>
    .main_filter_card {
        padding: 15px;
        border-radius: initial;
        border: unset;
    }
    .font_13_gray {
        color: #5C656D;
        font-size: 13px;
    }
    .table_header_text {
        border: unset;
        background-color: rgba(50, 50, 50, 1) !important;
        color: white !important;
        font-size: 11px;
        font-weight: 400;
    }
    .table_body_text_2 {
        color: #14191D !important;
        font-size: 12px;
        font-weight: 400;
        border: unset !important;
        vertical-align: middle !important;
    }
    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .db-stat-card {
        background: #fff;
        border: 1px solid #EAECEF;
        border-radius: 8px;
        padding: 14px 16px;
        height: 100%;
    }
    .db-stat-label {
        font-size: 11px;
        color: #6C757D;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .db-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #14191D;
        margin-top: 4px;
    }
    .db-tab-btn {
        border: none;
        background: #EFF1F4;
        color: #5C656D;
        padding: 7px 16px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 4px;
        transition: all 0.2s;
    }
    .db-tab-btn.active {
        background: #212529;
        color: #fff;
    }
    .perm-switch {
        width: 2.4em !important;
        height: 1.25em !important;
        cursor: pointer;
    }
    .status-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-pill-open {
        background: #D1F7E5;
        color: #0F7A4D;
    }
    .status-pill-closed {
        background: #FDE2E2;
        color: #B91C1C;
    }
    .status-pill-pending {
        background: #FEF3C7;
        color: #92400E;
    }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">POS Daily Balance Management</span>
    </div>
@endsection

@section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
@endsection

<!-- Today's Snapshot -->
<div class="col-lg-12 mb-3">
    <div class="row g-2" style="margin: unset;">
        <div class="col-md-3 col-sm-6">
            <div class="db-stat-card">
                <div class="db-stat-label">Today ({{ $todayStatus['date'] }})</div>
                <div class="db-stat-value">
                    @if ($todayStatus['state'] === 'open')
                        <span class="status-pill status-pill-open"><i class="fa-solid fa-door-open me-1"></i> Shop Open</span>
                    @elseif ($todayStatus['state'] === 'closed')
                        <span class="status-pill status-pill-closed"><i class="fa-solid fa-lock me-1"></i> Day Closed</span>
                    @else
                        <span class="status-pill status-pill-pending"><i class="fa-solid fa-clock me-1"></i> Not Opened</span>
                    @endif
                </div>
                <div class="text-muted mt-1" style="font-size: 11px;">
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
                <div class="text-muted mt-1" style="font-size: 11px;">
                    {{ $todayStatus['opened_authorized_by_name'] ? 'Auth by: ' . $todayStatus['opened_authorized_by_name'] : 'Not opened yet' }}
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="db-stat-card">
                <div class="db-stat-label">Today Cash Sales</div>
                <div class="db-stat-value">${{ number_format($todayStatus['cash_sales'], 2) }}</div>
                <div class="text-muted mt-1" style="font-size: 11px;">
                    {{ $todayStatus['cash_orders_count'] }} cash order(s) | Card: ${{ number_format($todayStatus['card_sales'], 2) }}
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="db-stat-card">
                <div class="db-stat-label">Expected Drawer Balance</div>
                <div class="db-stat-value">${{ number_format($todayStatus['expected_balance'], 2) }}</div>
                <div class="text-muted mt-1" style="font-size: 11px;">
                    @if ($todayStatus['closing_balance'] !== null)
                        Closed at: ${{ number_format($todayStatus['closing_balance'], 2) }}
                    @else
                        Opening + Cash Sales
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Card with Tabs -->
<div class="col-lg-12">
    <div class="card main_filter_card">
        <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3" style="border-bottom: 1px solid #D6D8DA; gap: 10px;">
            <div class="d-flex gap-2">
                <button type="button" class="db-tab-btn active" data-tab="permissionsTab">
                    <i class="fa-solid fa-user-shield me-1"></i> Daily Balance Permissions
                </button>
                <button type="button" class="db-tab-btn" data-tab="historyTab">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Daily Balance History
                </button>
            </div>
            <div class="font_13_gray">
                Users granted access can open/close directly or approve POS staff with their account &amp; password.
            </div>
        </div>

        <!-- TAB 1: PERMISSIONS -->
        <div id="permissionsTab">
            <div class="row mb-3 align-items-center">
                <div class="col-md-5">
                    <div class="position-relative">
                        <i class="fa fa-search" style="position:absolute; left: 12px; top: 50%; transform: translateY(-50%); color:#B3B3B3;"></i>
                        <input type="text" id="perm_user_search" class="form-control" placeholder="Search staff by name, email, or role..." style="font-size: 12px; padding-left: 36px;">
                    </div>
                </div>
                <div class="col-md-7 text-md-end mt-2 mt-md-0">
                    <span class="font_13_gray">
                        <a href="{{ route('role_permissions.index') }}" style="color:#47D6B6; font-weight: 600; text-decoration: none;">
                            <i class="fa-solid fa-shield me-1"></i> Manage Role-Level Permissions
                        </a>
                    </span>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="table align-items-center" id="daily_balance_perm_table" style="min-width: 100%;">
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
                            <tr class="perm-user-row" data-search="{{ strtolower($u['name'] . ' ' . $u['email'] . ' ' . $u['role']) }}" style="border-bottom: 1px solid #DEDEDE;">
                                <td class="table_body_text_2">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $u['profile_pic_url'] }}" alt="Avatar" class="user-avatar">
                                        <span style="font-weight: 600;">{{ $u['name'] }}</span>
                                    </div>
                                </td>
                                <td class="table_body_text_2">{{ $u['email'] }}</td>
                                <td class="table_body_text_2">
                                    <span class="badge bg-secondary" style="font-size: 10px;">{{ $u['role'] }}</span>
                                </td>
                                <td class="table_body_text_2">{{ $u['inventory_type'] }}</td>
                                <td class="table_body_text_2 text-center">
                                    @if ($u['is_super_admin'])
                                        <span class="badge bg-success" style="font-size: 10px;">Always Allowed</span>
                                    @else
                                        <div class="form-check form-switch d-inline-flex align-items-center justify-content-center gap-2 m-0">
                                            <input class="form-check-input perm-switch db-perm-toggle"
                                                type="checkbox"
                                                data-user-id="{{ $u['id'] }}"
                                                data-permission="open daily balance"
                                                {{ $u['direct_open'] ? 'checked' : '' }}>
                                        </div>
                                        @if ($u['via_role_open'])
                                            <div><span class="badge bg-info text-dark mt-1" style="font-size: 9px;">Via Role</span></div>
                                        @endif
                                    @endif
                                </td>
                                <td class="table_body_text_2 text-center">
                                    @if ($u['is_super_admin'])
                                        <span class="badge bg-success" style="font-size: 10px;">Always Allowed</span>
                                    @else
                                        <div class="form-check form-switch d-inline-flex align-items-center justify-content-center gap-2 m-0">
                                            <input class="form-check-input perm-switch db-perm-toggle"
                                                type="checkbox"
                                                data-user-id="{{ $u['id'] }}"
                                                data-permission="close daily balance"
                                                {{ $u['direct_close'] ? 'checked' : '' }}>
                                        </div>
                                        @if ($u['via_role_close'])
                                            <div><span class="badge bg-info text-dark mt-1" style="font-size: 9px;">Via Role</span></div>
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
            <div class="row g-2 mb-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size: 11px; color: #5C656D;">From Date</label>
                    <input type="date" id="history_start_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size: 11px; color: #5C656D;">To Date</label>
                    <input type="date" id="history_end_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size: 11px; color: #5C656D;">Status</label>
                    <select id="history_status" class="form-control form-control-sm">
                        <option value="all">All</option>
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="button" id="filter_history_btn" class="green_button">Filter</button>
                    <button type="button" id="reset_history_btn" class="btn btn-sm btn-light border">Reset</button>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="table align-items-center" style="min-width: 100%;">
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
    });
</script>

@endsection
