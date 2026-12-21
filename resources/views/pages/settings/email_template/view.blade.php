<style>
    #viewEmailTemplateModal .modal-dialog {
        max-width: 980px;
    }
    #viewEmailTemplateModal .modal-content {
        border-radius: 10px;
        border: 0;
        overflow: hidden;
    }
    .et-preview-meta {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 14px;
        font-size: 12.5px;
    }
    .et-preview-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 8px 16px;
    }
    .et-preview-meta-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: block;
    }
    .et-preview-meta-value {
        color: #0f172a;
        font-weight: 500;
        word-break: break-word;
    }
    .et-preview-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }
    .et-preview-tabs {
        display: inline-flex;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 7px;
        gap: 4px;
    }
    .et-preview-tab {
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
    .et-preview-tab.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .et-viewport-btns {
        display: inline-flex;
        gap: 6px;
    }
    .et-viewport-btn {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .et-viewport-btn.active {
        background: #333F48;
        border-color: #333F48;
        color: #fff;
    }
    .et-iframe-stage {
        background: #e2e8f0;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 14px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        overflow-x: auto;
    }
    .et-preview-iframe {
        width: 100%;
        height: 520px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        transition: width 0.2s ease;
    }
    .et-preview-iframe.mobile-view {
        width: 390px;
        max-width: 100%;
    }
    .et-source-box {
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 8px;
        padding: 14px 16px;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 12px;
        line-height: 1.55;
        max-height: 520px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
        margin: 0;
    }
</style>

<div class="modal fade" id="viewEmailTemplateModal" tabindex="-1" aria-labelledby="viewEmailTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="modal-title mb-0" id="viewEmailTemplateModalLabel" style="font-size: 16px; font-weight: 600;">
                        View Email Template
                    </h5>
                    <span id="view_email_status_badge" class="badge bg-secondary" style="font-size: 11px;">-</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 76vh; overflow-y: auto;">
                <div class="et-preview-meta">
                    <div class="et-preview-meta-grid">
                        <div>
                            <span class="et-preview-meta-label">Template Key</span>
                            <span class="et-preview-meta-value"><code id="view_email_key">-</code></span>
                        </div>
                        <div>
                            <span class="et-preview-meta-label">Controller / Function</span>
                            <span class="et-preview-meta-value" id="view_email_handler">-</span>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="et-preview-meta-label">Subject (Preview with Sample Data)</span>
                            <span class="et-preview-meta-value" id="view_email_rendered_subject" style="font-weight: 600;">-</span>
                            <div class="text-muted" id="view_email_raw_subject_wrap" style="font-size: 11.5px; display: none;">
                                Raw: <code id="view_email_raw_subject"></code>
                            </div>
                        </div>
                        <div id="view_email_description_wrap" style="grid-column: 1 / -1; display: none;">
                            <span class="et-preview-meta-label">Description</span>
                            <span class="et-preview-meta-value text-muted" id="view_email_description">-</span>
                        </div>
                    </div>
                </div>

                <div id="view_email_warning" class="alert alert-warning py-2 px-3 mb-3" style="display: none; font-size: 12.5px;"></div>

                <div class="et-preview-toolbar">
                    <div class="et-preview-tabs">
                        <button type="button" class="et-preview-tab active" data-target="preview">
                            <i class="fas fa-eye me-1"></i> Rendered Preview
                        </button>
                        <button type="button" class="et-preview-tab" data-target="source">
                            <i class="fas fa-code me-1"></i> Template Source
                        </button>
                    </div>

                    <div id="etViewportControls" class="et-viewport-btns">
                        <button type="button" class="et-viewport-btn active" data-viewport="desktop" title="Desktop View">
                            <i class="fas fa-desktop me-1"></i> Desktop
                        </button>
                        <button type="button" class="et-viewport-btn" data-viewport="mobile" title="Mobile View">
                            <i class="fas fa-mobile-alt me-1"></i> Mobile
                        </button>
                    </div>

                    <div id="etSourceControls" style="display: none;">
                        <button type="button" class="et-viewport-btn" id="copyEmailTemplateSourceBtn">
                            <i class="far fa-copy me-1"></i> Copy Source
                        </button>
                    </div>
                </div>

                <div id="etPreviewPane">
                    <div class="et-iframe-stage">
                        <iframe id="viewEmailTemplateIframe" class="et-preview-iframe" sandbox="allow-same-origin" title="Email Template Preview"></iframe>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 11.5px;">
                        <i class="fas fa-info-circle me-1"></i> Preview rendered using sample placeholder data.
                    </small>
                </div>

                <div id="etSourcePane" style="display: none;">
                    <pre class="et-source-box"><code id="view_email_source_code"></code></pre>
                </div>
            </div>
            <div class="modal-footer">
                @can('edit email templates')
                    <button type="button" class="btn btn-info text-white btn-sm" id="viewEmailOpenEditBtn" data-id="">
                        <i class="fas fa-pencil-alt me-1"></i> Edit Template
                    </button>
                @endcan
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
