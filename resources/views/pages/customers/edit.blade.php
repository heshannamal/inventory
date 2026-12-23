<!-- Modal -->
<div class="modal fade cm-modal" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCustomerModalLabel">Edit Customer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCustomerForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    @if ($canSelectInventoryType)
                        <div class="cm-section" style="font-weight: 600;">Inventory Information</div>
                        <div class="form-group">
                            <label for="edit_inventory_id" class="form-label">Inventory Type</label>
                            <select class="form-control" name="inventory_id" id="edit_inventory_id">
                                <option value="">Select an Inventory</option>
                                @foreach ($inventoryTypes as $inventoryType)
                                    <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="cm-section" style="font-weight: 600;">Customers Information</div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="edit_first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="edit_last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_customer_email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="edit_customer_email" name="email">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_phone_number" class="form-label">Phone Number</label>
                                <input type="tel" id="edit_phone_number" name="phone_number" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="cm-section" style="font-weight: 600;">Delivery Address</div>
                    <div class="row g-2">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_country_id" class="form-label">Country</label>
                                <input type="hidden" id="edit_country" name="country">
                                <input type="hidden" id="edit_country_code" name="country_code">
                                <input type="hidden" id="edit_dial_code" name="dial_code">
                                <select class="form-control" id="edit_country_id" name="country_id" style="width: 100%;">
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
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="edit_address" name="address">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_street" class="form-label">Street, apartment, suite, etc. (optional)</label>
                                <input type="text" class="form-control" id="edit_street" name="street">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="edit_city" class="form-label">City</label>
                                <input type="text" class="form-control" id="edit_city" name="city">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="edit_state" class="form-label">State</label>
                                <input type="text" class="form-control" id="edit_state" name="state">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="edit_postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control" id="edit_postal_code" name="postal_code">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="green_button">Update Customer</button>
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
