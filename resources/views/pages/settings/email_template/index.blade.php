@extends('layouts.app')

@section('content')

<style>
    .filter_text {
        font-size: 11px;
        color: gray;
    }
    .filter_card {
        padding: 3px 17px;
        border: 1px solid rgb(228, 228, 228);
        border-radius: 23px;
    }
    .main_filter_card {
        padding: 5px;
        border-radius: initial;
        border: unset;
    }
    .font_13_gray {
        color: #5C656D;
        font-size: 13px;
    }
    .gray_button {
        background-color: #EFF1F4;
        border: 1px solid #D6D8DA;
        padding: 4px 10px;
        box-shadow: 0px 3px 8px 0px #9CA7A729;
        border-radius: 5px;
        color: #5C656D;
    }
    .green_button {
        background-color: #47D6B6;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        border-radius: 5px;
        color: #FFFFFF;
        border: unset;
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
        font-weight: 300;
        border: unset !important;
        vertical-align: middle !important;
    }
    .table_body_text {
        border: unset !important;
        vertical-align: middle;
    }

    .td-action {
        min-width: 6rem;
        text-align: center;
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
.btn.btn-sm.btn-primary.view-template {
    color: #3a82ad !important;
    background-color: transparent;
    border-color: #3a82ad;
    padding: 2px 6px;
    font-size: 12px;
}
.btn.btn-sm.btn-primary.view-template:hover {
    color: #ffffff !important;
    background-color: #3a82ad;
}
.btn.btn-sm.btn-info.text-white.edit {
    color: #0dcaf0 !important;
    background-color: transparent;
    padding: 2px 6px;
    font-size: 12px;
}
.btn.btn-sm.btn-danger.delete {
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
    max-width: 200px;
}

/* Action / status columns wala ellipsis one na */
.table_body_text_2.td-action {
    max-width: none;
    overflow: visible;
}
.table_body_text_2:nth-child(5),  /* Subject */
.table_body_text_2:nth-child(6),  /* Body */
.table_body_text_2:nth-child(7),  /* Description */
.table_body_text_2:nth-child(8) { /* Assigned Users */
    max-width: 160px;
}
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Email Templates</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-auto">
                <span class="font_13_gray">{{ count($emailTemplates) }} Total Email Templates</span>
            </div>
            <div class="col-auto ml-auto" style="padding: unset;">
                <div class="row" style="margin: unset;">
                    <div class="col-auto">
                        @can('create email templates')
                            <button type="button" class="green_button text-white" data-bs-toggle="modal" data-bs-target="#addEmailTemplateModal">
                                Add Email Template
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="email_templates_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Status</th>
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text td-action">Users</th>
                    <th scope="col" class="table_header_text">Key</th>
                    <th scope="col" class="table_header_text">Function Name</th>
                    <th scope="col" class="table_header_text">Controller</th>
                    <th scope="col" class="table_header_text">Subject</th>
                    <th scope="col" class="table_header_text">Body</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text td-action">Action</th>
                </thead>

                <tbody>
                    @foreach ($emailTemplates as $template)
                        @php
                            $assignedUserIds = $template->user_id ?? [];
                            $assignedUsers = $users->whereIn('id', $assignedUserIds)->pluck('name')->toArray();
                            $assignedUsersStr = !empty($assignedUsers) ? implode(', ', $assignedUsers) : 'None';
                        @endphp
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $template->id }}" {{ $template->is_active ? 'checked' : '' }} />
                            </td>
                            <td scope="col" class="table_body_text_2" style="font-weight: 500;">{{ $template->name }}</td>
                            <td scope="col" class="table_body_text_2 td-action">
                                <span class="view_users td-action pointer_cursor" data-id="{{ $template->id }}">
                                    <i class="fa-solid fa-users" style="color:#3a82ad;"></i>
                                    <span class="mx-1" style="color:#3a82ad;">view</span>
                                </span>
                            </td>
                            <td scope="col" class="table_body_text_2"><code>{{ $template->key }}</code></td>
                            <td scope="col" class="table_body_text_2">{{ $template->function_name }}</td>
                            <td scope="col" class="table_body_text_2">{{ $template->controller }}</td>
                            <td scope="col" class="table_body_text_2">{{ $template->subject }}</td>
                            <td scope="col" class="table_body_text_2" title="{{ $template->body }}">{{ \Illuminate\Support\Str::limit($template->body, 40) ?? '-' }}</td>
                            <td scope="col" class="table_body_text_2" title="{{ $template->description }}">{{ \Illuminate\Support\Str::limit($template->description, 40) ?? '-' }}</td>
                            {{-- <td scope="col" class="table_body_text_2" title="{{ $assignedUsersStr }}">
                                {{ \Illuminate\Support\Str::limit($assignedUsersStr, 40) }}
                            </td> --}}
                            <td scope="col" class="table_body_text_2 td-action">
                                <button type="button" class="btn btn-sm btn-primary view-template" title="View Template" data-id="{{ $template->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @can('edit email templates')
                                    <button type="button" class="btn btn-sm btn-info text-white edit" title="Edit" value="{{ $template->id }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                @endcan
                                @can('delete email templates')
                                    <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $template->id }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('pages.settings.email_template.create')
