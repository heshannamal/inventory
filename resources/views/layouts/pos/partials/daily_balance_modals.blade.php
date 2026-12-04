@php
    $__dbStatus = \App\Services\DailyBalanceService::getStatusPayload(auth()->user());
@endphp

<style>
    .pos-db-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.62);
        backdrop-filter: blur(3px);
        z-index: 100000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .pos-db-modal-overlay.show {
        display: flex;
    }

    .pos-db-modal-box {
        background: #ffffff;
        width: 480px;
        max-width: 100%;
        max-height: 92vh;
        overflow-y: auto;
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
        animation: posDbFadeIn 0.2s ease;
    }

    @keyframes posDbFadeIn {
        from { opacity: 0; transform: translateY(-10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .pos-db-modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eceef2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pos-db-modal-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .pos-db-close-x {
        background: #f1f5f9;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        cursor: pointer;
        transition: 0.2s;
    }

    .pos-db-close-x:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .pos-db-modal-body {
        padding: 20px 22px;
    }

    .pos-db-field {
        margin-bottom: 16px;
    }

    .pos-db-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .pos-db-input,
    .pos-db-select,
    .pos-db-textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        background: #fff;
    }

    .pos-db-input:focus,
    .pos-db-select:focus,
    .pos-db-textarea:focus {
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
    }

    .pos-db-summary {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .pos-db-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #475569;
        margin-bottom: 8px;
    }

    .pos-db-summary-row:last-child {
        margin-bottom: 0;
    }

    .pos-db-summary-row.total {
        border-top: 1px dashed #cbd5e1;
        padding-top: 10px;
        margin-top: 8px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .pos-db-auth-granted {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    .pos-db-auth-override {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 16px;
    }

    .pos-db-auth-override-title {
        font-size: 12px;
        font-weight: 700;
        color: #92400e;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pos-db-pwd-wrap {
        position: relative;
    }

    .pos-db-pwd-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
    }

    .pos-db-variance-box {
        padding: 10px 12px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 14px;
        display: none;
    }

    .pos-db-variance-match {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .pos-db-variance-warn {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .pos-db-variance-over {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .pos-db-error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 14px;
        display: none;
    }

    .pos-db-btn {
        width: 100%;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        cursor: pointer;
        transition: 0.2s;
    }

    .pos-db-btn-open {
        background: #198754;
    }

    .pos-db-btn-open:hover {
        background: #157347;
    }

    .pos-db-btn-close {
        background: #b34646;
    }

    .pos-db-btn-close:hover {
        background: #963636;
    }

    .pos-db-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>

<!-- OPEN SHOP MODAL -->
<div class="pos-db-modal-overlay" id="posOpenShopModal">
    <div class="pos-db-modal-box">
        <div class="pos-db-modal-header">
            <h5>
                <i class="fa-solid fa-door-open text-success"></i>
                <span>Open Shop &mdash; Daily Balance</span>
            </h5>
            <button type="button" class="pos-db-close-x" onclick="closePosDbModals()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="posOpenShopForm">
            @csrf
            <div class="pos-db-modal-body">
                <div class="pos-db-summary">
                    <div class="pos-db-summary-row">
                        <span>Business Date</span>
                        <strong id="modalOpenDate">{{ $__dbStatus['date'] }}</strong>
                    </div>
                    <div class="pos-db-summary-row">
                        <span>Logged-in User</span>
                        <strong>{{ auth()->user()->name ?? 'POS User' }}</strong>
                    </div>
                </div>

                <div class="pos-db-field">
                    <label for="modalOpeningBalance">Opening Cash Amount ($)</label>
                    <input type="number"
                           id="modalOpeningBalance"
                           name="opening_balance"
                           class="pos-db-input"
                           step="0.01"
                           min="0"
                           placeholder="0.00"
                           required>
                </div>

                <!-- Dynamic Authorization Section -->
                <div id="modalOpenAuthContainer"></div>

                <div id="modalOpenError" class="pos-db-error-box"></div>

                <button type="submit" id="modalOpenSubmitBtn" class="pos-db-btn pos-db-btn-open">
                    <i class="fa-solid fa-unlock me-1"></i> Open Shop Now
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CLOSE SHOP MODAL -->
<div class="pos-db-modal-overlay" id="posCloseShopModal">
    <div class="pos-db-modal-box">
        <div class="pos-db-modal-header">
            <h5>
                <i class="fa-solid fa-store-slash" style="color:#b34646;"></i>
                <span>Close Shop &mdash; End of Day</span>
            </h5>
            <button type="button" class="pos-db-close-x" onclick="closePosDbModals()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="posCloseShopForm">
            @csrf
            <div class="pos-db-modal-body">
                <div class="pos-db-summary">
                    <div class="pos-db-summary-row">
                        <span>Business Date</span>
                        <strong id="modalCloseDate">{{ $__dbStatus['date'] }}</strong>
                    </div>
                    <div class="pos-db-summary-row">
                        <span>Opened At</span>
                        <span id="modalCloseOpenedAt">-</span>
                    </div>
                    <div class="pos-db-summary-row">
                        <span>Opening Balance</span>
                        <strong id="modalCloseOpening">$0.00</strong>
                    </div>
                    <div class="pos-db-summary-row">
                        <span>Today's Cash Sales (<span id="modalCloseCashCount">0</span> orders)</span>
                        <strong id="modalCloseCashSales" style="color:#198754;">$0.00</strong>
                    </div>
                    <div class="pos-db-summary-row">
                        <span>Card Sales (Reference)</span>
                        <span id="modalCloseCardSales">$0.00</span>
                    </div>
                    <div class="pos-db-summary-row total">
                        <span>Expected Cash in Drawer</span>
                        <span id="modalCloseExpected" style="color:#b34646;">$0.00</span>
                    </div>
                </div>

                <div class="pos-db-field">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="modalClosingBalance" class="mb-0">Actual Cash in Drawer ($)</label>
                        <button type="button" id="modalFillExpectedBtn"
                                style="background:none; border:none; color:#0d6efd; font-size:12px; font-weight:600; cursor:pointer; padding:0;">
                            Fill Expected
                        </button>
                    </div>
                    <input type="number"
                           id="modalClosingBalance"
                           name="closing_balance"
                           class="pos-db-input"
                           step="0.01"
                           min="0"
                           placeholder="Enter actual counted cash"
                           required>
                </div>

                <div id="modalCloseVariance" class="pos-db-variance-box"></div>

                <div class="pos-db-field">
                    <label for="modalClosingNotes">Closing Notes (Optional)</label>
                    <textarea id="modalClosingNotes"
                              name="closing_notes"
                              rows="2"
                              class="pos-db-textarea"
                              placeholder="Any notes or reason for cash difference..."></textarea>
                </div>

                <!-- Dynamic Authorization Section -->
                <div id="modalCloseAuthContainer"></div>

                <div id="modalCloseError" class="pos-db-error-box"></div>

                <button type="submit" id="modalCloseSubmitBtn" class="pos-db-btn pos-db-btn-close">
                    <i class="fa-solid fa-lock me-1"></i> Confirm &amp; Close Shop
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.dailyBalanceState = @json($__dbStatus);
    window.dailyIsOpen = Boolean(window.dailyBalanceState.is_open);

    function formatPosMoney(val) {
        return '$' + Number(val || 0).toFixed(2);
    }

    function escapeHtmlPos(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderPosAuthSection(containerId, canDirectly, authorizers, userName, actionLabel, prefix) {
        const container = document.getElementById(containerId);
        if (!container) return true;

        if (canDirectly) {
            container.innerHTML = `
                <div class="pos-db-auth-granted">
                    <i class="fa-solid fa-shield-check"></i>
                    <span>You have permission to ${actionLabel} the daily balance as <strong>${escapeHtmlPos(userName)}</strong>.</span>
                </div>
            `;
            return true;
        }

        if (!authorizers || authorizers.length === 0) {
            container.innerHTML = `
                <div class="pos-db-error-box" style="display:block;">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                    You do not have permission to ${actionLabel} the daily balance, and no authorized users are configured yet. Please contact an administrator.
                </div>
            `;
            return false;
        }

        const options = authorizers.map(u =>
            `<option value="${u.id}">${escapeHtmlPos(u.name)} (${escapeHtmlPos(u.email)}) &mdash; ${escapeHtmlPos(u.role)}</option>`
        ).join('');

        container.innerHTML = `
            <div class="pos-db-auth-override">
                <div class="pos-db-auth-override-title">
                    <i class="fa-solid fa-user-lock"></i>
                    <span>Supervisor Authorization Required</span>
                </div>
                <p style="font-size:12px; color:#78350f; margin-bottom:12px;">
                    Your account does not have permission to ${actionLabel} the daily balance. Select a permission-granted user and enter their password to approve.
                </p>
                <div class="pos-db-field mb-2">
                    <label for="${prefix}_authorizer_id">Authorized User</label>
                    <select id="${prefix}_authorizer_id" name="authorizer_id" class="pos-db-select" required>
                        <option value="">-- Select authorized user --</option>
                        ${options}
                    </select>
                </div>
                <div class="pos-db-field mb-0">
                    <label for="${prefix}_authorizer_password">Authorized User Password</label>
                    <div class="pos-db-pwd-wrap">
                        <input type="password"
                               id="${prefix}_authorizer_password"
                               name="authorizer_password"
                               class="pos-db-input"
                               style="padding-right:38px;"
                               placeholder="Enter authorized user's password"
                               autocomplete="new-password"
                               required>
                        <button type="button" class="pos-db-pwd-toggle" onclick="togglePosDbPwd('${prefix}_authorizer_password', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        return true;
    }

    function togglePosDbPwd(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPwd = input.type === 'password';
        input.type = isPwd ? 'text' : 'password';
        btn.innerHTML = isPwd ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
    }

    function closePosDbModals() {
        document.getElementById('posOpenShopModal')?.classList.remove('show');
        document.getElementById('posCloseShopModal')?.classList.remove('show');
    }

    function fetchFreshDailyBalanceStatus(callback) {
        $.ajax({
            url: "{{ route('dailyBalance.status') }}",
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res && res.data) {
                    window.refreshDailyBalanceUI(res.data);
                    if (typeof callback === 'function') callback(res.data);
                }
            },
            error: function () {
                if (typeof callback === 'function') callback(window.dailyBalanceState);
            }
        });
    }

    window.openShopModal = function () {
        const errBox = document.getElementById('modalOpenError');
        if (errBox) { errBox.style.display = 'none'; errBox.textContent = ''; }
        const openInput = document.getElementById('modalOpeningBalance');
        if (openInput) openInput.value = '';

        fetchFreshDailyBalanceStatus(function (data) {
            if (data.state === 'open') {
                toastr.info('Shop is already open for today.');
                return;
            }
            if (data.state === 'closed') {
                toastr.warning("Today's daily balance has already been closed.");
                return;
            }

            document.getElementById('modalOpenDate').textContent = data.date;
            const canSubmit = renderPosAuthSection(
                'modalOpenAuthContainer',
                data.can_open,
                data.open_authorizers,
                data.current_user_name,
                'open',
                'modal_open'
            );
            document.getElementById('modalOpenSubmitBtn').disabled = !canSubmit;
            document.getElementById('posOpenShopModal').classList.add('show');
            setTimeout(() => document.getElementById('modalOpeningBalance')?.focus(), 120);
        });
    };

    window.openCloseShopModal = function () {
        const errBox = document.getElementById('modalCloseError');
        if (errBox) { errBox.style.display = 'none'; errBox.textContent = ''; }
        const closingInput = document.getElementById('modalClosingBalance');
        if (closingInput) closingInput.value = '';
        const notesInput = document.getElementById('modalClosingNotes');
        if (notesInput) notesInput.value = '';
        const varBox = document.getElementById('modalCloseVariance');
        if (varBox) varBox.style.display = 'none';

        fetchFreshDailyBalanceStatus(function (data) {
            if (data.state === 'not_opened') {
                toastr.warning('Shop is not open yet. Please open the day first.');
                return;
            }
            if (data.state === 'closed') {
                toastr.info("Today's daily balance is already closed.");
                return;
            }

            document.getElementById('modalCloseDate').textContent = data.date;
            document.getElementById('modalCloseOpenedAt').textContent = data.opened_at || '-';
            document.getElementById('modalCloseOpening').textContent = formatPosMoney(data.opening_balance);
            document.getElementById('modalCloseCashCount').textContent = data.cash_orders_count || 0;
            document.getElementById('modalCloseCashSales').textContent = formatPosMoney(data.cash_sales);
            document.getElementById('modalCloseCardSales').textContent = formatPosMoney(data.card_sales);
            document.getElementById('modalCloseExpected').textContent = formatPosMoney(data.expected_balance);

            const canSubmit = renderPosAuthSection(
                'modalCloseAuthContainer',
                data.can_close,
                data.close_authorizers,
                data.current_user_name,
                'close',
                'modal_close'
            );
            document.getElementById('modalCloseSubmitBtn').disabled = !canSubmit;
            document.getElementById('posCloseShopModal').classList.add('show');
            setTimeout(() => document.getElementById('modalClosingBalance')?.focus(), 120);
        });
    };

    window.refreshDailyBalanceUI = function (data) {
        if (!data) return;
        window.dailyBalanceState = data;
        window.dailyIsOpen = Boolean(data.is_open);

        // 1. Update Topbar Control
        const topbarBar = document.getElementById('topbarDailyBalanceBar');
        if (topbarBar) {
            if (data.state === 'open') {
                topbarBar.innerHTML = `
                    <span class="pos-shop-pill pos-shop-pill-open">
                        <span class="pos-shop-dot"></span> Shop Open
                    </span>
                    <button type="button" class="pos-shop-action-btn pos-shop-btn-close" onclick="openCloseShopModal()">
                        <i class="fa-solid fa-store-slash"></i> <span>Close Shop</span>
                    </button>
                `;
            } else if (data.state === 'closed') {
                topbarBar.innerHTML = `
                    <a href="{{ route('dailyBalance') }}" class="pos-shop-pill pos-shop-pill-closed" style="text-decoration:none;">
                        <i class="fa-solid fa-lock"></i> Day Closed
                    </a>
                `;
            } else {
                topbarBar.innerHTML = `
                    <span class="pos-shop-pill pos-shop-pill-pending">
                        <i class="fa-solid fa-circle-exclamation"></i> Shop Closed
                    </span>
                    <button type="button" class="pos-shop-action-btn pos-shop-btn-open" onclick="openShopModal()">
                        <i class="fa-solid fa-door-open"></i> <span>Open Shop</span>
                    </button>
                `;
            }
        }

        // 2. Update Sidebar Quick Button
        const sidebarBtn = document.getElementById('sidebarShopActionBtn');
        if (sidebarBtn) {
            if (data.state === 'open') {
                sidebarBtn.setAttribute('href', 'javascript:void(0)');
                sidebarBtn.setAttribute('onclick', 'openCloseShopModal()');
                sidebarBtn.className = 'menu-item sidebar-shop-btn sidebar-shop-close';
                sidebarBtn.innerHTML = '<i class="fa-solid fa-store-slash"></i><span>CLOSE SHOP</span>';
            } else if (data.state === 'closed') {
                sidebarBtn.setAttribute('href', '{{ route('dailyBalance') }}');
                sidebarBtn.removeAttribute('onclick');
                sidebarBtn.className = 'menu-item sidebar-shop-btn sidebar-shop-done';
                sidebarBtn.innerHTML = '<i class="fa-solid fa-lock"></i><span>CLOSED</span>';
            } else {
                sidebarBtn.setAttribute('href', 'javascript:void(0)');
                sidebarBtn.setAttribute('onclick', 'openShopModal()');
                sidebarBtn.className = 'menu-item sidebar-shop-btn sidebar-shop-open';
                sidebarBtn.innerHTML = '<i class="fa-solid fa-door-open"></i><span>OPEN SHOP</span>';
            }
        }

        // 3. Update Rightbar Dropdown Item (if present)
        const rightbarShopItem = document.getElementById('rightbarShopDropdownItem');
        if (rightbarShopItem) {
            if (data.state === 'open') {
                rightbarShopItem.style.display = 'block';
                rightbarShopItem.innerHTML = '<i class="fa-solid fa-store-slash me-1 text-danger"></i> Close Shop';
                rightbarShopItem.onclick = function () { openCloseShopModal(); };
            } else if (data.state === 'not_opened') {
                rightbarShopItem.style.display = 'block';
                rightbarShopItem.innerHTML = '<i class="fa-solid fa-door-open me-1 text-success"></i> Open Shop';
                rightbarShopItem.onclick = function () { openShopModal(); };
            } else {
                rightbarShopItem.style.display = 'none';
            }
        }

        // 4. Update Dashboard Banner (if present)
        const dashBanner = document.getElementById('dashboardShopStatusBanner');
        if (dashBanner) {
            if (data.state === 'open') {
                dashBanner.style.display = 'none';
            } else if (data.state === 'closed') {
                dashBanner.style.display = 'flex';
                dashBanner.className = 'pos-shop-banner pos-shop-banner-closed';
                dashBanner.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span><strong>Day Closed (${escapeHtmlPos(data.date)}):</strong> Today's daily balance has been closed. Sales are disabled for the rest of the day.</span>
                    </div>
                    <a href="{{ route('dailyBalance') }}" class="pos-banner-btn pos-banner-btn-dark">View Summary</a>
                `;
            } else {
                dashBanner.style.display = 'flex';
                dashBanner.className = 'pos-shop-banner pos-shop-banner-pending';
                dashBanner.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span><strong>Shop Closed:</strong> Open today's daily balance before completing customer sales.</span>
                    </div>
                    <button type="button" class="pos-banner-btn pos-banner-btn-open" onclick="openShopModal()">
                        <i class="fa-solid fa-door-open me-1"></i> Open Shop
                    </button>
                `;
            }
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        window.refreshDailyBalanceUI(window.dailyBalanceState);

        // Close modal on backdrop click
        ['posOpenShopModal', 'posCloseShopModal'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('click', function (e) {
                    if (e.target === el) closePosDbModals();
                });
            }
        });

        // Fill expected cash helper
        const fillBtn = document.getElementById('modalFillExpectedBtn');
        if (fillBtn) {
            fillBtn.addEventListener('click', function () {
                const expected = Number(window.dailyBalanceState?.expected_balance || 0).toFixed(2);
                const input = document.getElementById('modalClosingBalance');
                if (input) {
                    input.value = expected;
                    input.dispatchEvent(new Event('input'));
                }
            });
        }

        // Live variance check in close modal
        const closeBalanceInput = document.getElementById('modalClosingBalance');
        if (closeBalanceInput) {
            closeBalanceInput.addEventListener('input', function () {
                const box = document.getElementById('modalCloseVariance');
                if (!box) return;
                if (this.value === '') {
                    box.style.display = 'none';
                    return;
                }
                const entered = parseFloat(this.value) || 0;
                const expected = Number(window.dailyBalanceState?.expected_balance || 0);
                const diff = Number((entered - expected).toFixed(2));

                box.style.display = 'block';
                if (Math.abs(diff) < 0.005) {
                    box.className = 'pos-db-variance-box pos-db-variance-match';
                    box.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Exact match! Cash in drawer matches expected balance.';
                } else if (diff > 0) {
                    box.className = 'pos-db-variance-box pos-db-variance-over';
                    box.innerHTML = `<i class="fa-solid fa-circle-info me-1"></i> Cash over by <strong>+$${diff.toFixed(2)}</strong>. You may add a note below before closing.`;
                } else {
                    box.className = 'pos-db-variance-box pos-db-variance-warn';
                    box.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-1"></i> Cash short by <strong>-$${Math.abs(diff).toFixed(2)}</strong>. Please verify or add a note below.`;
                }
            });
        }

        // Submit Open Shop Modal
        $('#posOpenShopForm').on('submit', function (e) {
            e.preventDefault();
            const btn = $('#modalOpenSubmitBtn');
            const errBox = $('#modalOpenError');
            errBox.hide().text('');

            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Opening...');

            $.ajax({
                url: "{{ route('dailyBalance.open') }}",
                method: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-unlock me-1"></i> Open Shop Now');
                    if (res.data) {
                        window.refreshDailyBalanceUI(res.data);
                    }
                    closePosDbModals();
                    toastr.success(res.message || 'Shop opened successfully!');

                    if (window.location.pathname.includes('daily-balance')) {
                        setTimeout(() => window.location.reload(), 600);
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-unlock me-1"></i> Open Shop Now');
                    let msg = xhr.responseJSON?.message || 'Unable to open daily balance.';
                    if (xhr.responseJSON?.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                    }
                    errBox.text(msg).show();
                }
            });
        });

        // Submit Close Shop Modal
        $('#posCloseShopForm').on('submit', function (e) {
            e.preventDefault();
            const btn = $('#modalCloseSubmitBtn');
            const errBox = $('#modalCloseError');
            errBox.hide().text('');

            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Closing...');

            $.ajax({
                url: "{{ route('dailyBalance.close') }}",
                method: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-lock me-1"></i> Confirm & Close Shop');
                    if (res.data) {
                        window.refreshDailyBalanceUI(res.data);
                    }
                    closePosDbModals();

                    const d = res.data || {};
                    posAlert('success', 'Shop Closed Successfully', '', {
                        html: `
                            <div style="text-align:left; font-size:14px; line-height:1.8; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; margin-top:8px;">
                                <div style="display:flex; justify-content:space-between;"><span>Date</span><strong>${escapeHtmlPos(d.date || '')}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Opening Balance</span><strong>${formatPosMoney(d.opening_balance)}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Cash Sales</span><strong>${formatPosMoney(d.cash_sales)}</strong></div>
                                <div style="display:flex; justify-content:space-between;"><span>Expected Balance</span><strong>${formatPosMoney(d.expected_balance)}</strong></div>
                                <div style="display:flex; justify-content:space-between; border-top:1px dashed #cbd5e1; margin-top:6px; padding-top:6px;"><span>Closing Balance</span><strong>${formatPosMoney(d.closing_balance)}</strong></div>
                            </div>
                        `,
                        customClass: {
                            confirmButton: 'pos-swal-btn pos-swal-btn-dark'
                        }
                    }).then(() => {
                        if (window.location.pathname.includes('daily-balance')) {
                            window.location.reload();
                        }
                    });
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-lock me-1"></i> Confirm & Close Shop');
                    let msg = xhr.responseJSON?.message || 'Unable to close daily balance.';
                    if (xhr.responseJSON?.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                    }
                    errBox.text(msg).show();
                }
            });
        });
    });
</script>
