<style>
    .ncm-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1050;
        align-items: center;
        justify-content: center;
    }

    .ncm-modal-box {
        background: #fff;
        border-radius: 12px;
        width: 100%;
        max-width: 760px;
        max-height: 88vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .18), 0 4px 16px rgba(0, 0, 0, .10);
        font-family: 'Inter', 'Segoe UI', sans-serif;
        font-size: 13.5px;
        color: #1a1a2e;
        margin: 16px;
    }

    .ncm-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 20px 26px 16px;
        border-bottom: 1px solid #f0f0f0;
        flex: 0 0 auto;
    }

    .ncm-title {
        font-size: 17px;
        font-weight: 700;
        color: #111827;
        line-height: 1.4;
        margin: 0;
        padding-right: 20px;
    }

    .ncm-close {
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 18px;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
        flex-shrink: 0;
        line-height: 1;
        transition: color .12s;
    }

    .ncm-close:hover {
        color: #374151;
    }

    .ncm-body {
        padding: 20px 26px;
        flex: 1 1 auto;
        overflow-y: auto;
        min-height: 0;
        line-height: 1.6;
        color: #374151;
    }

    .ncm-body p:last-child {
        margin-bottom: 0;
    }

    .ncm-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 26px 20px;
        border-top: 1px solid #f0f0f0;
        flex-wrap: wrap;
        flex: 0 0 auto;
    }

    .ncm-footer-left {
        margin-right: auto;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ncm-btn-cancel {
        background: #e5e7eb;
        border: none;
        border-radius: 7px;
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 9px 20px;
        cursor: pointer;
        transition: background .12s;
    }

    .ncm-btn-cancel:hover {
        background: #d1d5db;
    }

    .ncm-btn-unread {
        background: none;
        border: 1.5px solid #d1d5db;
        border-radius: 7px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 8px 16px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background .12s, color .12s;
    }

    .ncm-btn-unread:hover {
        background: #f3f4f6;
        color: #374151;
    }

    .ncm-btn-delete {
        background: none;
        border: 1.5px solid #fecaca;
        border-radius: 7px;
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 8px 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background .12s, color .12s;
    }

    .ncm-btn-delete:hover {
        background: #fef2f2;
    }

    .ncm-btn-reject {
        background: #dc2626;
        border: none;
        border-radius: 7px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 9px 20px;
        cursor: pointer;
        transition: background .12s;
    }

    .ncm-btn-reject:hover {
        background: #b91c1c;
    }

    .ncm-btn-confirm,
    .ncm-btn-action {
        background: #0d9488;
        border: none;
        border-radius: 7px;
        color: #fff !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 9px 20px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
        transition: background .12s;
    }

    .ncm-btn-confirm:hover,
    .ncm-btn-action:hover {
        background: #0f766e;
    }

    .ncm-meta-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 26px;
        background: #f9fafb;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        color: #6b7280;
    }

    .ncm-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef2f7;
        color: #374151;
        border-radius: 999px;
        padding: 3px 10px;
        font-weight: 600;
        font-size: 11.5px;
    }

    .ncm-sub-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 1060;
        align-items: center;
        justify-content: center;
    }
</style>

{{-- ══ MAIN NOTIFICATION MODAL ══ --}}
<div id="ncmBackdrop" class="ncm-backdrop">
    <div class="ncm-modal-box">
        <div class="ncm-header">
            <h2 id="ncmTitle" class="ncm-title"></h2>
            <button type="button" id="ncmClose" class="ncm-close" onclick="closeNcm()" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="ncmMetaBar" class="ncm-meta-bar" style="display:none;"></div>

        <div id="ncmBody" class="ncm-body"></div>

        <div id="ncmFooter"></div>
    </div>
</div>

{{-- ══ OPTIONAL CONFIRM DIALOG (when template defines confirm_route) ══ --}}
<div id="ncmConfirmDialog" class="ncm-sub-backdrop">
    <div style="background:#fff; border-radius:12px; width:100%; max-width:520px; box-shadow:0 16px 48px rgba(0,0,0,.18); font-family:'Inter','Segoe UI',sans-serif; margin:16px; overflow:hidden;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; padding:20px 26px 16px; border-bottom:1px solid #f0f0f0;">
            <h3 style="font-size:16px; font-weight:700; color:#111827; margin:0;">Confirmation Required</h3>
            <button type="button" onclick="closeNcmConfirmDialog()" style="background:none; border:none; color:#9ca3af; font-size:17px; cursor:pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div style="padding:20px 26px 16px;">
            <label style="display:block; font-size:13px; color:#374151; margin-bottom:10px;">
                Please type <strong>"CONFIRM"</strong> to proceed.
            </label>
            <input type="text" id="ncmConfirmInput" autocomplete="off"
                style="width:100%; border:1px solid #d1d5db; border-radius:8px; padding:10px 14px; font-size:13px; color:#1a1a2e; box-sizing:border-box; outline:none;"
                placeholder='Type "CONFIRM" here'>
        </div>
        <div style="display:flex; align-items:center; justify-content:flex-end; gap:10px; padding:12px 26px 20px;">
            <button type="button" onclick="closeNcmConfirmDialog()" class="ncm-btn-cancel">CANCEL</button>
            <button type="button" id="ncmConfirmSubmit" disabled onclick="submitNcmConfirm()" class="ncm-btn-confirm" style="opacity:0.5; cursor:not-allowed;">
                <i class="far fa-check-square"></i> CONFIRM
            </button>
        </div>
    </div>
