@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Returns &amp; Refunds</span>
    </div>
@endsection

@section('back')
    <a href="{{ route('orders') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
@endsection

@section('content')
<style>
    /* ===== Returns & Refunds (shared theme) ===== */
    .rr-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
    .rr-card + .rr-card, .rr-kpis + .rr-card { margin-top: 12px; }
    .main_content > .content-div > .row.rr-kpis { margin-left: -8px !important; margin-right: -8px !important; }   /* line up with the card below */
    .rr-help { font-size: 14px; color: #5C656D; }

    /* KPI cards */
    .rr-kpi { height: 100%; padding: 14px 16px; background: #fff; border-radius: 6px; }
    .rr-kpi-label { font-size: 13px; font-weight: 600; text-transform: uppercase; color: #14191D; }
    .rr-kpi-value { margin-top: 4px; font-size: 26px; font-weight: 600; line-height: 1.2; }

    /* Filters */
    .op-chip {
        --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
        display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px; min-width: 0;
        background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
    }
    .op-chip:focus-within { border-color: #47D6B6; }
    .op-chip select { appearance: none; min-width: 0; max-width: 220px; border: 0; outline: 0; padding: 0 14px 0 0; background: var(--chev) right center / 9px no-repeat; font-size: 13px; color: #333F48; text-overflow: ellipsis; cursor: pointer; }
    .op-search { position: relative; flex: 1 1 260px; max-width: 380px; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }
    .rr-btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border: 1px solid #47D6B6; border-radius: 4px; background: #fff; color: #2fb698; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; }
    .rr-btn-outline:hover { background: #F2FCF9; }
    .rr-link { padding: 0 6px; border: 0; background: none; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #8A9198; white-space: nowrap; }
    .rr-link:hover { color: #E5484D; }

    /* Table */
    .rr-table { min-width: 1100px; margin: 0; }
    .rr-table > :not(:first-child) { border-top: 0 !important; }
    .rr-table thead th { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .rr-table tbody td { padding: 10px; font-size: 14px; color: #14191D; border-bottom: 1px solid #ECEDEE; vertical-align: middle; }
    .rr-table tbody a.text-decoration-none { color: #14191D; }
    .rr-table tbody a.text-decoration-none:hover { color: #2fb698; }
    .rr-table .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .rr-table .btn-outline-dark { padding: 4px 12px; border-color: #D6D8DA; border-radius: 4px; color: #14191D; font-size: 13px; }
    .rr-table .btn-outline-dark:hover { background: #F4F5F6; color: #14191D; }

    /* Friendly rows: short, 2 lines max */
    .rr-table { min-width: 0 !important; }
    .rr-nowrap { white-space: nowrap; }
    .rr-sub { margin-top: 2px; font-size: 12px; color: #8A9198; white-space: nowrap; }
    .rr-track { display: inline-block; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle; font-size: 12px; color: #C2337A; }
    .rr-table tbody tr { cursor: default; }
    @media (max-width: 1440px) {
        .rr-track { max-width: 105px; }
        .rr-table thead th { padding: 10px 7px !important; }
        .rr-table tbody td { padding: 8px 7px !important; }
        .rr-table .btn-outline-dark { padding: 3px 10px; font-size: 12px; }
    }

    /* Pagination (buttons are made by the script) */
    .rr-footer { padding: 14px 0 2px; }
    #returnsPaginationInfo { font-size: 13px; color: #8A9198; }
    #returnsPaginationBtns { gap: 4px; }
    #returnsPaginationBtns .btn { padding: 4px 12px; border: 1px solid #D6D8DA !important; border-radius: 4px !important; background: #fff; color: #5C656D; font-size: 13px; }
    #returnsPaginationBtns .btn:hover:not(:disabled) { background: #F4F5F6; }

    @media (max-width: 1440px) {
        .rr-kpi-value { font-size: 22px; }
        .rr-kpi-label { font-size: 12px; }
        .rr-table thead th { font-size: 12px; padding: 10px 8px; }
        .rr-table tbody td { font-size: 13px; padding: 8px; }
    }
</style>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ===== KPI Summary Cards ===== --}}
    <div class="row g-3 rr-kpis" style="margin-left: -8px; margin-right: -8px;">
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Pending Approval</div>
                <div class="rr-kpi-value text-warning" id="kpiPendingApproval">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Awaiting Parcel</div>
                <div class="rr-kpi-value text-info" id="kpiAwaitingReceipt">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Ready to Refund</div>
                <div class="rr-kpi-value text-primary" id="kpiAwaitingRefund">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Completed</div>
                <div class="rr-kpi-value text-success" id="kpiCompleted">0</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Total Refunded</div>
                <div class="rr-kpi-value text-danger" id="kpiTotalRefunded">$0.00</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2 px-2">
            <div class="rr-kpi">
                <div class="rr-kpi-label">Sales Tax Refunded</div>
                <div class="rr-kpi-value text-dark" id="kpiTaxRefunded">$0.00</div>
            </div>
        </div>
    </div>

    {{-- ===== Returns list ===== --}}
    <div class="rr-card">
        <div class="rr-help mb-3">Manage Online RMAs, USPS return shipping labels, warehouse inspections, Authorize.Net refunds, and POS returns.</div>

        <div class="d-flex flex-wrap align-items-center gap-2 pb-3">
            <label class="op-chip" for="filterChannel">
                Channel |
                <select id="filterChannel">
                    <option value="all">All Channels (Online &amp; POS)</option>
                    <option value="online">Online RMAs</option>
                    <option value="pos">POS In-Store Returns</option>
                </select>
            </label>
            <label class="op-chip" for="filterStatus">
                Status |
                <select id="filterStatus">
                    <option value="all">All Statuses</option>
                    @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div class="op-search mx-lg-3">
                <i class="fa fa-search"></i>
                <input type="text" id="filterSearch" placeholder="Return #, Order #, Customer, or Tracking #" autocomplete="off">
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button type="button" id="btnFilterApply" class="rr-btn-outline"><i class="fas fa-filter"></i> Filter</button>
                <button type="button" id="btnFilterReset" class="rr-link"><i class="fa-solid fa-xmark me-1"></i>Clear Filters</button>
            </div>
        </div>

        <div class="overflow-auto">
            <table class="table table-hover rr-table">
                <thead>
                    <tr>
                        <th>Return #</th>
                        <th>Channel</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Tracking #</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Return Credit</th>
                        <th class="text-end">Refunded</th>
                        <th>Created</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody id="returnsTableBody">
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Loading returns...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="rr-footer d-flex justify-content-between align-items-center">
            <small id="returnsPaginationInfo"></small>
            <div id="returnsPaginationBtns" class="d-flex"></div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const apiUrl = @json(route('admin.returns.api.list'));
    let currentPage = 1;

    const statusBadgeClass = {
        requested: 'bg-warning text-dark',
        approved: 'bg-primary',
        label_created: 'bg-info text-dark',
        in_transit: 'bg-info text-dark',
        received: 'bg-secondary',
        completed: 'bg-success',
        rejected: 'bg-danger',
        cancelled: 'bg-dark'
    };

    function fmtMoney(val) {
        return '$' + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function loadReturns(page = 1) {
        currentPage = page;
        const params = new URLSearchParams({
            page: page,
            channel: document.getElementById('filterChannel').value,
            status: document.getElementById('filterStatus').value,
            search: document.getElementById('filterSearch').value.trim(),
        });

        const tbody = document.getElementById('returnsTableBody');
        tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">Loading returns...</td></tr>';

        fetch(apiUrl + '?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        })
            .then(r => r.json())
            .then(res => {
                if (res.kpis) {
                    document.getElementById('kpiPendingApproval').textContent = res.kpis.pending_approval;
                    document.getElementById('kpiAwaitingReceipt').textContent = res.kpis.awaiting_receipt;
                    document.getElementById('kpiAwaitingRefund').textContent = res.kpis.awaiting_refund;
                    document.getElementById('kpiCompleted').textContent = res.kpis.completed_count;
                    document.getElementById('kpiTotalRefunded').textContent = fmtMoney(res.kpis.total_refunded);
                    document.getElementById('kpiTaxRefunded').textContent = fmtMoney(res.kpis.total_tax_refunded);
                }

                const rows = res.data || [];
                if (rows.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">No return records match the current filters.</td></tr>';
                } else {
                    tbody.innerHTML = rows.map(row => {
                        const badge = statusBadgeClass[row.status] || 'bg-secondary';
                        const chBadge = row.channel === 'online'
                            ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">ONLINE</span>'
                            : '<span class="badge bg-secondary-subtle text-dark border">POS</span>';

                        const createdParts = String(row.created_at || '-').split(', ');
                        const createdDate = createdParts[0];
                        const createdTime = createdParts.slice(1).join(', ');

                        return `
                            <tr>
                                <td class="rr-nowrap">
                                    <a href="${escapeHtml(row.show_url)}" class="text-decoration-none fw-bold">${escapeHtml(row.return_no)}</a>
                                    <div class="rr-sub">Order #${escapeHtml(row.order_no)}</div>
                                </td>
                                <td>${chBadge}</td>
                                <td>
                                    <div class="fw-semibold">${escapeHtml(row.customer_name)}</div>
                                    ${row.customer_email ? `<div class="rr-sub">${escapeHtml(row.customer_email)}</div>` : ''}
                                </td>
                                <td class="rr-nowrap"><span class="badge ${badge}">${escapeHtml(row.status_label)}</span></td>
                                <td>${row.tracking_number ? `<code class="rr-track" title="${escapeHtml(row.tracking_number)}">${escapeHtml(row.tracking_number)}</code>` : '<span class="text-muted">-</span>'}</td>
                                <td class="text-center">${row.items_qty}</td>
                                <td class="text-end fw-semibold rr-nowrap">${fmtMoney(row.return_credit_total)}</td>
                                <td class="text-end rr-nowrap">
                                    <div class="fw-bold text-danger">${fmtMoney(row.refunded_amount)}</div>
                                    <div class="rr-sub">Tax ${fmtMoney(row.returned_tax)}</div>
                                </td>
                                <td class="rr-nowrap">
                                    <div>${escapeHtml(createdDate)}</div>
                                    ${createdTime ? `<div class="rr-sub">${escapeHtml(createdTime)}</div>` : ''}
                                </td>
                                <td class="text-end">
                                    <a href="${escapeHtml(row.show_url)}" class="btn btn-sm btn-outline-dark rr-nowrap">Manage</a>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                const pg = res.pagination || { current_page: 1, last_page: 1, total: 0 };
                document.getElementById('returnsPaginationInfo').textContent =
                    `Showing page ${pg.current_page} of ${pg.last_page} (${pg.total} total return records)`;

                const btnBox = document.getElementById('returnsPaginationBtns');
                btnBox.innerHTML = '';
                if (pg.last_page > 1) {
                    const prev = document.createElement('button');
                    prev.className = 'btn btn-outline-secondary';
                    prev.textContent = 'Prev';
                    prev.disabled = pg.current_page <= 1;
                    prev.onclick = () => loadReturns(pg.current_page - 1);
                    btnBox.appendChild(prev);

                    const next = document.createElement('button');
                    next.className = 'btn btn-outline-secondary';
                    next.textContent = 'Next';
                    next.disabled = pg.current_page >= pg.last_page;
                    next.onclick = () => loadReturns(pg.current_page + 1);
                    btnBox.appendChild(next);
                }
            })
            .catch(() => {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-danger">Failed to load returns. Please refresh.</td></tr>';
            });
    }

    document.getElementById('btnFilterApply').addEventListener('click', () => loadReturns(1));
    document.getElementById('filterChannel').addEventListener('change', () => loadReturns(1));
    document.getElementById('filterStatus').addEventListener('change', () => loadReturns(1));
    document.getElementById('filterSearch').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') loadReturns(1);
    });
    document.getElementById('btnFilterReset').addEventListener('click', () => {
        document.getElementById('filterChannel').value = 'all';
        document.getElementById('filterStatus').value = 'all';
        document.getElementById('filterSearch').value = '';
        loadReturns(1);
    });

    loadReturns(1);
});
</script>
@endsection
