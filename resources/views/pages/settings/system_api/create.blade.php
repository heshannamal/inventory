<div class="modal fade" id="addSystemApiModal" tabindex="-1" aria-labelledby="addSystemApiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addSystemApiModalLabel" style="font-size: 17px;">Add New System API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addSystemApiForm" method="POST" action="{{ route('system_api.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="name" class="form-label" style="font-size: 13px; font-weight: 500;">API Name</label>
                                <input type="text" class="form-control" id="add_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="api_key" class="form-label" style="font-size: 13px; font-weight: 500;">API Key</label>
                                <input type="text" class="form-control" id="add_api_key" name="api_key" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="api_token" class="form-label" style="font-size: 13px; font-weight: 500;">API Token</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="api_token" id="add_api_token" style="font-size: 11px;" required>
                                    <div class="input-group-append">
                                        <button class="btn-green-generate generate-api-token" type="button" data-for="add_api_token">Generate</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="description" class="form-label" style="font-size: 13px; font-weight: 500;">Description</label>
                                <input type="text" class="form-control" id="add_description" name="description" style="font-size: 11px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary text-white">Save API</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#addSystemApiForm', function(){
        $(".main-loading").fadeIn();
    });
</script>