</div>

{{-- ══ OPTIONAL REJECT DIALOG (when template defines reject_route) ══ --}}
<div id="ncmRejectDialog" class="ncm-sub-backdrop">
    <div style="background:#fff; border-radius:12px; width:100%; max-width:540px; box-shadow:0 16px 48px rgba(0,0,0,.18); font-family:'Inter','Segoe UI',sans-serif; margin:16px; overflow:hidden;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; padding:20px 26px 16px; border-bottom:1px solid #f0f0f0;">
            <h3 style="font-size:16px; font-weight:700; color:#111827; margin:0;">Rejection Reason</h3>
            <button type="button" onclick="closeNcmRejectDialog()" style="background:none; border:none; color:#9ca3af; font-size:17px; cursor:pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div style="padding:20px 26px 12px;">
            <label style="display:block; font-size:13px; color:#374151; margin-bottom:8px;">
                Please enter the reason for rejection
            </label>
            <textarea id="ncmRejectReason" placeholder="Type the rejection reason here..."
                style="width:100%; min-height:130px; border:1px solid #d1d5db; border-radius:8px; padding:12px 14px; font-size:13px; color:#1a1a2e; resize:vertical; box-sizing:border-box; outline:none;"></textarea>
        </div>
        <div style="display:flex; align-items:center; justify-content:flex-end; gap:10px; padding:14px 26px 20px;">
            <button type="button" onclick="closeNcmRejectDialog()" class="ncm-btn-cancel">CANCEL</button>
            <button type="button" id="ncmRejectSubmit" onclick="submitNcmReject()" class="ncm-btn-reject">REJECT</button>
        </div>
    </div>
</div>

