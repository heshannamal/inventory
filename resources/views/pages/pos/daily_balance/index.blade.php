@extends('layouts.pos.app')

@section('posContent')

<style>
    .search_section_hide {
        display: none;
    }

    .daily_open_and_close {
        padding: 25px;
        background-color: white;
        margin-top: 20px;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }

    .daily_title_row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .daily_title {
        font-size: 22px;
        font-weight: 700;
        color: #212529;
        margin: 0;
    }

    .daily_date_badge {
        background: #f1f5f9;
        color: #334155;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }

    .balance_card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
        border: 1px solid #ececec;
        height: 100%;
    }

    .balance_card_title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form_group {
        margin-bottom: 16px;
    }

    .form_group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #475569;
    }

    .form_group input,
    .form_group select,
    .form_group textarea {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 10px 14px;
        outline: none;
        transition: 0.2s;
        background: #fff;
        font-size: 14px;
    }

    .form_group input:focus,
    .form_group select:focus,
    .form_group textarea:focus {
        border-color: rgba(179, 70, 70, 1);
    }

    .summary_box {
        background: #fff;
        border-radius: 10px;
        padding: 16px;
        border: 1px solid #e5e7eb;
    }

    .summary_item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 14px;
        color: #475569;
    }

    .summary_item:last-child {
        margin-bottom: 0;
    }

    .summary_total {
        font-size: 16px;
        font-weight: 700;
        color: rgba(179, 70, 70, 1);
    }

    .balance_status {
        margin-top: 12px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: none;
    }

    .balance_success {
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
        border: 1px solid rgba(25, 135, 84, 0.25);
    }

    .balance_error {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.25);
    }

    .balance_info {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border: 1px solid rgba(13, 110, 253, 0.25);
    }

    .action_btn {
        border: none;
        height: 44px;
        padding: 0 24px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 14px;
        transition: 0.2s;
        cursor: pointer;
    }

    .open_btn {
        background: #198754;
        color: white;
    }

    .close_btn {
        background: rgba(179, 70, 70, 1);
        color: white;
    }

    .action_btn:hover {
        opacity: 0.92;
    }

    .action_btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .auth_panel_ok {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .auth_panel_override {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 16px;
    }

    .auth_panel_override_title {
        font-size: 13px;
        font-weight: 700;
        color: #92400e;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .custom_alert {
        width: 100%;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .success_alert {
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
        border: 1px solid rgba(25, 135, 84, 0.2);
    }

    .error_alert {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .history_table th {
        background: #212529;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        border: none;
    }

    .history_table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .status_chip {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .status_chip_open {
        background: #dcfce7;
        color: #15803d;
    }

    .status_chip_closed {
        background: #fee2e2;
        color: #b91c1c;
    }

    @media(max-width:768px) {
        .daily_open_and_close {
            padding: 15px;
        }
    }
</style>

<div class="row" style="margin: unset;">
    <div class="col-lg-12 padding_unset">

        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <div class="daily_open_and_close">

            @if(session('success'))
                <div class="custom_alert success_alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="custom_alert error_alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="daily_title_row">
                <h4 class="daily_title">Daily Open &amp; Close Balance</h4>
                <span class="daily_date_badge">
                    <i class="fa-regular fa-calendar me-1"></i>
                    Business Date: {{ $status['date'] }} ({{ $status['timezone'] }})
                </span>
            </div>

            <div class="row g-3">

                <!-- OPENING / STATUS SECTION -->
                <div class="col-lg-6">
                    <div class="balance_card">
                        <div class="balance_card_title">
                            <i class="fa-solid fa-door-open text-success"></i>
                            <span>Open Shop / Today's Status</span>
                        </div>

                        {{-- DAY NOT OPENED YET --}}
                        @if(!$dailyBalance || (!$dailyBalance->is_open && !$dailyBalance->is_closed))

                            <form action="{{ route('dailyBalance.open') }}" method="POST">
                                @csrf

                                <div class="form_group">
                                    <label for="page_opening_balance">Opening Cash Amount ($)</label>
                                    <input type="number"
                                           id="page_opening_balance"
                                           name="opening_balance"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('opening_balance') }}"
                                           placeholder="Enter opening cash in drawer"
                                           required>
                                </div>

                                @if($canOpen)
                                    <div class="auth_panel_ok">
                                        <i class="fa-solid fa-shield-check"></i>
                                        <span>Direct access granted &mdash; opening as <strong>{{ auth()->user()->name }}</strong>.</span>
                                    </div>
                                @elseif(count($openAuthorizers) > 0)
                                    <div class="auth_panel_override">
                                        <div class="auth_panel_override_title">
                                            <i class="fa-solid fa-user-lock"></i>
                                            <span>Supervisor Authorization Required</span>
                                        </div>
                                        <p style="font-size:12px; color:#78350f; margin-bottom:12px;">
                                            You do not have permission to open the daily balance. Select a permission-granted user and enter their password to approve.
                                        </p>
                                        <div class="form_group mb-2">
                                            <label for="page_open_auth_user">Authorized User</label>
                                            <select name="authorizer_id" id="page_open_auth_user" required>
                                                <option value="">-- Select authorized user --</option>
                                                @foreach($openAuthorizers as $authUser)
                                                    <option value="{{ $authUser['id'] }}" {{ old('authorizer_id') == $authUser['id'] ? 'selected' : '' }}>
                                                        {{ $authUser['name'] }} ({{ $authUser['email'] }}) &mdash; {{ $authUser['role'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form_group mb-0">
                                            <label for="page_open_auth_pwd">Authorized User Password</label>
                                            <input type="password"
                                                   id="page_open_auth_pwd"
                                                   name="authorizer_password"
                                                   placeholder="Enter authorized user's password"
                                                   autocomplete="new-password"
                                                   required>
                                        </div>
                                    </div>
                                @else
                                    <div class="custom_alert error_alert mb-3">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>You lack Open Daily Balance permission and no authorized users are configured. Contact an Admin.</span>
                                    </div>
                                @endif

                                <button type="submit"
                                        class="action_btn open_btn w-100"
                                        {{ (!$canOpen && count($openAuthorizers) === 0) ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-unlock me-1"></i> Open Day
                                </button>
                            </form>

                        {{-- DAY OPENED BUT NOT CLOSED --}}
                        @elseif($dailyBalance && !$dailyBalance->is_closed)

                            <div class="summary_box">
                                <div class="summary_item">
                                    <span>Status</span>
                                    <span class="status_chip status_chip_open">Shop Open</span>
                                </div>
                                <div class="summary_item">
                                    <span>Opened At</span>
                                    <span>{{ $status['opened_at'] ?? '-' }}</span>
                                </div>
                                <div class="summary_item">
                                    <span>Opened By</span>
                                    <span>{{ $status['opened_by_name'] ?? '-' }}</span>
                                </div>
                                @if($status['opened_authorized_by_name'] && $status['opened_authorized_by_name'] !== $status['opened_by_name'])
                                    <div class="summary_item">
                                        <span>Authorized By</span>
                                        <span class="fw-semibold text-primary">{{ $status['opened_authorized_by_name'] }}</span>
                                    </div>
                                @endif
                                <hr>
                                <div class="summary_item">
                                    <span>Opening Balance</span>
                                    <strong>${{ number_format($openingBalance ?? 0, 2) }}</strong>
                                </div>
                                <div class="summary_item">
                                    <span>Completed Cash Sales ({{ $completedCashOrders ?? 0 }} orders)</span>
                                    <strong style="color:#198754;">${{ number_format($todayCashSales ?? 0, 2) }}</strong>
                                </div>
                                @if(($todayCashExchangeIn ?? 0) > 0)
                                    <div class="summary_item">
                                        <span>Cash Exchange Balance In</span>
                                        <strong style="color:#198754;">+${{ number_format($todayCashExchangeIn, 2) }}</strong>
                                    </div>
                                @endif
                                @if(($todayCashRefunds ?? 0) > 0)
                                    <div class="summary_item">
                                        <span>Cash Refunds Paid Out</span>
                                        <strong style="color:#b91c1c;">-${{ number_format($todayCashRefunds, 2) }}</strong>
                                    </div>
                                @endif
                                <div class="summary_item">
                                    <span>Card Sales (Reference)</span>
                                    <span>${{ number_format($todayCardSales ?? 0, 2) }}</span>
                                </div>
                                <hr>
                                <div class="summary_item summary_total">
                                    <span>Expected Cash in Drawer</span>
                                    <span>${{ number_format($expectedBalance ?? 0, 2) }}</span>
                                </div>
                            </div>

                        {{-- DAY CLOSED --}}
                        @elseif($dailyBalance && $dailyBalance->is_closed)

                            <div class="summary_box">
                                <div class="summary_item">
                                    <span>Status</span>
                                    <span class="status_chip status_chip_closed">Day Closed</span>
                                </div>
                                <div class="summary_item">
                                    <span>Opened At</span>
                                    <span>{{ $status['opened_at'] ?? '-' }}</span>
                                </div>
                                <div class="summary_item">
                                    <span>Opened By / Authorized By</span>
                                    <span>
                                        {{ $status['opened_by_name'] ?? '-' }}
                                        @if($status['opened_authorized_by_name'] && $status['opened_authorized_by_name'] !== $status['opened_by_name'])
                                            (Auth: {{ $status['opened_authorized_by_name'] }})
                                        @endif
                                    </span>
                                </div>
                                <div class="summary_item">
                                    <span>Closed At</span>
                                    <span>{{ $status['closed_at'] ?? '-' }}</span>
                                </div>
                                <div class="summary_item">
                                    <span>Closed By / Authorized By</span>
                                    <span>
                                        {{ $status['closed_by_name'] ?? '-' }}
                                        @if($status['closed_authorized_by_name'] && $status['closed_authorized_by_name'] !== $status['closed_by_name'])
                                            (Auth: {{ $status['closed_authorized_by_name'] }})
                                        @endif
                                    </span>
                                </div>
                                <hr>
                                <div class="summary_item">
                                    <span>Opening Balance</span>
                                    <strong>${{ number_format($dailyBalance->opening_balance, 2) }}</strong>
                                </div>
                                <div class="summary_item">
                                    <span>Cash Sales</span>
                                    <strong>${{ number_format($dailyBalance->cash_sales, 2) }}</strong>
                                </div>
                                <div class="summary_item">
                                    <span>Expected Balance</span>
                                    <strong>${{ number_format($expectedBalance ?? 0, 2) }}</strong>
                                </div>
                                <div class="summary_item summary_total">
                                    <span>Closing Balance</span>
                                    <span>${{ number_format($dailyBalance->closing_balance, 2) }}</span>
                                </div>
                                @if($status['variance'] !== null)
                                    <div class="summary_item">
                                        <span>Variance</span>
                                        <strong style="color: {{ abs($status['variance']) < 0.005 ? '#198754' : ($status['variance'] > 0 ? '#0d6efd' : '#dc3545') }};">
                                            {{ $status['variance'] > 0 ? '+' : '' }}${{ number_format($status['variance'], 2) }}
                                        </strong>
                                    </div>
                                @endif
                                @if(!empty($dailyBalance->closing_notes))
                                    <hr>
                                    <div style="font-size:13px; color:#475569;">
                                        <strong>Closing Notes:</strong> {{ $dailyBalance->closing_notes }}
                                    </div>
                                @endif
                            </div>

                        @endif
                    </div>
                </div>

                <!-- CLOSING SECTION -->
                @if($dailyBalance && $dailyBalance->is_open && !$dailyBalance->is_closed)
                    <div class="col-lg-6">
                        <div class="balance_card">
                            <div class="balance_card_title">
                                <i class="fa-solid fa-store-slash" style="color:#b34646;"></i>
                                <span>Close Shop (End of Day)</span>
                            </div>

                            <form action="{{ route('dailyBalance.close') }}" method="POST">
                                @csrf

                                <div class="summary_box mb-3">
                                    <div class="summary_item">
                                        <span>Opening Balance</span>
                                        <span>${{ number_format($openingBalance ?? 0, 2) }}</span>
                                    </div>
                                    <div class="summary_item">
                                        <span>Today's Cash Sales</span>
                                        <span style="color:#198754; font-weight:600;">${{ number_format($todayCashSales ?? 0, 2) }}</span>
                                    </div>
                                    @if(($todayCashExchangeIn ?? 0) > 0)
                                        <div class="summary_item">
                                            <span>Cash Exchange Balance In</span>
                                            <span style="color:#198754; font-weight:600;">+${{ number_format($todayCashExchangeIn, 2) }}</span>
                                        </div>
                                    @endif
                                    @if(($todayCashRefunds ?? 0) > 0)
                                        <div class="summary_item">
                                            <span>Cash Refunds Paid Out</span>
                                            <span style="color:#b91c1c; font-weight:600;">-${{ number_format($todayCashRefunds, 2) }}</span>
                                        </div>
                                    @endif
                                    <hr>
                                    <div class="summary_item summary_total">
                                        <span>Expected Closing Balance</span>
                                        <span>${{ number_format($expectedBalance ?? 0, 2) }}</span>
                                    </div>
                                </div>

                                <div class="form_group">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="closing_balance" class="mb-0">Actual Cash In Drawer ($)</label>
                                        <button type="button" id="pageFillExpectedBtn"
                                                style="background:none; border:none; color:#0d6efd; font-size:12px; font-weight:600; cursor:pointer; padding:0;">
                                            Fill Expected
                                        </button>
                                    </div>
                                    <input type="number"
                                           name="closing_balance"
                                           id="closing_balance"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('closing_balance') }}"
                                           placeholder="Enter actual closing cash balance"
                                           required>
                                    <div id="balance_status" class="balance_status"></div>
                                </div>

                                <div class="form_group">
                                    <label for="page_closing_notes">Closing Notes (Optional)</label>
                                    <textarea name="closing_notes"
                                              id="page_closing_notes"
                                              rows="2"
                                              placeholder="Optional notes or explanation for cash discrepancy">{{ old('closing_notes') }}</textarea>
                                </div>

                                @if($canClose)
                                    <div class="auth_panel_ok">
                                        <i class="fa-solid fa-shield-check"></i>
                                        <span>Direct access granted &mdash; closing as <strong>{{ auth()->user()->name }}</strong>.</span>
                                    </div>
                                @elseif(count($closeAuthorizers) > 0)
                                    <div class="auth_panel_override">
                                        <div class="auth_panel_override_title">
                                            <i class="fa-solid fa-user-lock"></i>
                                            <span>Supervisor Authorization Required</span>
                                        </div>
                                        <p style="font-size:12px; color:#78350f; margin-bottom:12px;">
                                            You do not have permission to close the daily balance. Select a permission-granted user and enter their password to approve.
                                        </p>
                                        <div class="form_group mb-2">
                                            <label for="page_close_auth_user">Authorized User</label>
                                            <select name="authorizer_id" id="page_close_auth_user" required>
                                                <option value="">-- Select authorized user --</option>
                                                @foreach($closeAuthorizers as $authUser)
                                                    <option value="{{ $authUser['id'] }}" {{ old('authorizer_id') == $authUser['id'] ? 'selected' : '' }}>
                                                        {{ $authUser['name'] }} ({{ $authUser['email'] }}) &mdash; {{ $authUser['role'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form_group mb-0">
                                            <label for="page_close_auth_pwd">Authorized User Password</label>
                                            <input type="password"
                                                   id="page_close_auth_pwd"
                                                   name="authorizer_password"
                                                   placeholder="Enter authorized user's password"
                                                   autocomplete="new-password"
                                                   required>
                                        </div>
                                    </div>
                                @else
                                    <div class="custom_alert error_alert mb-3">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>You lack Close Daily Balance permission and no authorized users are configured. Contact an Admin.</span>
                                    </div>
                                @endif

                                <button type="submit"
                                        class="action_btn close_btn w-100"
                                        id="closeBtn"
                                        {{ (!$canClose && count($closeAuthorizers) === 0) ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-lock me-1"></i> Close Day
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

            </div>

            <!-- RECENT HISTORY -->
            <div class="mt-4 pt-3 border-top">
                <h5 style="font-size:17px; font-weight:700; color:#212529; margin-bottom:14px;">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Recent Daily Balance History
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover history_table mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end">Opening</th>
                                <th class="text-end">Cash Sales</th>
                                <th class="text-end">Expected</th>
                                <th class="text-end">Closing</th>
                                <th>Opened By</th>
                                <th>Closed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $row)
                                @php
                                    $rowExpected = round(
                                        (float) $row->opening_balance
                                        + (float) $row->cash_sales
                                        + (float) ($row->cash_exchange_in ?? 0)
                                        - (float) ($row->cash_refunds ?? 0),
                                        2
                                    );
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $row->date }}</td>
                                    <td>
                                        @if($row->is_closed)
                                            <span class="status_chip status_chip_closed">Closed</span>
                                        @elseif($row->is_open)
                                            <span class="status_chip status_chip_open">Open</span>
                                        @else
                                            <span class="badge bg-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-end">${{ number_format($row->opening_balance, 2) }}</td>
                                    <td class="text-end">${{ number_format($row->cash_sales, 2) }}</td>
                                    <td class="text-end fw-semibold">${{ number_format($rowExpected, 2) }}</td>
                                    <td class="text-end">{{ $row->closing_balance !== null ? '$' . number_format($row->closing_balance, 2) : '-' }}</td>
                                    <td>
                                        {{ $row->openedByUser->name ?? '-' }}
                                        @if($row->openedAuthorizedByUser && $row->opened_authorized_by !== $row->opened_by)
                                            <br><small class="text-muted">Auth: {{ $row->openedAuthorizedByUser->name }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row->is_closed)
                                            {{ $row->closedByUser->name ?? '-' }}
                                            @if($row->closedAuthorizedByUser && $row->closed_authorized_by !== $row->closed_by)
                                                <br><small class="text-muted">Auth: {{ $row->closedAuthorizedByUser->name }}</small>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No daily balance records yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    const closingInput = document.getElementById('closing_balance');
    const statusBox = document.getElementById('balance_status');
    const fillExpectedBtn = document.getElementById('pageFillExpectedBtn');

    if (closingInput) {
        const expectedBalance = Number({{ round($expectedBalance ?? 0, 2) }});

        function updatePageVariance() {
            if (closingInput.value === '') {
                statusBox.style.display = 'none';
                return;
            }
            const enteredValue = parseFloat(closingInput.value) || 0;
            const diff = Number((enteredValue - expectedBalance).toFixed(2));

            statusBox.style.display = 'block';
            if (Math.abs(diff) < 0.005) {
                statusBox.className = 'balance_status balance_success';
                statusBox.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Balance matches expected cash in drawer.';
            } else if (diff > 0) {
                statusBox.className = 'balance_status balance_info';
                statusBox.innerHTML = `<i class="fa-solid fa-circle-info me-1"></i> Cash over by +$${diff.toFixed(2)}. Please verify or add a note.`;
            } else {
                statusBox.className = 'balance_status balance_error';
                statusBox.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-1"></i> Cash short by -$${Math.abs(diff).toFixed(2)}. Please verify or add a note.`;
            }
        }

        closingInput.addEventListener('input', updatePageVariance);

        if (fillExpectedBtn) {
            fillExpectedBtn.addEventListener('click', function () {
                closingInput.value = expectedBalance.toFixed(2);
                updatePageVariance();
            });
        }
    }
</script>

@endsection
