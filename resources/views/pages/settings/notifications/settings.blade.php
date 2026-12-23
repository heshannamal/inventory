@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Notification Configuration</span>
    </div>
@endsection

@section('content')
    <!-- Quill CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <style>
        .main_filter_card {
            padding: 12px;
            border-radius: 6px;
            border: unset;
            background: #fff;
        }

        .font_13_gray {
            color: #5C656D;
            font-size: 13px;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 7px 14px;
            box-shadow: 0px 3px 12px 0px #196F6F29;
            border-radius: 6px;
            color: #FFFFFF;
            border: unset;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s;
        }

        .green_button:hover {
            background-color: #3cc4a5;
        }

        .ns-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid #D6D8DA;
        }

        .ns-toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ns-search-input {
            height: 36px;
            padding: 4px 12px 4px 34px;
            font-size: 13px;
            border: 1px solid #d9dce0;
            border-radius: 6px;
            background: #f9fafb;
            outline: none;
            min-width: 240px;
        }

        .ns-search-input:focus {
            border-color: #47D6B6;
            background: #fff;
        }

        .ns-search-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .ns-search-wrap i {
            position: absolute;
            left: 11px;
            color: #9ca3af;
            font-size: 12px;
        }

        .table_header_text {
            border: unset;
            background-color: #333F48 !important;
            color: white !important;
            font-size: 11.5px;
            font-weight: 500;
            white-space: nowrap;
            padding: 10px 12px !important;
        }

        .table_body_text_2 {
            color: #14191D !important;
            font-size: 12.5px;
            font-weight: 400;
            border-bottom: 1px solid #eceff2 !important;
            vertical-align: middle !important;
            padding: 9px 12px !important;
        }

        .ns-link-blue {
            color: #3a82ad;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }

        .ns-link-blue:hover {
            color: #26648a;
            text-decoration: underline;
        }

        .ns-td-action {
            white-space: nowrap;
            text-align: center;
        }

        /* ── Notification Users Modal (Encore-Cloud UX) ── */
        #EditTemplateusersModal .modal-dialog {
            max-width: 780px;
        }

        #EditTemplateusersModal .modal-content {
            border: 0;
            border-radius: 10px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.18);
            overflow: hidden;
        }

        #EditTemplateusersModal .modal-body {
            max-height: calc(100vh - 210px);
            overflow-y: auto;
            padding: 16px 20px;
        }

        .notification-user-card {
            margin-bottom: 14px !important;
            overflow: hidden;
            border: 1px solid #e4e7eb !important;
            border-radius: 7px !important;
            background: #fff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }

        .notification-user-card .card-header {
            min-height: 44px;
            padding: 8px 14px;
            background: #fff;
            border-bottom: 0;
        }

        .notification-user-card .card-header strong {
            color: #111;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .notification-user-card .card-header label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #374151;
            font-size: 12.5px;
            margin-bottom: 0;
            cursor: pointer;
        }

        .notification-user-card .card-body {
            padding: 12px 16px;
            border-top: 1px solid #edf0f2;
            background: #fff;
        }

        .all-selected-users-card {
            border-color: #c7d9f8 !important;
        }

        .all-selected-users-card .card-header {
            background: #edf3ff;
        }

        .selected-recipient-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background: #304b82;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .ns-role-count {
            display: none;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: #e5e7eb;
            color: #1f2937;
            font-size: 11px;
            font-weight: 600;
        }

        .ns-role-count.ns-has-count {
            display: inline-flex;
        }

        .toggle-notification-card {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            margin-left: 8px;
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            color: #111 !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none !important;
            cursor: pointer;
        }

        #allSelectedUsersContainer {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 10px;
        }

        .selected-user-row {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 36px;
            padding: 6px 10px;
            border: 1px solid #e6ebf2;
            border-radius: 6px;
            background: #fff;
        }

        .selected-user-name {
            margin: 0;
            color: #111;
            font-size: 13px;
            cursor: pointer;
        }

        .selected-users-empty {
            grid-column: 1 / -1;
            padding: 4px 0;
            color: #6c757d;
            font-size: 13px;
        }

        .ns-form-modal .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .ns-form-modal .form-control,
        .ns-form-modal .form-select {
            font-size: 13px;
        }

        .ns-form-modal .ql-toolbar.ql-snow {
            border-radius: 6px 6px 0 0;
        }

        .ns-form-modal .ql-container.ql-snow {
            border-radius: 0 0 6px 6px;
            font-size: 13px;
        }

        @media (max-width: 767.98px) {
            #allSelectedUsersContainer {
                grid-template-columns: 1fr;
            }
            .ns-search-input {
                min-width: 100%;
                width: 100%;
            }
            .ns-toolbar-right {
                width: 100%;
            }
        }

        .modal-footer {
                justify-content: end !important;
            }
            .input-group > .input-group-append {
            display: flex;
        }

        .input-group > .input-group-append > .btn-info-copy {
            height: 100%;
            min-width: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
        }
        .view_template {
            color: #3a82ad !important;
            background-color: transparent;
            border-color: #3a82ad;
            padding: 2px 6px;
            font-size: 12px;
        }
        .view_template:hover {
            color: #ffffff !important;
            background-color: #3a82ad;
        }
        .edit_template {
            color: #0dcaf0 !important;
            background-color: transparent;
            padding: 2px 6px;
            font-size: 12px;
        }
        .delete_template {
            color: #dc3545 !important;
            background-color: transparent;
            padding: 2px 6px;
            font-size: 12px;
        }
        .table_header_text {
            white-space: nowrap;
        }
        .table_body_text_2 {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            /* max-width: 200px; */
        }

        /* Action / status columns wala ellipsis one na */
        .table_body_text_2.td-action {
            max-width: none;
            overflow: visible;
        }
        .ns-toolbar {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    gap: 16px;
}

/* wrapper eka ain karala, athule children toolbar grid ekatama join karanawa */
.ns-toolbar-right {
    display: contents;
}

/* 1st: total count (left) */
.ns-toolbar > div:first-child {
    grid-column: 1;
    justify-self: start;
}

