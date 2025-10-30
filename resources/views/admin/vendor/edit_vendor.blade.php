@extends('admin.layouts.app')

@section('content')
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Edit Vendor
            </p>

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Edit Vendor</h3>
                    </div>
                    <div class="make-list-btns">
                        <div class="export-addnew-btn0-container-back-btn">
                            <a href="{{ route('vendor') }}" class="float-right d-flex">Go Back</a>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('vendor.update', $vendor->id) }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Vendor Details --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Vendor</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Company Name<span class="text-danger">*</span></label>
                                <input name="company_name" class="form-control" required
                                    value="{{ old('company_name', $vendor->company_name) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Contact Person Name<span class="text-danger">*</span></label>
                                <input name="contact_person_name" class="form-control" required
                                    value="{{ old('contact_person_name', $vendor->contact_person_name) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Phone No.<span class="text-danger">*</span></label>
                                <input name="phone_no" class="form-control" required
                                    value="{{ old('phone_no', $vendor->phone_no) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Mobile No.</label>
                                <input name="mobile_no" class="form-control"
                                    value="{{ old('mobile_no', $vendor->mobile_no) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Email ID</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $vendor->email) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control"
                                    value="{{ old('address', $vendor->address) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">State</label>
                                <select name="state" class="form-select">
                                    <option value="">-- Select State --</option>
                                    <option value="Gujarat" {{ old('state', $vendor->state) == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                    <option value="Maharashtra" {{ old('state', $vendor->state) == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">City</label>
                                <select name="city" class="form-select">
                                    <option value="">-- Select City --</option>
                                    <option value="Ahmedabad" {{ old('city', $vendor->city) == 'Ahmedabad' ? 'selected' : '' }}>Ahmedabad</option>
                                    <option value="Surat" {{ old('city', $vendor->city) == 'Surat' ? 'selected' : '' }}>Surat</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control"
                                    value="{{ old('pincode', $vendor->pincode) }}" />
                            </div>
                        </div>
                    </div>

                    {{-- Payment Terms --}}
                    <div class="border p-4 rounded client-add-box mt-4">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Payment Terms</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Payment Terms</label>
                                <select name="payment_terms" class="form-select">
                                    <option value="">-- Select Terms --</option>
                                    <option value="due on receipt" {{ old('payment_terms', $vendor->payment_terms) == 'due on receipt' ? 'selected' : '' }}>Due On Receipt</option>
                                    <option value="advance" {{ old('payment_terms', $vendor->payment_terms) == 'advance' ? 'selected' : '' }}>Advance</option>
                                    <option value="15 days credit" {{ old('payment_terms', $vendor->payment_terms) == '15 days credit' ? 'selected' : '' }}>15 Days Credit</option>
                                    <option value="30 days credit" {{ old('payment_terms', $vendor->payment_terms) == '30 days credit' ? 'selected' : '' }}>30 Days Credit</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">GST No</label>
                                <input type="text" name="gst_no" class="form-control"
                                    value="{{ old('gst_no', $vendor->gst_no) }}" />
                            </div>
                        </div>
                    </div>

                    {{-- Fleet Section --}}
                    <div class="border p-4 rounded client-add-box mt-4">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Fleet</h4>
                        <div class="row">
                            <div class="mb-4 border-bottom border-1 pb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3 d-flex gap-3 align-items-center">
                                                <label>Do You Want To Add Fleet</label>
                                                <label class="d-flex align-items-center gap-2">
                                                    <input type="radio" name="add_fleet" value="1" id="yesOption"
                                                        {{ old('add_fleet', $vendor->add_fleet) == 1 ? 'checked' : '' }}> Yes
                                                </label>
                                                <label class="d-flex align-items-center gap-2">
                                                    <input type="radio" name="add_fleet" value="0" id="noOption"
                                                        {{ old('add_fleet', $vendor->add_fleet) == 0 ? 'checked' : '' }}> No
                                                </label>
                                            </div>
                                        </div>

                                        <div id="fleetInputs" class="col-md-12 mt-3">
                                            <div class="row col-md-12 mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Fleet Size (Ft.)</label>
                                                    <input name="fleet_size" type="number" class="form-control"
                                                        value="{{ old('fleet_size', $vendor->fleet_size) }}" />
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Fleet Capacity (Ton)</label>
                                                    <input name="fleet_capacity" type="number" class="form-control"
                                                        value="{{ old('fleet_capacity', $vendor->fleet_capacity) }}" />
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Quantity</label>
                                                    <input name="quantity" type="number" class="form-control"
                                                        value="{{ old('quantity', $vendor->quantity) }}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Supplier Section --}}
                    <div class="border p-4 rounded client-add-box mt-4">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Supplier</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Select Supplier</label>
                                <select name="supplier" class="form-select">
                                    <option value="">-- Select Supplier --</option>
                                    <option value="Supplier 1" {{ old('supplier', $vendor->supplier) == 'Supplier 1' ? 'selected' : '' }}>Supplier 1</option>
                                    <option value="Supplier 2" {{ old('supplier', $vendor->supplier) == 'Supplier 2' ? 'selected' : '' }}>Supplier 2</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Vehicle Type</label>
                                <input name="vehicle_type" type="text" class="form-control"
                                    value="{{ old('vehicle_type', $vendor->vehicle_type) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">PAN No</label>
                                <input name="pan_no" type="text" class="form-control"
                                    value="{{ old('pan_no', $vendor->pan_no) }}" />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">% Of TDS Applicable</label>
                                <input name="tds_applicable" type="number" step="0.01" class="form-control"
                                    value="{{ old('tds_applicable', $vendor->tds_applicable) }}" />
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit px-4">Update</button>
                        <a href="{{ route('vendor') }}" class="btn btn-clear px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function toggleFleetInputs(enable) {
                $("#fleetInputs input").prop("disabled", !enable);
            }

            const initialValue = $('input[name="add_fleet"]:checked').val();
            toggleFleetInputs(initialValue === "1");

            $('input[name="add_fleet"]').on('change', function() {
                toggleFleetInputs($(this).val() === "1");
            });
        });
    </script>
@endsection
