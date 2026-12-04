<div class="modal fade" id="addSubProductModal" tabindex="-1" aria-labelledby="addSubProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addSubProductModalLabel" style="font-size: 17px;">Add Sub Product to Sales Channel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addSubProductForm" method="POST" action="{{ route('sales_channel.sub_products.store', $salesChannel->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="sub_product_id" class="form-label" style="font-size: 13px;">Sub Product</label>
                                <select class="form-control" id="sub_product_id" name="sub_product_id" style="font-size: 11px; width: 100%;" required>
                                    <option value="">Select Sub Product</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Add Sub Product</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#addSubProductForm', function(){
        $(".main-loading").fadeIn();
    });
</script>