<script>
    let currentNotifId = null;
    let currentOrderId = null;
    let currentInventoryOrderId = null;
    let currentTargetField = null;
    let confirmRoute = '';
    let rejectRoute = '';
    let isSubmittingAction = false;

    window.closeNcm = function() {
        document.getElementById('ncmBackdrop').style.display = 'none';
        document.body.style.overflow = '';
    };

    document.getElementById('ncmBackdrop').addEventListener('click', function(e) {
        if (e.target === this) closeNcm();
    });

    window.openNcmConfirmDialog = function() {
        const input = document.getElementById('ncmConfirmInput');
        const btn = document.getElementById('ncmConfirmSubmit');
        input.value = '';
        btn.disabled = true;
        btn.style.opacity = '0.5';
        btn.style.cursor = 'not-allowed';
        document.getElementById('ncmConfirmDialog').style.display = 'flex';
    };

    window.closeNcmConfirmDialog = function() {
        document.getElementById('ncmConfirmDialog').style.display = 'none';
    };

    document.getElementById('ncmConfirmInput').addEventListener('input', function() {
        const btn = document.getElementById('ncmConfirmSubmit');
        const isMatch = this.value.trim().toUpperCase() === 'CONFIRM';
        btn.disabled = !isMatch;
        btn.style.opacity = isMatch ? '1' : '0.5';
        btn.style.cursor = isMatch ? 'pointer' : 'not-allowed';
    });

    document.getElementById('ncmConfirmDialog').addEventListener('click', function(e) {
        if (e.target === this) closeNcmConfirmDialog();
    });

    window.openNcmRejectDialog = function() {
        document.getElementById('ncmRejectReason').value = '';
        document.getElementById('ncmRejectDialog').style.display = 'flex';
    };

    window.closeNcmRejectDialog = function() {
        document.getElementById('ncmRejectDialog').style.display = 'none';
    };

    document.getElementById('ncmRejectDialog').addEventListener('click', function(e) {
        if (e.target === this) closeNcmRejectDialog();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        if (document.getElementById('ncmConfirmDialog').style.display === 'flex') {
            closeNcmConfirmDialog();
            return;
        }
        if (document.getElementById('ncmRejectDialog').style.display === 'flex') {
            closeNcmRejectDialog();
            return;
        }
        if (document.getElementById('ncmBackdrop').style.display === 'flex') {
            closeNcm();
        }
    });

    function buildDefaultNcmFooter(notification, footerData) {
        const hasConfirm = !!(footerData && footerData.confirm_route);
        const hasReject = !!(footerData && footerData.reject_route);
        const isActionPending = notification.action_status === null || notification.action_status === undefined || notification.action_status === '';

        let rightButtons = '';

        if (notification.action_url) {
            rightButtons += `<a href="${notification.action_url}" class="ncm-btn-action"><i class="fas fa-external-link-alt"></i> VIEW DETAILS</a>`;
        }

        if (hasReject && isActionPending) {
            rightButtons += `<button type="button" id="reject-btn" onclick="openNcmRejectDialog()" class="ncm-btn-reject">REJECT</button>`;
        }

        if (hasConfirm && isActionPending) {
            rightButtons += `<button type="button" id="conform-btn" onclick="openNcmConfirmDialog()" class="ncm-btn-confirm"><i class="far fa-check-square"></i> CONFIRM</button>`;
        }

        return `
            <div class="ncm-footer">
                <div class="ncm-footer-left">
                    <button type="button" onclick="closeNcm()" class="ncm-btn-cancel">CLOSE</button>
                    <button type="button" onclick="markAsUnreadFromModal()" class="ncm-btn-unread">
                        <i class="far fa-bell"></i> MARK AS UNREAD
                    </button>
                    <button type="button" onclick="deleteNotificationFromModal()" class="ncm-btn-delete" title="Delete notification">
                        <i class="far fa-trash-alt"></i> DELETE
                    </button>
                </div>
                ${rightButtons}
            </div>
        `;
    }

    window.openNewNotificationModal = function(id) {
        currentNotifId = id;

        const el = document.getElementById('ncmBackdrop');
        el.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        document.getElementById('ncmTitle').textContent = 'Loading...';
        document.getElementById('ncmMetaBar').style.display = 'none';
        document.getElementById('ncmMetaBar').innerHTML = '';
        document.getElementById('ncmBody').innerHTML = '<div style="padding:30px;text-align:center;color:#9ca3af;"><i class="fas fa-spinner fa-spin fa-lg"></i></div>';
        document.getElementById('ncmFooter').innerHTML = '';

        $.ajax({
            url: "{{ url('notifications/data') }}/" + id,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (!response.status) {
                    document.getElementById('ncmTitle').textContent = 'Notification unavailable';
                    return;
                }

                const data = response.data;
                const notif = data.notification;
                const footerData = data.notification_footer || {};

                document.getElementById('ncmTitle').innerHTML = notif.modal_title || notif.notification_title || 'Notification';
                document.getElementById('ncmBody').innerHTML = notif.notification_message || '';

                const metaPills = [];
                if (notif.created_at) {
                    const dt = new Date(notif.created_at);
                    metaPills.push(`<span class="ncm-meta-pill"><i class="far fa-clock"></i> ${dt.toLocaleString()}</span>`);
                }
                if (notif.order_id) {
                    const ordNo = String(notif.order_id).padStart(4, '0');
                    metaPills.push(`<span class="ncm-meta-pill" style="background:#dcfce7;color:#15803d;"><i class="fas fa-shopping-cart"></i> Order #${ordNo}</span>`);
                }
                if (notif.inventory_order_id) {
                    const invNo = String(notif.inventory_order_id).padStart(4, '0');
                    metaPills.push(`<span class="ncm-meta-pill" style="background:#e0f2fe;color:#0369a1;"><i class="fas fa-boxes"></i> Inv Order #${invNo}</span>`);
                }
                if (metaPills.length > 0) {
                    const metaBar = document.getElementById('ncmMetaBar');
                    metaBar.innerHTML = metaPills.join('');
                    metaBar.style.display = 'flex';
                }

                const footerContainer = document.getElementById('ncmFooter');
                if (footerData.modal_footer && footerData.modal_footer.trim() !== '') {
                    footerContainer.innerHTML = footerData.modal_footer;
                    const firstChild = footerContainer.firstElementChild;
                    if (firstChild && firstChild.style.display === 'none') {
                        firstChild.style.display = 'flex';
                    }
                } else {
                    footerContainer.innerHTML = buildDefaultNcmFooter(notif, footerData);
                }

                currentTargetField = notif.target_notification_field;
                currentOrderId = notif.order_id;
                currentInventoryOrderId = notif.inventory_order_id;
                confirmRoute = footerData.confirm_route || '';
                rejectRoute = footerData.reject_route || '';

                if (notif.action_status !== null && notif.action_status !== undefined && notif.action_status !== '') {
                    const rejectBtn = document.getElementById('reject-btn');
                    const confirmBtn = document.getElementById('conform-btn');
                    if (rejectBtn) rejectBtn.style.display = 'none';
                    if (confirmBtn) confirmBtn.style.display = 'none';
                }

                if (Number(notif.is_read) === 0) {
                    markNotificationReadSilent(id);
                }
            },
            error: function() {
                document.getElementById('ncmTitle').textContent = 'Failed to load notification';
                document.getElementById('ncmBody').innerHTML = '<p style="color:#dc2626;">Could not retrieve notification details. Please try again.</p>';
            }
        });
    };

    window.markNotificationReadSilent = function(id) {
        $.ajax({
            url: "{{ route('notifications.mark_read') }}",
            type: 'POST',
            data: {
                ids: [id],
                _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function() {
                refreshNotificationTables();
                if (typeof window.refreshUnreadNotificationCount === 'function') {
                    window.refreshUnreadNotificationCount();
                }
            }
        });
    };

    window.markAsUnread = window.markAsUnreadFromModal = function() {
        if (!currentNotifId) return;

        $.ajax({
            url: "{{ route('notifications.mark_unread') }}",
            type: 'POST',
            data: {
                ids: [currentNotifId],
                _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function() {
                closeNcm();
                refreshNotificationTables();
                if (typeof window.refreshUnreadNotificationCount === 'function') {
                    window.refreshUnreadNotificationCount();
                }
                if (typeof toastr !== 'undefined') {
                    toastr.info('Notification marked as unread.');
                }
            },
            error: function() {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Failed to mark notification as unread.');
                }
            }
        });
    };

    window.deleteNotificationFromModal = function() {
        if (!currentNotifId) return;

        Swal.fire({
            title: 'Delete notification?',
            text: 'This notification will be removed from your inbox.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#B3B3B3',
            confirmButtonText: 'Yes, delete it'
        }).then(function(result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: "{{ url('notifications') }}/" + currentNotifId,
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function() {
                    closeNcm();
                    refreshNotificationTables();
                    if (typeof window.refreshUnreadNotificationCount === 'function') {
                        window.refreshUnreadNotificationCount();
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Notification deleted.');
                    }
                },
                error: function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Failed to delete notification.');
                    }
                }
            });
        });
    };

    window.submitNcmConfirm = function() {
        if (isSubmittingAction || !confirmRoute) return;
        isSubmittingAction = true;

        const btn = document.getElementById('ncmConfirmSubmit');
        btn.disabled = true;

        $.ajax({
            url: confirmRoute,
            type: 'POST',
            data: {
                order_id: currentOrderId,
                inventory_order_id: currentInventoryOrderId,
                notification_id: currentNotifId,
                confirm_text: 'CONFIRM',
                target_field: currentTargetField,
                _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function() {
                isSubmittingAction = false;
                closeNcmConfirmDialog();
                closeNcm();
                refreshNotificationTables();
                if (typeof toastr !== 'undefined') {
                    toastr.success('Action confirmed successfully.');
                }
            },
            error: function(xhr) {
                isSubmittingAction = false;
                btn.disabled = false;
                const msg = xhr.responseJSON?.message || 'Failed to confirm. Please try again.';
                if (typeof toastr !== 'undefined') toastr.error(msg);
                else alert(msg);
            }
        });
    };

    window.submitNcmReject = function() {
        if (isSubmittingAction || !rejectRoute) return;

        const reason = document.getElementById('ncmRejectReason').value.trim();
        if (!reason) {
            document.getElementById('ncmRejectReason').focus();
            return;
        }

        isSubmittingAction = true;
        const btn = document.getElementById('ncmRejectSubmit');
        if (btn) btn.disabled = true;

        $.ajax({
            url: rejectRoute,
            type: 'POST',
            data: {
                order_id: currentOrderId,
                inventory_order_id: currentInventoryOrderId,
                notification_id: currentNotifId,
                reject_reason: reason,
                target_field: currentTargetField,
                _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function() {
                isSubmittingAction = false;
                if (btn) btn.disabled = false;
                closeNcmRejectDialog();
                closeNcm();
                refreshNotificationTables();
                if (typeof toastr !== 'undefined') {
                    toastr.success('Rejection submitted successfully.');
                }
            },
            error: function(xhr) {
                isSubmittingAction = false;
                if (btn) btn.disabled = false;
                const msg = xhr.responseJSON?.message || 'Failed to submit rejection.';
                if (typeof toastr !== 'undefined') toastr.error(msg);
                else alert(msg);
            }
        });
    };

    function refreshNotificationTables() {
        if (typeof tabLoaded !== 'undefined' && typeof loadTab === 'function') {
            Object.keys(tabLoaded).forEach(function(tab) {
                if (tabLoaded[tab]) {
                    loadTab(tab);
                }
            });
        }
        if (typeof loadInitialCounts === 'function') {
            loadInitialCounts();
        }
    }
</script>