@include('pages.settings.email_template.edit')
@include('pages.settings.email_template.view')
@include('pages.settings.email_template.template_users_modal')

<script>
    $('body').on('change', '.changeStatus', function(){
        var templateId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('email_templates/change_status') }}/${templateId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update status.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg, 'Error!');
            }
        });
    });

    $('body').on('click', '.view-template', function() {
        var templateId = $(this).data('id');
        var previewUrl = '{{ route("email_templates.preview", ":id") }}';

        $.ajax({
            url: previewUrl.replace(':id', templateId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if (response.status === 'success' && response.data) {
                    var data = response.data;
                    $('#viewEmailTemplateModalLabel').text(data.name || 'View Email Template');

                    var isActive = Number(data.is_active) === 1;
                    $('#view_email_status_badge')
                        .text(isActive ? 'Active' : 'Inactive')
                        .removeClass('bg-success bg-secondary')
                        .addClass(isActive ? 'bg-success' : 'bg-secondary');

                    $('#view_email_key').text(data.key || '-');
                    $('#view_email_handler').text((data.controller || '-') + ' @ ' + (data.function_name || '-'));
                    $('#view_email_rendered_subject').text(data.rendered_subject || data.subject || '-');

                    if (data.subject && data.rendered_subject && data.subject !== data.rendered_subject) {
                        $('#view_email_raw_subject').text(data.subject);
                        $('#view_email_raw_subject_wrap').show();
                    } else {
                        $('#view_email_raw_subject_wrap').hide();
                    }

                    if (data.description) {
                        $('#view_email_description').text(data.description);
                        $('#view_email_description_wrap').show();
                    } else {
                        $('#view_email_description_wrap').hide();
                    }

                    if (data.render_warning) {
                        $('#view_email_warning').text(data.render_warning).show();
                    } else {
                        $('#view_email_warning').hide();
                    }

                    var iframe = document.getElementById('viewEmailTemplateIframe');
                    if (iframe) {
                        iframe.srcdoc = data.rendered_body || '<p style="font-family:sans-serif;padding:24px;color:#64748b;">No template body defined.</p>';
                    }
                    $('#view_email_source_code').text(data.body || '');
                    $('#viewEmailOpenEditBtn').data('id', data.id).attr('data-id', data.id);

                    // Reset to default tab & desktop viewport
                    $('#viewEmailTemplateModal .et-preview-tab').removeClass('active');
                    $('#viewEmailTemplateModal .et-preview-tab[data-target="preview"]').addClass('active');
                    $('#etPreviewPane').show();
                    $('#etSourcePane').hide();
                    $('#etViewportControls').show();
                    $('#etSourceControls').hide();
                    $('#viewEmailTemplateModal .et-viewport-btn[data-viewport]').removeClass('active');
                    $('#viewEmailTemplateModal .et-viewport-btn[data-viewport="desktop"]').addClass('active');
                    $('#viewEmailTemplateIframe').removeClass('mobile-view');

                    $('#viewEmailTemplateModal').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Failed to load template preview.'
                    });
                }
            },
            error: function(xhr) {
                $(".main-loading").fadeOut();
                let errorMsg = 'Failed to load email template preview.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg
                });
            }
        });
    });

    $('#viewEmailTemplateModal').on('click', '.et-preview-tab', function() {
        var target = $(this).data('target');
        $('#viewEmailTemplateModal .et-preview-tab').removeClass('active');
        $(this).addClass('active');

        if (target === 'source') {
            $('#etPreviewPane').hide();
            $('#etSourcePane').show();
            $('#etViewportControls').hide();
            $('#etSourceControls').show();
        } else {
            $('#etSourcePane').hide();
            $('#etPreviewPane').show();
            $('#etSourceControls').hide();
            $('#etViewportControls').show();
        }
    });

    $('#viewEmailTemplateModal').on('click', '.et-viewport-btn[data-viewport]', function() {
        var viewport = $(this).data('viewport');
        $('#viewEmailTemplateModal .et-viewport-btn[data-viewport]').removeClass('active');
        $(this).addClass('active');
        $('#viewEmailTemplateIframe').toggleClass('mobile-view', viewport === 'mobile');
    });

    $('#copyEmailTemplateSourceBtn').on('click', function() {
        var sourceText = $('#view_email_source_code').text();
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(sourceText).then(function() {
                toastr.success('Template source copied to clipboard!', 'Copied!');
            });
        } else {
            var temp = $('<textarea>');
            $('body').append(temp);
            temp.val(sourceText).select();
            document.execCommand('copy');
            temp.remove();
            toastr.success('Template source copied to clipboard!', 'Copied!');
        }
    });

    $('#viewEmailOpenEditBtn').on('click', function() {
        var templateId = $(this).data('id');
        $('#viewEmailTemplateModal').modal('hide');
        if (templateId) {
            $('.edit[value="' + templateId + '"]').first().trigger('click');
        }
    });

    $('body').on('click', '.edit', function(){
        var templateId = $(this).val();
        var editUrl = '{{ route("email_templates.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', templateId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("email_templates.update", ":id") }}';
                    $('#editEmailTemplateForm').attr('action', formUrl.replace(':id', templateId));
                    $('#edit_name').val(response.data.name);
                    $('#edit_key').val(response.data.key);
                    $('#edit_function_name').val(response.data.function_name);
                    $('#edit_controller').val(response.data.controller);
                    $('#edit_subject').val(response.data.subject);
                    $('#edit_description').val(response.data.description);
                    $('#edit_body').val(response.data.body);


                    $('#editEmailTemplateModal').modal('show');
                } else {
                    Swal.fire({
                        icon: response.status,
                        title: response.title,
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                $(".main-loading").fadeOut();
                let errorMsg = 'Failed to fetch details.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg
                });
            }
        });
    });

    $('body').on('click', '.view_users', function () {
        var templateId = $(this).data('id');
        $.ajax({
            url:`{{ url('email_template/get_users')}}/${templateId}`,
            method: 'GET',
            beforeSend: function () {
                $(".se-pre-con").fadeIn('slow');
            },
            success: function (data) {
                console.log(data);

                renderUsersModal(data.groups, data.selectedUsers, data.template_id, data.template);


                $('#EditTemplateusersModal').modal('show');
                $(".se-pre-con").fadeOut('slow');
            },
            error: function () {
                alert('Failed to load template data');
                $(".se-pre-con").fadeOut('slow');
            }
        });
        // Show the modal
        $('#EditTemplateusersModal').modal('show');

    });

    function syncAllEmailRoleGroupCheckboxes() {
        $('#notificationUsersContainer .select-group').each(function () {
            const roleId = $(this).data('role-id');
            const users = $(`#notificationUsersContainer .select-user[data-role-id="${roleId}"]`);
            const allChecked = users.length > 0 && users.length === users.filter(':checked').length;
            $(this).prop('checked', allChecked);
        });
    }

    // Toggle users when group checkbox is changed
    $('#notificationUsersContainer').on('change', '.select-group', function () {
        const roleId = $(this).data('role-id');
        const isChecked = $(this).is(':checked');

        $(`#notificationUsersContainer .select-user[data-role-id="${roleId}"]`).each(function () {
            const userId = $(this).data('user-id');
            const type = $(this).data('type');
            $(`#notificationUsersContainer .select-user[data-user-id="${userId}"][data-type="${type}"]`).prop('checked', isChecked);
        });
        syncAllEmailRoleGroupCheckboxes();
    });

    // Sync matching user+type checkboxes across multiple role cards & update group Select All
    $('#notificationUsersContainer').on('change', '.select-user', function () {
        const userId = $(this).data('user-id');
        const type = $(this).data('type');
        const isChecked = $(this).is(':checked');

        $(`#notificationUsersContainer .select-user[data-user-id="${userId}"][data-type="${type}"]`).prop('checked', isChecked);
        syncAllEmailRoleGroupCheckboxes();
    });

    $('.select-user').trigger('change');

    function renderUsersModal(groups, selectedUsers, templateID, template) {
        var formUrl = "{{ route('email_template.update_users', ':id') }}";
        $('#EditTemplateusersModal form').attr('action', formUrl.replace(':id', templateID));

        const container = $('#notificationUsersContainer');
        container.empty();
        let templateInput = `<input type="hidden" value ="${templateID}" name="template_id">`;
        container.append(templateInput);
        groups.forEach(group => {
            var roleId = group.id;
            var roleName = group.name;

            let cardHtml = `
                <div class="col-md-12">
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>${roleName}</strong>
                            <label class="mb-0">
                                <input type="checkbox" class="select-group" data-role-id="${roleId}"> Select All
                            </label>
                        </div>
                        <div class="card-body">
                            <table style="width:100%">
                                <tr class="form-check">
                                    <td class="p-2">TO</td>
                                    <td class="p-2">CC</td>
                                    <td class="p-2">BCC</td>
                                    <td></td>
                                </tr>`;

            group.users.forEach(user => {
                var userIdStr = user.id.toString();
                var checkedTo = selectedUsers.to.includes(userIdStr) ? 'checked' : '';
                var checkedCc = selectedUsers.cc.includes(userIdStr) ? 'checked' : '';
                var checkedBcc = selectedUsers.bcc.includes(userIdStr) ? 'checked' : '';

                cardHtml += `
                    <tr class="form-check">
                        <td class="p-2">
                            <input class="select-user" type="checkbox"
                                value="${user.id}" data-role-id="${roleId}" data-type="to"
                                data-user-id="${user.id}" data-template_id="${templateID}"
                                name="to_user_ids[]" id="to_user_${roleId}_${user.id}" ${checkedTo}>
                        </td>
                        <td class="p-2">
                            <input class="select-user" type="checkbox"
                                value="${user.id}" data-role-id="${roleId}" data-type="cc"
                                data-user-id="${user.id}" data-template_id="${templateID}"
                                name="cc_user_ids[]" id="cc_user_${roleId}_${user.id}" ${checkedCc}>
                        </td>
                        <td class="p-2">
                            <input class="select-user" type="checkbox"
                                value="${user.id}" data-role-id="${roleId}" data-type="bcc"
                                data-user-id="${user.id}" data-template_id="${templateID}"
                                name="bcc_user_ids[]" id="bcc_user_${roleId}_${user.id}" ${checkedBcc}>
                        </td>
                        <td>
                            <p class="m-auto" for="to_user_${roleId}_${user.id}">${user.name}</p>
                        </td>
                    </tr>`;
            });

            cardHtml += `</table></div></div></div>`;
            container.append(cardHtml);
        });

        // Add Custom User card
        let isCheckedCustomTo = template.is_custom_to == 1 ? 'checked' : '';
        let isCheckedCustomCc = template.is_custom_cc == 1 ? 'checked' : '';
        let isCheckedCustomBcc = template.is_custom_bcc == 1 ? 'checked' : '';

        let customUserHtml = `
            <div class="col-md-12">
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>Custom User</strong>
                    </div>
                    <div class="card-body">
                        <table style="width:100%">
                            <tr class="form-check">
                                <td class="p-2">TO</td>
                                <td class="p-2">CC</td>
                                <td class="p-2">BCC</td>
                                <td></td>
                            </tr>
                            <tr class="form-check">
                                <td class="p-2">
                                    <input type="checkbox" value="1" name="is_custom_to" id="is_custom_to" ${isCheckedCustomTo}>
                                </td>
                                <td class="p-2">
                                    <input type="checkbox" value="1" name="is_custom_cc" id="is_custom_cc" ${isCheckedCustomCc}>
                                </td>
                                <td class="p-2">
                                    <input type="checkbox" value="1" name="is_custom_bcc" id="is_custom_bcc" ${isCheckedCustomBcc}>
                                </td>
                                <td>
                                    <p class="m-auto">Custom User</p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>`;
        container.append(customUserHtml);
        syncAllEmailRoleGroupCheckboxes();
    }

    $('body').on('click', '.delete', function(){
        var row = $(this);
        var templateId = row.val();
        var deleteUrl = '{{ route("email_templates.destroy", ":id") }}';

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#47D6B6',
            cancelButtonColor: '#B3B3B3',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl.replace(':id', templateId),
                    type: 'DELETE',
                    dataType: 'json',
                    data: {'_token':'{{ csrf_token() }}'},
                    beforeSend: function() {
                        $(".main-loading").fadeIn();
                    },
                    success: function(response) {
                        $(".main-loading").fadeOut();
                        Swal.fire({
                            icon: response.status,
                            title: response.title,
                            text: response.message
                        });
                        if(response.status == 'success'){
                            row.closest('tr').fadeOut(700, function() { $(this).remove(); });
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete template.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                });
            }
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\EmailTemplateRequest', '#addEmailTemplateForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\EmailTemplateRequest', '#editEmailTemplateForm') !!}

@endsection