/* 2nd: search bar (center) */
.ns-search-wrap {
    grid-column: 2;
    justify-self: center;
    width: 320px;
    max-width: 100%;
}

/* 3rd: add button (right) */
.ns-toolbar-right > button {
    grid-column: 3;
    justify-self: end;
}

        /* ── View Notification Template Modal ── */
        #ViewTemplateModal .modal-dialog {
            max-width: 860px;
        }
        #ViewTemplateModal .modal-content {
            border-radius: 10px;
            border: 0;
            overflow: hidden;
        }
        .ns-view-meta {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 14px;
            font-size: 12.5px;
        }
        .ns-view-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 8px 16px;
        }
        .ns-view-meta-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            display: block;
        }
        .ns-view-meta-value {
            color: #0f172a;
            font-weight: 500;
            word-break: break-word;
        }
        .ns-view-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 7px;
            gap: 4px;
            margin-bottom: 14px;
        }
        .ns-view-tab {
            border: 0;
            background: transparent;
            color: #475569;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .ns-view-tab.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .ns-preview-section-title {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .ns-inbox-preview-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #0d9488;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .ns-inbox-preview-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e6f7f5;
            color: #0d9488;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }
        .ns-modal-mock {
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }
        .ns-modal-mock-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 22px;
            border-bottom: 1px solid #f0f0f0;
        }
        .ns-modal-mock-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        .ns-modal-mock-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 9px 22px;
            background: #f9fafb;
            border-bottom: 1px solid #f0f0f0;
            font-size: 11.5px;
            color: #6b7280;
        }
        .ns-modal-mock-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eef2f7;
            color: #374151;
            border-radius: 999px;
            padding: 3px 10px;
            font-weight: 600;
        }
        .ns-modal-mock-body {
            padding: 18px 22px;
            font-size: 13.5px;
            line-height: 1.6;
            color: #374151;
            min-height: 80px;
        }
        .ns-modal-mock-body p:last-child {
            margin-bottom: 0;
        }
        .ns-modal-mock-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
            padding: 12px 22px 16px;
            border-top: 1px solid #f0f0f0;
            background: #fcfcfd;
        }
        .ns-mock-btn {
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.4px;
            padding: 7px 14px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            pointer-events: none;
        }
        .ns-source-box {
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            font-family: Consolas, Monaco, 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.5;
            max-height: 260px;
            overflow: auto;
            white-space: pre-wrap;
            word-break: break-word;
            margin: 0;
        }

        /* ===== Notification Configuration  ===== */
        .ns-card { display: flex; flex-direction: column; min-height: calc(100vh - 150px); }
        .ns-toolbar { border-bottom-color: #ECEDEE !important; }
        .ns-search-wrap .ns-search-input { border: 0 !important; border-bottom: 1px solid #D6D8DA !important; border-radius: 0 !important; background: none !important; box-shadow: none !important; }
        .ns-search-wrap .ns-search-input:focus { border-bottom-color: #47D6B6 !important; }
        .rp-table thead th { white-space: nowrap; vertical-align: middle; }
        .rp-table td { white-space: nowrap; }
        .rp-table tbody tr:hover { background: #FAFBFB; }
        body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
        body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
        .ns-key { display: inline-block; padding: 2px 10px; font-size: 11px; color: #5C656D; background: #F4F5F6; border: 1px solid #ECEDEE; border-radius: 12px; white-space: nowrap; }
        .ns-users { display: inline-flex; align-items: center; gap: 5px; color: #8A9198; cursor: pointer; font-size: 12px; }
        .ns-users:hover { color: #14191D; }
        .ns-actions { display: inline-flex; align-items: center; }
        .ns-actions .btn { padding: 0 6px !important; margin: 0 !important; line-height: 1; background: none !important; border: 0 !important; box-shadow: none !important; }
        .ns-actions > * + * { border-left: 1px solid #E1E3E5 !important; }
        .ns-actions .view_template, .ns-actions .edit_template { color: #8A9198 !important; }
        .ns-actions .view_template:hover, .ns-actions .edit_template:hover { color: #14191D !important; }
        .ns-actions .delete_template { color: #E5484D !important; }
        .rp-footer { margin-top: auto; padding-top: 14px; }
        .rp-showing { font-size: 12px; color: #8A9198; }
    </style>

@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

    <div class="col-lg-12" style="">
        <div class="card main_filter_card ns-card">
            <div class="ns-toolbar">
                <div>
                    <span class="font_13_gray"><strong id="templatesTotalCount">0</strong> Total Notification Templates</span>
                </div>
                <div class="ns-toolbar-right">
                    <div class="ns-search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="search" id="templateSearchInput" class="ns-search-input" placeholder="Search by name, key or controller" autocomplete="off">
                    </div>
                    @can('create notification templates')
                        <button type="button" class="green_button" id="openAddTemplateModalBtn">
                            <i class="fa fa-plus" aria-hidden="true"></i>&nbsp; Add Template
                        </button>
                    @endcan
                </div>
            </div>

            <div style="padding: 16px 4px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center mb-0 rp-table" id="notification_templates_table" style="min-width: 100%;">
                    <thead>
                        <tr>
                            <th class="table_header_text text-center">Status</th>
                            <th class="table_header_text">Name</th>
                            <th class="table_header_text text-center">View Users</th>
                            <th class="table_header_text">Key</th>
                            <th class="table_header_text">Function Name</th>
                            <th class="table_header_text">Controller</th>
                            <th class="table_header_text">Title</th>
                            <th class="table_header_text">Modal Title</th>
                            <th class="table_header_text">Notification Body</th>
                            <th class="table_header_text">Description</th>
                            <th class="table_header_text ns-td-action text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="notification_templates_tbody">
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">
                                <i class="fas fa-spinner fa-spin me-2"></i> Loading notification templates...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="rp-footer">
                <span class="rp-showing" id="templates_showing"></span>
            </div>
        </div>
    </div>

    {{-- ══ ADD TEMPLATE MODAL ══ --}}
    <div class="modal fade ns-form-modal" id="AddTemplateModal" tabindex="-1" aria-labelledby="addTemplateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTemplateModalLabel" style="font-size: 16px; font-weight: 600;">New Notification Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal('AddTemplateModal')"></button>
                </div>
                <form id="addTemplateForm" action="{{ route('notification_templates.store') }}" method="POST">
                    @csrf
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="template_key" class="form-label">Notification Key <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="template_key" id="template_key" placeholder="e.g. key_new_order_placed" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Notification Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="e.g. New Order Placed" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="function_name" class="form-label">Function Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="function_name" id="function_name" placeholder="e.g. storeOrder" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="controller" class="form-label">Controller <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="controller" id="controller" placeholder="e.g. OrderController" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" id="title" placeholder="Supports placeholders like {order_no}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_title" class="form-label">Modal Title</label>
                                <input type="text" class="form-control" name="modal_title" id="modal_title" placeholder="Common modal header title">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="quill_editor" class="form-label">Notification Body</label>
                                <div id="quill_editor" style="height: 160px;"></div>
                                <input type="hidden" name="notification_body" id="notification_body">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="modal_footer" class="form-label">Modal Footer (Optional Custom HTML)</label>
                                <small class="form-text text-muted d-block mb-1">Leave empty to use the default Close / Mark as Unread / View Details footer.</small>
                                <textarea class="form-control" id="modal_footer" name="modal_footer" rows="4" placeholder="Optional custom modal footer HTML"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_route" class="form-label">Confirm Route (Optional)</label>
                                <input type="text" class="form-control" name="confirm_route" id="confirm_route" placeholder="Optional POST endpoint URL">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reject_route" class="form-label">Reject Route (Optional)</label>
                                <input type="text" class="form-control" name="reject_route" id="reject_route" placeholder="Optional POST endpoint URL">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" id="description" placeholder="Brief description & available placeholders">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select name="is_active" id="is_active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary text-white">Create Template</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="hideModal('AddTemplateModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ EDIT TEMPLATE MODAL ══ --}}
    <div class="modal fade ns-form-modal" id="EditTemplateModal" tabindex="-1" aria-labelledby="editTemplateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTemplateModalLabel" style="font-size: 16px; font-weight: 600;">Edit Notification Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal('EditTemplateModal')"></button>
                </div>
                <form id="editTemplateForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="id" id="edit_template_id">
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_template_key" class="form-label">Notification Key <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="template_key" id="edit_template_key" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_name" class="form-label">Notification Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_function_name" class="form-label">Function Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="function_name" id="edit_function_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_controller" class="form-label">Controller <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="controller" id="edit_controller" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" id="edit_title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_modal_title" class="form-label">Modal Title</label>
                                <input type="text" class="form-control" name="modal_title" id="edit_modal_title">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="quill_editor_edit" class="form-label">Notification Body</label>
                                <div id="quill_editor_edit" style="height: 160px;"></div>
                                <input type="hidden" name="notification_body" id="edit_notification_body">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="edit_modal_footer" class="form-label">Modal Footer (Optional Custom HTML)</label>
                                <small class="form-text text-muted d-block mb-1">Leave empty to use the default Close / Mark as Unread / View Details footer.</small>
                                <textarea class="form-control" id="edit_modal_footer" name="modal_footer" rows="4"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_confirm_route" class="form-label">Confirm Route (Optional)</label>
                                <input type="text" class="form-control" name="confirm_route" id="edit_confirm_route">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_reject_route" class="form-label">Reject Route (Optional)</label>
                                <input type="text" class="form-control" name="reject_route" id="edit_reject_route">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="edit_description" class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" id="edit_description">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_is_active" class="form-label">Status</label>
                                <select name="is_active" id="edit_is_active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="submit" class="btn btn-primary text-white">Update Template</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="hideModal('EditTemplateModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ VIEW TEMPLATE MODAL ══ --}}
    <div class="modal fade" id="ViewTemplateModal" tabindex="-1" aria-labelledby="viewTemplateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h5 class="modal-title mb-0" id="viewTemplateModalLabel" style="font-size: 16px; font-weight: 600;">View Notification Template</h5>
                        <span id="view_notif_status_badge" class="badge bg-secondary" style="font-size: 11px;">-</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal('ViewTemplateModal')"></button>
                </div>
                <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                    <div class="ns-view-meta">
                        <div class="ns-view-meta-grid">
                            <div>
                                <span class="ns-view-meta-label">Notification Key</span>
                                <span class="ns-view-meta-value"><code id="view_notif_key">-</code></span>
                            </div>
                            <div>
                                <span class="ns-view-meta-label">Controller / Function</span>
                                <span class="ns-view-meta-value" id="view_notif_handler">-</span>
                            </div>
                            <div>
                                <span class="ns-view-meta-label">Recipients</span>
                                <span class="ns-view-meta-value" id="view_notif_recipients">-</span>
                            </div>
                            <div id="view_notif_description_wrap" style="grid-column: 1 / -1; display: none;">
                                <span class="ns-view-meta-label">Description</span>
                                <span class="ns-view-meta-value text-muted" id="view_notif_description">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="ns-view-tabs">
                            <button type="button" class="ns-view-tab active" data-target="preview">
                                <i class="fas fa-eye me-1"></i> Notification Preview
                            </button>
                            <button type="button" class="ns-view-tab" data-target="source">
                                <i class="fas fa-code me-1"></i> Details &amp; HTML Source
                            </button>
                        </div>
                        <div id="nsSourceCopyWrap" style="display: none;">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="copyNotifBodySourceBtn" style="font-size: 12px;">
                                <i class="far fa-copy me-1"></i> Copy Body HTML
                            </button>
                        </div>
                    </div>

                    <div id="nsPreviewPane">
                        <div class="ns-preview-section-title">Inbox List Preview</div>
                        <div class="ns-inbox-preview-card">
                            <span class="ns-inbox-preview-icon"><i class="fas fa-bell"></i></span>
                            <div style="flex: 1; min-width: 0;">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <strong id="view_notif_inbox_title" style="font-size: 13.5px; color: #111827;">-</strong>
                                    <small class="text-muted" style="font-size: 11px; white-space: nowrap;">Just now</small>
                                </div>
                                <div id="view_notif_inbox_excerpt" class="text-muted mt-1" style="font-size: 12.5px;">-</div>
                            </div>
                        </div>

                        <div class="ns-preview-section-title">Notification Detail Modal Preview</div>
                        <div class="ns-modal-mock">
                            <div class="ns-modal-mock-header">
                                <h6 id="view_notif_modal_title" class="ns-modal-mock-title">-</h6>
                                <span class="text-muted" style="font-size: 14px;"><i class="fas fa-times"></i></span>
                            </div>
                            <div class="ns-modal-mock-meta">
                                <span class="ns-modal-mock-pill"><i class="far fa-clock"></i> Just now</span>
                                <span class="ns-modal-mock-pill" style="background:#dcfce7;color:#15803d;"><i class="fas fa-bell"></i> Sample Preview</span>
                            </div>
                            <div id="view_notif_modal_body" class="ns-modal-mock-body"></div>
                            <div id="view_notif_modal_footer"></div>
                        </div>

                        <small class="text-muted d-block mt-2" style="font-size: 11.5px;">
                            <i class="fas fa-info-circle me-1"></i> Preview rendered using sample placeholder values.
                        </small>
                    </div>

                    <div id="nsSourcePane" style="display: none;">
                        <div class="mb-3">
                            <div class="ns-preview-section-title">Raw Title</div>
                            <div class="p-2 rounded border bg-light" style="font-size: 12.5px;"><code id="view_notif_raw_title">-</code></div>
                        </div>
                        <div class="mb-3">
                            <div class="ns-preview-section-title">Raw Modal Title</div>
                            <div class="p-2 rounded border bg-light" style="font-size: 12.5px;"><code id="view_notif_raw_modal_title">-</code></div>
                        </div>
                        <div class="mb-3">
                            <div class="ns-preview-section-title">Notification Body HTML</div>
                            <pre class="ns-source-box"><code id="view_notif_raw_body"></code></pre>
                        </div>
                        <div id="view_notif_raw_footer_wrap" class="mb-3" style="display: none;">
                            <div class="ns-preview-section-title">Custom Modal Footer HTML</div>
                            <pre class="ns-source-box"><code id="view_notif_raw_footer"></code></pre>
                        </div>
                        <div id="view_notif_routes_wrap" class="row" style="display: none;">
                            <div class="col-md-6 mb-2">
                                <div class="ns-preview-section-title">Confirm Route</div>
                                <div class="p-2 rounded border bg-light" style="font-size: 12px;"><code id="view_notif_confirm_route">-</code></div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="ns-preview-section-title">Reject Route</div>
                                <div class="p-2 rounded border bg-light" style="font-size: 12px;"><code id="view_notif_reject_route">-</code></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @can('edit notification templates')
                        <button type="button" class="btn btn-info text-white btn-sm" id="viewNotifOpenEditBtn" data-id="">
                            <i class="fas fa-pencil-alt me-1"></i> Edit Template
                        </button>
                    @endcan
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="hideModal('ViewTemplateModal')">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ EDIT TEMPLATE USERS MODAL ══ --}}
    <div class="modal fade" id="EditTemplateusersModal" tabindex="-1" aria-labelledby="editNotificationUsersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editNotificationUsersModalLabel" style="font-size: 16px; font-weight: 600;">Edit Notification Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="hideModal('EditTemplateusersModal')"></button>
                </div>
                <form action="{{ route('notification_templates.toggle_users') }}" method="POST" id="editNotificationUsersForm">
                    @csrf
                    <div class="modal-body">
                        <div id="notificationUsersContainer"></div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        @can('edit notification templates')
                            <button type="submit" class="btn btn-primary text-white">Update Users</button>
                        @endcan
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="hideModal('EditTemplateusersModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quill JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script>
        function showModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            $('#' + id).modal('show');
        }

        function hideModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            if (window.bootstrap && bootstrap.Modal) {
                const inst = bootstrap.Modal.getInstance(el);
                if (inst) inst.hide();
            } else {
                $('#' + id).modal('hide');
            }
        }

        $(document).ready(function() {
            const canEdit = {{ auth()->user()->can('edit notification templates') ? 'true' : 'false' }};
            const canDelete = {{ auth()->user()->can('delete notification templates') ? 'true' : 'false' }};
            let allTemplates = [];

            const quillCreate = new Quill('#quill_editor', { theme: 'snow' });
            const quillEdit = new Quill('#quill_editor_edit', { theme: 'snow' });

            $('#openAddTemplateModalBtn').on('click', function() {
                $('#addTemplateForm')[0].reset();
                quillCreate.setContents([]);
                showModal('AddTemplateModal');
            });

            document.getElementById('addTemplateForm').addEventListener('submit', function() {
                document.getElementById('notification_body').value = quillCreate.root.innerHTML;
                $(".main-loading").fadeIn();
            });

            document.getElementById('editTemplateForm').addEventListener('submit', function() {
                document.getElementById('edit_notification_body').value = quillEdit.root.innerHTML;
                $(".main-loading").fadeIn();
            });

            document.getElementById('editNotificationUsersForm').addEventListener('submit', function() {
                $(".main-loading").fadeIn();
            });

            function escapeHtml(value) {
                return $('<div>').text(value == null ? '' : String(value)).html();
            }

            function stripAndLimit(html, maxLen = 40) {
                const text = $('<div>').html(html || '').text().trim();
                if (!text) return '-';
                return text.length > maxLen ? text.substring(0, maxLen) + '...' : text;
            }

            function fetchTemplates() {
                $.ajax({
                    url: "{{ route('notification_templates.table_data') }}",
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        $(".main-loading").fadeIn();
                    },
                    success: function(response) {
                        allTemplates = response.templates || [];
                        renderTemplatesTable(allTemplates);
                        $(".main-loading").fadeOut();
                    },
                    error: function() {
                        $(".main-loading").fadeOut();
                        $('#notification_templates_tbody').html('<tr><td colspan="11" class="text-center text-danger py-4">Failed to load templates.</td></tr>');
                    }
                });
            }

            function renderTemplatesTable(templates) {
                const tbody = $('#notification_templates_tbody');
                $('#templatesTotalCount').text(templates.length);
                const total = (typeof allTemplates !== 'undefined' && allTemplates) ? allTemplates.length : templates.length;
                $('#templates_showing').text(templates.length === total
                    ? 'Showing ' + (total ? 1 : 0) + ' - ' + total + ' of ' + total + ' results'
                    : 'Showing ' + templates.length + ' of ' + total + ' results');

                if (!templates.length) {
                    tbody.html('<tr><td colspan="11" class="text-center text-muted py-4">No notification templates found.</td></tr>');
                    return;
                }

                let html = '';
                templates.forEach(function(tpl) {
                    const checked = Number(tpl.is_active) === 1 ? 'checked' : '';
                    const usersCount = tpl.users_count || 0;
                    const bodyPreview = stripAndLimit(tpl.notification_body, 38);
                    const descPreview = stripAndLimit(tpl.description, 38);
                    const titlePreview = stripAndLimit(tpl.title, 34);
                    const modalTitlePreview = stripAndLimit(tpl.modal_title, 30);

                    let actionsCol = `<td class="table_body_text_2 ns-td-action text-center"><span class="ns-actions">`;
                    actionsCol += `<button type="button" class="btn btn-sm btn-primary view_template me-1" data-id="${tpl.id}" title="View Template"><i class="fas fa-eye"></i></button>`;
                    if (canEdit) {
                        actionsCol += `<button type="button" class="btn btn-sm btn-info text-white edit_template me-1" data-id="${tpl.id}" title="Edit"><i class="fas fa-pencil-alt"></i></button>`;
                    }
                    if (canDelete) {
                        actionsCol += `<button type="button" class="btn btn-sm btn-danger delete_template" data-id="${tpl.id}" title="Delete"><i class="fas fa-trash-alt"></i></button>`;
                    }
                    actionsCol += `</span></td>`;

                    html += `
                        <tr>
                            <td class="table_body_text_2 text-center">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="${tpl.id}" ${checked} ${canEdit ? '' : 'disabled'} />
                            </td>
                            <td class="table_body_text_2" style="font-weight:600;">${escapeHtml(tpl.name)}</td>
                            <td class="table_body_text_2 text-center">
                                <span class="ns-users view_users" data-id="${tpl.id}" title="View users (${usersCount})">
                                    <i class="fa-solid fa-users"></i>
                                    <span>${usersCount}</span>
                                </span>
                            </td>
                            <td class="table_body_text_2"><span class="ns-key">${escapeHtml(tpl.template_key)}</span></td>
                            <td class="table_body_text_2">${escapeHtml(tpl.function_name)}</td>
                            <td class="table_body_text_2">${escapeHtml(tpl.controller)}</td>
                            <td class="table_body_text_2" title="${escapeHtml(tpl.title)}">${escapeHtml(titlePreview)}</td>
                            <td class="table_body_text_2" title="${escapeHtml(tpl.modal_title)}">${escapeHtml(modalTitlePreview)}</td>
                            <td class="table_body_text_2" title="${escapeHtml($('<div>').html(tpl.notification_body || '').text().trim())}">${escapeHtml(bodyPreview)}</td>
                            <td class="table_body_text_2" title="${escapeHtml(tpl.description)}">${escapeHtml(descPreview)}</td>
                            ${actionsCol}
                        </tr>
                    `;
                });

                tbody.html(html);
            }

            // Live search filter
            $('#templateSearchInput').on('input', function() {
                const q = $(this).val().trim().toLowerCase();
                if (!q) {
                    renderTemplatesTable(allTemplates);
                    return;
                }
                const filtered = allTemplates.filter(function(tpl) {
                    return String(tpl.name || '').toLowerCase().includes(q)
                        || String(tpl.template_key || '').toLowerCase().includes(q)
                        || String(tpl.controller || '').toLowerCase().includes(q)
                        || String(tpl.function_name || '').toLowerCase().includes(q)
                        || String(tpl.title || '').toLowerCase().includes(q);
                });
                renderTemplatesTable(filtered);
            });

            // Status toggle
            $(document).on('change', '.changeStatus', function() {
                const $el = $(this);
                const templateId = $el.data('id');
                const isChecked = $el.is(':checked') ? 1 : 0;

                $.ajax({
                    url: "{{ route('notification_templates.change_status') }}",
                    method: 'POST',
                    data: {
                        id: templateId,
                        status: isChecked,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        const target = allTemplates.find(t => Number(t.id) === Number(templateId));
                        if (target) target.is_active = isChecked;
                        toastr.success(response.message || 'Status updated successfully!', 'Success!');
                    },
                    error: function(xhr) {
                        $el.prop('checked', !isChecked);
                        toastr.error(xhr.responseJSON?.message || 'Failed to update status.', 'Error!');
                    }
                });
            });

            // View template preview
            $(document).on('click', '.view_template', function() {
                const templateId = $(this).data('id');

                $.ajax({
                    url: "{{ url('notifications/settings/templates') }}/" + templateId + "/preview",
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        $(".main-loading").fadeIn();
                    },
                    success: function(response) {
                        $(".main-loading").fadeOut();
                        if (response.status !== 'success' || !response.data) {
                            toastr.error(response.message || 'Failed to load template preview.', 'Error!');
                            return;
                        }

                        const data = response.data;
                        $('#viewTemplateModalLabel').text(data.name || 'View Notification Template');

                        const isActive = Number(data.is_active) === 1;
                        $('#view_notif_status_badge')
                            .text(isActive ? 'Active' : 'Inactive')
                            .removeClass('bg-success bg-secondary')
                            .addClass(isActive ? 'bg-success' : 'bg-secondary');

                        $('#view_notif_key').text(data.template_key || '-');
                        $('#view_notif_handler').text((data.controller || '-') + ' @ ' + (data.function_name || '-'));

                        const recipientParts = [`${data.users_count || 0} Assigned User(s)`];
                        if (Number(data.notify_inventory_users) === 1) recipientParts.push('Inventory Users');
                        if (Number(data.notify_order_user) === 1) recipientParts.push('Order/Action Staff');
                        $('#view_notif_recipients').text(recipientParts.join(' • '));

                        if (data.description) {
                            $('#view_notif_description').text(data.description);
                            $('#view_notif_description_wrap').show();
                        } else {
                            $('#view_notif_description_wrap').hide();
                        }

                        // Inbox preview
                        $('#view_notif_inbox_title').text(data.rendered_title || data.title || 'Notification');
                        const plainBody = $('<div>').html(data.rendered_body || data.notification_body || '').text().trim();
                        $('#view_notif_inbox_excerpt').text(plainBody ? (plainBody.length > 140 ? plainBody.substring(0, 140) + '...' : plainBody) : 'No notification body configured.');

                        // Modal preview
                        $('#view_notif_modal_title').text(data.rendered_modal_title || data.rendered_title || 'Notification');
                        $('#view_notif_modal_body').html(
                            (data.rendered_body && data.rendered_body.trim() !== '')
                                ? data.rendered_body
                                : '<p class="text-muted mb-0">No notification body defined.</p>'
                        );

                        // Footer preview
                        const footerContainer = $('#view_notif_modal_footer');
                        if (data.rendered_modal_footer && data.rendered_modal_footer.trim() !== '') {
                            footerContainer.html(`
                                <div class="px-3 pt-2" style="background:#fcfcfd; border-top:1px solid #f0f0f0;">
                                    <span class="badge bg-info text-dark" style="font-size:10px;">Custom Modal Footer</span>
                                </div>
                                <div class="p-3" style="pointer-events:none; background:#fcfcfd;">${data.rendered_modal_footer}</div>
                            `);
                        } else {
                            let rightBtns = `<span class="ns-mock-btn" style="background:#0d9488;color:#fff;"><i class="fas fa-external-link-alt"></i> VIEW DETAILS</span>`;
                            if (data.reject_route) {
                                rightBtns += `<span class="ns-mock-btn" style="background:#dc2626;color:#fff;">REJECT</span>`;
                            }
                            if (data.confirm_route) {
                                rightBtns += `<span class="ns-mock-btn" style="background:#0d9488;color:#fff;"><i class="far fa-check-square"></i> CONFIRM</span>`;
                            }
                            footerContainer.html(`
                                <div class="ns-modal-mock-footer">
                                    <div class="d-flex gap-2 flex-wrap me-auto">
                                        <span class="ns-mock-btn" style="background:#e5e7eb;color:#374151;">CLOSE</span>
                                        <span class="ns-mock-btn" style="background:none;border:1.5px solid #d1d5db;color:#6b7280;"><i class="far fa-bell"></i> MARK AS UNREAD</span>
                                        <span class="ns-mock-btn" style="background:none;border:1.5px solid #fecaca;color:#dc2626;"><i class="far fa-trash-alt"></i> DELETE</span>
                                    </div>
                                    ${rightBtns}
                                </div>
                            `);
                        }

                        // Raw / Details tab
                        $('#view_notif_raw_title').text(data.title || '-');
                        $('#view_notif_raw_modal_title').text(data.modal_title || '-');
                        $('#view_notif_raw_body').text(data.notification_body || '');

                        if (data.modal_footer && data.modal_footer.trim() !== '') {
                            $('#view_notif_raw_footer').text(data.modal_footer);
                            $('#view_notif_raw_footer_wrap').show();
                        } else {
                            $('#view_notif_raw_footer_wrap').hide();
                        }

                        if (data.confirm_route || data.reject_route) {
                            $('#view_notif_confirm_route').text(data.confirm_route || '-');
                            $('#view_notif_reject_route').text(data.reject_route || '-');
                            $('#view_notif_routes_wrap').show();
                        } else {
                            $('#view_notif_routes_wrap').hide();
                        }

                        $('#viewNotifOpenEditBtn').data('id', data.id).attr('data-id', data.id);

                        // Reset to preview tab
                        $('#ViewTemplateModal .ns-view-tab').removeClass('active');
                        $('#ViewTemplateModal .ns-view-tab[data-target="preview"]').addClass('active');
                        $('#nsPreviewPane').show();
                        $('#nsSourcePane').hide();
                        $('#nsSourceCopyWrap').hide();

                        showModal('ViewTemplateModal');
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        toastr.error(xhr.responseJSON?.message || 'Failed to load notification template preview.', 'Error!');
                    }
                });
            });

            $('#ViewTemplateModal').on('click', '.ns-view-tab', function() {
                const target = $(this).data('target');
                $('#ViewTemplateModal .ns-view-tab').removeClass('active');
                $(this).addClass('active');
                if (target === 'source') {
                    $('#nsPreviewPane').hide();
                    $('#nsSourcePane').show();
                    $('#nsSourceCopyWrap').show();
                } else {
                    $('#nsSourcePane').hide();
                    $('#nsPreviewPane').show();
                    $('#nsSourceCopyWrap').hide();
                }
            });

            $('#copyNotifBodySourceBtn').on('click', function() {
                const sourceText = $('#view_notif_raw_body').text();
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(sourceText).then(function() {
                        toastr.success('Notification body HTML copied to clipboard!', 'Copied!');
                    });
                } else {
                    const temp = $('<textarea>');
                    $('body').append(temp);
                    temp.val(sourceText).select();
                    document.execCommand('copy');
                    temp.remove();
                    toastr.success('Notification body HTML copied to clipboard!', 'Copied!');
                }
            });

            $('#viewNotifOpenEditBtn').on('click', function() {
                const templateId = $(this).data('id');
                hideModal('ViewTemplateModal');
                if (templateId) {
                    $(`.edit_template[data-id="${templateId}"]`).first().trigger('click');
                }
            });

            // Edit template
            $(document).on('click', '.edit_template', function() {
                const templateId = $(this).data('id');

                $.ajax({
                    url: "{{ url('notifications/settings/templates') }}/" + templateId + "/edit",
                    method: 'GET',
                    beforeSend: function() {
                        $(".main-loading").fadeIn();
                    },
                    success: function(data) {
                        $('#edit_template_id').val(data.id);
                        $('#edit_template_key').val(data.template_key);
                        $('#edit_name').val(data.name);
                        $('#edit_function_name').val(data.function_name);
                        $('#edit_controller').val(data.controller);
                        $('#edit_title').val(data.title);
                        $('#edit_modal_title').val(data.modal_title || '');
                        quillEdit.root.innerHTML = data.notification_body || '';
                        $('#edit_modal_footer').val(data.modal_footer || '');
                        $('#edit_confirm_route').val(data.confirm_route || '');
                        $('#edit_reject_route').val(data.reject_route || '');
                        $('#edit_description').val(data.description || '');
                        $('#edit_is_active').val(data.is_active);

                        $('#editTemplateForm').attr('action', "{{ url('notifications/settings/templates') }}/" + data.id + "/update");
                        $(".main-loading").fadeOut();
                        showModal('EditTemplateModal');
                    },
                    error: function() {
                        $(".main-loading").fadeOut();
                        toastr.error('Failed to load template details.', 'Error!');
                    }
                });
            });

            // Delete template
            $(document).on('click', '.delete_template', function() {
                const templateId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This notification template will be deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    cancelButtonColor: '#B3B3B3',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ url('notifications/settings/templates') }}/" + templateId,
                        type: 'DELETE',
                        dataType: 'json',
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        beforeSend: function() {
                            $(".main-loading").fadeIn();
                        },
                        success: function(response) {
                            $(".main-loading").fadeOut();
                            if (response.status === 'success') {
                                toastr.success(response.message, 'Success!');
                                fetchTemplates();
                            } else {
                                toastr.error(response.message || 'Failed to delete template.', 'Error!');
                            }
                        },
                        error: function(xhr) {
                            $(".main-loading").fadeOut();
                            toastr.error(xhr.responseJSON?.message || 'Failed to delete template.', 'Error!');
                        }
                    });
                });
            });

            // View & edit template users (Encore-Cloud UX)
            $(document).on('click', '.view_users', function() {
                const templateId = $(this).data('id');

                $.ajax({
                    url: "{{ url('notifications/settings/templates') }}/" + templateId + "/users",
                    method: 'GET',
                    beforeSend: function() {
                        $(".main-loading").fadeIn();
                    },
                    success: function(data) {
                        renderUsersModal(
                            data.groups || [],
                            data.selectedUsers || [],
                            data.template_id,
                            data.template || {}
                        );
                        $(".main-loading").fadeOut();
                        showModal('EditTemplateusersModal');
                    },
                    error: function() {
                        $(".main-loading").fadeOut();
                        toastr.error('Failed to load notification users.', 'Error!');
                    }
                });
            });

            function renderUsersModal(groups, selectedUsers, templateId, template) {
                const container = $('#notificationUsersContainer');
                const selectedUserIds = (selectedUsers || []).map(String);
                const templateName = String(template.name || '').trim();

                $('#editNotificationUsersModalLabel').text(
                    templateName ? `Edit Notification Users for ${templateName}` : 'Edit Notification Users'
                );

                container.empty();
                container.append(`<input type="hidden" name="template_id" value="${escapeHtml(templateId)}">`);

                // Summary card: All Selected Users and Options
                container.append(`
                    <div class="card notification-user-card all-selected-users-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>
                                <span>All Selected Users and Options</span>
                                <span id="selectedUsersCount" class="selected-recipient-count">0</span>
                            </strong>
                            <button type="button" class="toggle-notification-card" aria-expanded="true" title="Toggle section">
                                <span class="collapse-symbol">−</span>
                            </button>
                        </div>
                        <div class="card-body collapsible-card-body" id="allSelectedUsersContainer"></div>
                    </div>
                `);

                // Collapsible Role cards
                groups.forEach(function(group) {
                    const roleId = String(group.id);
                    const roleName = escapeHtml(group.name || 'Role');
                    const users = Array.isArray(group.users) ? group.users : [];

                    let cardHtml = `
                        <div class="card notification-user-card role-users-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <strong>
                                    ${roleName}
                                    <span class="ns-role-count" data-role-count="${escapeHtml(roleId)}">0</span>
                                </strong>
                                <div class="d-flex align-items-center">
                                    <label class="me-2">
                                        <input type="checkbox" class="select-group" data-role-id="${escapeHtml(roleId)}">
                                        Select All
                                    </label>
                                    <button type="button" class="toggle-notification-card" aria-expanded="false" title="Toggle section">
                                        <span class="collapse-symbol">+</span>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body collapsible-card-body" style="display:none;">
                    `;

                    if (!users.length) {
                        cardHtml += `<div class="text-muted small">No active system users in this role.</div>`;
                    } else {
                        users.forEach(function(user) {
                            const userId = String(user.id);
                            const userName = user.name || `User #${userId}`;
                            const isChecked = selectedUserIds.includes(userId) ? 'checked' : '';
                            const checkboxId = `user_${roleId}_${userId}`;

                            cardHtml += `
                                <div class="form-check mb-2">
                                    <input class="form-check-input role-user-checkbox"
                                        type="checkbox"
                                        value="${escapeHtml(userId)}"
                                        data-role-id="${escapeHtml(roleId)}"
                                        data-user-id="${escapeHtml(userId)}"
                                        data-user-name="${escapeHtml(userName)}"
                                        name="user_ids[]"
                                        id="${escapeHtml(checkboxId)}"
                                        ${isChecked}>
                                    <label class="form-check-label" for="${escapeHtml(checkboxId)}">
                                        ${escapeHtml(userName)} <small class="text-muted">(${escapeHtml(user.email || '')})</small>
                                    </label>
                                </div>
                            `;
                        });
                    }

                    cardHtml += `</div></div>`;
                    container.append(cardHtml);
                });

                // Other Options tailored to Encorecustom_ecomerce
                const notifyInventoryChecked = parseInt(template.notify_inventory_users || 0, 10) === 1 ? 'checked' : '';
                const notifyOrderUserChecked = parseInt(template.notify_order_user || 0, 10) === 1 ? 'checked' : '';

                container.append(`
                    <div class="card notification-user-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>Other Dynamic Options</strong>
                            <button type="button" class="toggle-notification-card" aria-expanded="false" title="Toggle section">
                                <span class="collapse-symbol">+</span>
                            </button>
                        </div>
                        <div class="card-body collapsible-card-body" style="display:none;">
                            <div class="form-check mb-2">
                                <input class="form-check-input notification-summary-option"
                                    type="checkbox"
                                    name="notify_inventory_users"
                                    value="1"
                                    data-summary-key="option-inventory-users"
                                    data-summary-name="Related Inventory Users"
                                    id="notifyInventoryUsers"
                                    ${notifyInventoryChecked}>
                                <label class="form-check-label" for="notifyInventoryUsers">
                                    Related Inventory Users <small class="text-muted">(Active system users assigned to the order/inventory type)</small>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input notification-summary-option"
                                    type="checkbox"
                                    name="notify_order_user"
                                    value="1"
                                    data-summary-key="option-order-user"
                                    data-summary-name="Order / Action Staff User"
                                    id="notifyOrderUser"
                                    ${notifyOrderUserChecked}>
                                <label class="form-check-label" for="notifyOrderUser">
                                    Order / Action Staff User <small class="text-muted">(System user linked to the order or action)</small>
                                </label>
                            </div>
                        </div>
                    </div>
                `);

                updateAllRoleSelectCheckboxes();
                renderAllSelectedUsers();
            }

            function updateRoleSelectCheckbox(roleId) {
                if (!roleId) return;
                const users = $(`.role-user-checkbox[data-role-id="${roleId}"]`);
                const checkedCount = users.filter(':checked').length;
                const allChecked = users.length > 0 && checkedCount === users.length;

                $(`.select-group[data-role-id="${roleId}"]`)
                    .prop('checked', allChecked)
                    .prop('indeterminate', checkedCount > 0 && !allChecked);

                $(`.ns-role-count[data-role-count="${roleId}"]`)
                    .text(checkedCount)
                    .toggleClass('ns-has-count', checkedCount > 0);
            }

            function updateAllRoleSelectCheckboxes() {
                $('.select-group').each(function() {
                    updateRoleSelectCheckbox(String($(this).data('role-id')));
                });
            }

            function renderAllSelectedUsers() {
                const summaryContainer = $('#allSelectedUsersContainer');
                if (!summaryContainer.length) return;

                const selectedItems = {};

                $('.role-user-checkbox:checked').each(function() {
                    const userId = String($(this).data('user-id'));
                    const key = `user-${userId}`;
                    if (!selectedItems[key]) {
                        selectedItems[key] = {
                            key: key,
                            type: 'user',
                            id: userId,
                            name: $(this).data('user-name') || `User #${userId}`
                        };
                    }
                });

                $('.notification-summary-option:checked').each(function() {
                    const optionKey = String($(this).data('summary-key'));
                    const optionName = String($(this).data('summary-name'));
                    selectedItems[optionKey] = {
                        key: optionKey,
                        type: 'option',
                        id: optionKey,
                        name: optionName
                    };
                });

                const rows = Object.values(selectedItems).sort((a, b) => String(a.name).localeCompare(String(b.name)));
                $('#selectedUsersCount').text(rows.length);

                if (!rows.length) {
                    summaryContainer.html('<div class="selected-users-empty">No users or options selected.</div>');
                    return;
                }

                let html = '';
                rows.forEach(function(item) {
                    html += `
                        <div class="selected-user-row">
                            <input type="checkbox"
                                class="selected-user-summary-checkbox"
                                data-summary-type="${escapeHtml(item.type)}"
                                data-summary-key="${escapeHtml(item.key)}"
                                data-user-id="${item.type === 'user' ? escapeHtml(item.id) : ''}"
                                checked>
                            <label class="selected-user-name">${escapeHtml(item.name)}</label>
                        </div>
                    `;
                });

                summaryContainer.html(html);
            }

            $('#notificationUsersContainer')
                .on('change', '.select-group', function() {
                    const roleId = String($(this).data('role-id'));
                    const isChecked = $(this).is(':checked');
                    $(`.role-user-checkbox[data-role-id="${roleId}"]`).each(function() {
                        $(this).prop('checked', isChecked).trigger('change');
                    });
                })
                .on('change', '.role-user-checkbox', function() {
                    const userId = String($(this).data('user-id'));
                    const isChecked = $(this).is(':checked');
                    $(`.role-user-checkbox[data-user-id="${userId}"]`).prop('checked', isChecked);
                    updateAllRoleSelectCheckboxes();
                    renderAllSelectedUsers();
                })
                .on('change', '.notification-summary-option', function() {
                    renderAllSelectedUsers();
                })
                .on('change', '.selected-user-summary-checkbox', function() {
                    const type = String($(this).data('summary-type') || 'user');
                    const key = String($(this).data('summary-key') || '');
                    const isChecked = $(this).is(':checked');

                    if (type === 'option') {
                        $(`.notification-summary-option[data-summary-key="${key}"]`)
                            .prop('checked', isChecked)
                            .trigger('change');
                        return;
                    }

                    const userId = String($(this).data('user-id'));
                    $(`.role-user-checkbox[data-user-id="${userId}"]`)
                        .prop('checked', isChecked)
                        .first()
                        .trigger('change');
                })
                .on('click', '.toggle-notification-card', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const btn = $(this);
                    const cardBody = btn.closest('.notification-user-card').children('.collapsible-card-body');
                    const isExpanded = btn.attr('aria-expanded') === 'true';

                    cardBody.stop(true, true).slideToggle(180);
                    btn.attr('aria-expanded', isExpanded ? 'false' : 'true');
                    btn.find('.collapse-symbol').text(isExpanded ? '+' : '−');
                });

            fetchTemplates();
        });
    </script>
@endsection
