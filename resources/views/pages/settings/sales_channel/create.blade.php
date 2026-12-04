<div class="modal fade" id="addSalesChannelModal" tabindex="-1" aria-labelledby="addSalesChannelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addSalesChannelModalLabel" style="font-size: 17px;">Add New Sales Channel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addSalesChannelForm" method="POST" action="{{ route('sales_channel.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sales_channel_name" class="form-label" style="font-size: 13px;">Name</label>
                                <input type="text" class="form-control" id="sales_channel_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sales_channel_description" class="form-label" style="font-size: 13px;">Description</label>
                                <textarea type="text" class="form-control" id="sales_channel_description" name="description" style="font-size: 11px;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Channel</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#addSalesChannelForm', function(){
        $(".main-loading").fadeIn();
    });
</script>

