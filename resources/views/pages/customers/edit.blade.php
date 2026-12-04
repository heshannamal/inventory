<!-- Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editCustomerModalLabel" style="font-size: 17px;">Edit Customer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="editCustomerForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    @if (auth()->user()->hasAnyRole(['super_admin', 'admin']))
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <span style="font-size: 15px; font-weight: 600;">Inventory Information</span>
                            </div>
                        </div>
                        <div class="row m-0">
                            <div class="col-md-6 ps-0">
                                <div class="form-group">
                                    <label for="edit_inventory_id" class="form-label" style="font-size: 13px;">Inventory Type</label>
                                    <select class="form-control" name="inventory_id" id="edit_inventory_id" style="font-size: 12px;">
                                        <option value="">Select an Inventory</option>
                                        @foreach ($inventoryTypes as $inventoryType)
                                            <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <span style="font-size: 15px; font-weight: 600;">Contact Information</span>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="edit_first_name" class="form-label" style="font-size: 13px;">First Name</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="edit_last_name" class="form-label" style="font-size: 13px;">Last Name</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="edit_customer_email" class="form-label" style="font-size: 13px;">Email</label>
                                <input type="text" class="form-control" id="edit_customer_email" name="email" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="edit_country_id" class="form-label" style="font-size: 13px;">Country</label>
                                <input type="hidden" id="edit_country" name="country">
                                <input type="hidden" id="edit_country_code" name="country_code">
                                <input type="hidden" id="edit_dial_code" name="dial_code">
                                <select class="form-control" id="edit_country_id" name="country_id" style="font-size: 12px; width: 100%;">
                                    <option value=""></option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                                data-country="{{ $country->name }}"
                                                data-country_code="{{ $country->code }}"
                                                data-dial_code="{{ $country->dial_code }}">
                                            {{ $country->name.' ('.$country->code.')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="edit_phone_number" class="form-label" style="font-size: 13px;">Phone Number</label>
                                <input type="tel" id="edit_phone_number" name="phone_number" class="form-control" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <span style="font-size: 15px; font-weight: 600;">Delivery Address</span>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <label for="edit_address" class="form-label" style="font-size: 13px;">Address</label>
                                <input type="text" class="form-control" id="edit_address" name="address" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <label for="edit_street" class="form-label" style="font-size: 13px;">Street, apartment, suite, etc. (optional)</label>
                                <input type="text" class="form-control" id="edit_street" name="street" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="edit_city" class="form-label" style="font-size: 13px;">City</label>
                                <input type="text" class="form-control" id="edit_city" name="city" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="edit_state" class="form-label" style="font-size: 13px;">State</label>
                                <input type="text" class="form-control" id="edit_state" name="state" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="edit_postal_code" class="form-label" style="font-size: 13px;">Postal Code</label>
                                <input type="text" class="form-control" id="edit_postal_code" name="postal_code" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Update Customer</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).on('submit', '#editCustomerForm', function(){
        $(".main-loading").fadeIn();
    });

    $(function () {
        const $modal = $('#editCustomerModal');
        const $countrySelect = $('#edit_country_id');

        $countrySelect.select2({
            dropdownParent: $modal,
            placeholder: 'Select country',
            allowClear: true,
            width: '100%',
        });
    });

    $('#edit_country_id').change(function(){
        var selectedOption = $(this).find('option:selected');
        $('#edit_country').val(selectedOption.data('country'));
        $('#edit_country_code').val(selectedOption.data('country_code'));
        $('#edit_dial_code').val(selectedOption.data('dial_code'));
    });
</script>
