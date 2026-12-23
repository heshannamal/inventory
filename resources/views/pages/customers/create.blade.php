<!-- Modal -->
<div class="modal fade cm-modal" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCustomerForm" method="POST" action="{{ route('customers.store') }}">
                @csrf
                <div class="modal-body">
                    @if ($canSelectInventoryType)
                        <div class="cm-section" style="font-weight: 600;">Inventory Information</div>
                        <div class="form-group">
                            <label for="inventory_id" class="form-label">Inventory Type</label>
                            <select class="form-control" name="inventory_id" id="inventory_id">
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
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="customer_email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="customer_email" name="email">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="phone_number" class="form-label">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="cm-section" style="font-weight: 600;">Delivery Address</div>
                    <div class="row g-2">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="country_id" class="form-label">Country</label>
                                <input type="hidden" id="country" name="country">
                                <input type="hidden" id="country_code" name="country_code">
                                <input type="hidden" id="dial_code" name="dial_code">
                                <select class="form-control" id="country_id" name="country_id" style="width: 100%;">
                                    <option value=""></option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                                data-country="{{ $country->name }}"
                                                data-country_code="{{ $country->code }}"
                                                data-dial_code="{{ $country->dial_code }}"
                                    @selected(old('country_id') == $country->id)>
                                            {{ $country->name.' ('.$country->code.')' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="street" class="form-label">Street, apartment, suite, etc. (optional)</label>
                                <input type="text" class="form-control" id="street" name="street">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="state" class="form-label">State</label>
                                <input type="text" class="form-control" id="state" name="state">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="green_button">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).on('submit', '#addCustomerForm', function(){
        $(".main-loading").fadeIn();
    });

    $(function () {
        const $modal = $('#addCustomerModal');
        const $countrySelect = $('#country_id');

        $countrySelect.select2({
            dropdownParent: $modal,
            placeholder: 'Select country',
            allowClear: true,
            width: '100%',
            fontSize: '11px'
        });
    });

    $('#country_id').change(function(){
        var selectedOption = $(this).find('option:selected');
        $('#country').val(selectedOption.data('country'));
        $('#country_code').val(selectedOption.data('country_code'));
        $('#dial_code').val(selectedOption.data('dial_code'));
    });
</script>
