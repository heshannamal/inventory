<!-- Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel" style="font-size: 17px;">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addCustomerForm" method="POST" action="{{ route('customers.store') }}">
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
                                    <label for="inventory_id" class="form-label" style="font-size: 13px;">Inventory Type</label>
                                    <select class="form-control" name="inventory_id" id="inventory_id" style="font-size: 12px;">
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
                                <label for="first_name" class="form-label" style="font-size: 13px;">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="last_name" class="form-label" style="font-size: 13px;">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="customer_email" class="form-label" style="font-size: 13px;">Email</label>
                                <input type="text" class="form-control" id="customer_email" name="email" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="country_id" class="form-label" style="font-size: 13px;">Country</label>
                                <input type="hidden" id="country" name="country">
                                <input type="hidden" id="country_code" name="country_code">
                                <input type="hidden" id="dial_code" name="dial_code">
                                <select class="form-control" id="country_id" name="country_id" style="font-size: 12px; width: 100%;">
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
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="phone_number" class="form-label" style="font-size: 13px;">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number" class="form-control" style="font-size: 12px;">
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
                                <label for="address" class="form-label" style="font-size: 13px;">Address</label>
                                <input type="text" class="form-control" id="address" name="address" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-12 p-0">
                            <div class="form-group">
                                <label for="street" class="form-label" style="font-size: 13px;">Street, apartment, suite, etc. (optional)</label>
                                <input type="text" class="form-control" id="street" name="street" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="city" class="form-label" style="font-size: 13px;">City</label>
                                <input type="text" class="form-control" id="city" name="city" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group">
                                <label for="state" class="form-label" style="font-size: 13px;">State</label>
                                <input type="text" class="form-control" id="state" name="state" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-md-6 ps-0">
                            <div class="form-group">
                                <label for="postal_code" class="form-label" style="font-size: 13px;">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" style="font-size: 12px;">
                            </div>
                        </div>
                    </div>

                    {{-- <div class="mb-3">
                        <span style="font-size: 15px; font-weight: 600;">Orders Information</span>
                    </div>
                    <div class="row m-0">
                        <div class="col-lg-6 ps-0">
                            <div class="mb-3">
                                <label for="no_of_orders" class="form-label" style="font-size: 13px;">Number of Orders</label>
                                <input type="text" class="form-control" id="no_of_orders" name="no_of_orders" style="font-size: 12px;">
                            </div>
                        </div>
                        <div class="col-lg-6 pe-0">
                            <div class="mb-3">
                                <label for="total_amount" class="form-label" style="font-size: 13px;">Total Amount ($)</label>
                                <input type="text" class="form-control" id="total_amount" name="total_amount" style="font-size: 12px;">
                            </div>
                        </div>
                    </div> --}}

                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Customer</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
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
