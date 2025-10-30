@extends('admin.layouts.app')

@section('content')
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Add-Vendor
            </p>

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Add Vendor</h3>
                    </div>
                    <div class="make-list-btns">
                        <div class="export-addnew-btn0-container-back-btn">
                            <a href="{{ route('vendor') }}" class="float-right d-flex">Go Back</a>
                        </div>
                    </div>
                </div>

                <form class="challan-add-main-right-container py-3" method="POST" action="{{ route('vendor.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    {{-- Vendor Details --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Vendor</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Company Name<span class="text-danger">*</span></label>
                                <input name="company_name" class="form-control" required placeholder="Enter Company Name" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Contact Person Name<span class="text-danger">*</span></label>
                                <input name="contact_person_name" class="form-control" required
                                    placeholder="Enter Contact Person Name" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Phone No.<span class="text-danger">*</span></label>
                                <input name="phone_no" class="form-control" required placeholder="Enter Phone No." />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Mobile No. (Optional)</label>
                                <input name="mobile_no" class="form-control" placeholder="Enter Mobile No." />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Email ID</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email ID" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" placeholder="Enter Address" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">State</label>
                                <select name="state" class="form-select">
                                    <option value="">-- Select State --</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">City</label>
                                <select name="city" class="form-select">
                                    <option value="">-- Select City --</option>
                                    <option value="Ahmedabad">Ahmedabad</option>
                                    <option value="Surat">Surat</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control" placeholder="Enter Pincode" />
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
                                    <option value="Due On Receipt">Due On Receipt</option>
                                    <option value="Advance">Advance</option>
                                    <option value="15 Days Credit">15 Days Credit</option>
                                    <option value="30 Days Credit">30 Days Credit</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">GST No</label>
                                <input type="text" name="gst_no" class="form-control" placeholder="Enter GST No." />
                            </div>
                        </div>
                    </div>

                    {{-- Fleet Section --}}
                    {{-- <div class="border p-4 rounded client-add-box mt-4">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Fleet</h4>
                        <div class="row">
                            <div class="col-md-6 mb-3 d-flex gap-3 align-items-center">
                                <label>Do You Want To Add Fleet?</label>
                                <label class="d-flex align-items-center gap-2">
                                    <input type="radio" name="add_fleet" value="1" id="yesOption" />
                                    Yes
                                </label>
                                <label class="d-flex align-items-center gap-2">
                                    <input type="radio" name="add_fleet" value="0" id="noOption" checked />
                                    No
                                </label>
                            </div>

                            <div id="fleetInputs" class="col-md-12" style="display: none;">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fleet Size (Ft.)</label>
                                        <input name="fleet_size" type="number" class="form-control" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fleet Capacity (Ton)</label>
                                        <input name="fleet_capacity" type="number" class="form-control" />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Quantity</label>
                                        <input name="quantity" type="number" class="form-control" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Fleet</h4>
                        <div class="row">
                            <div class="mb-4 border-bottom border-1 pb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-6">
                                            <div class="mb-3 d-flex gap-3 align-items-center">
                                                <label>Do You Want To Add Fleet</label>
                                                <label class="d-flex align-items-center gap-2">
                                                    {{-- <input type="radio" name="yesno" value="yes" id="yesOption">
                                                    Yes --}}
                                                    <input type="radio" name="add_fleet" value="1"
                                                        id="yesOption" />
                                                    Yes
                                                </label>
                                                <label class="d-flex align-items-center gap-2">
                                                    {{-- <input type="radio" name="yesno" value="no" id="noOption"
                                                        checked>
                                                    No --}}
                                                    <input type="radio" name="add_fleet" value="0" id="noOption"
                                                        checked />
                                                    No
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Input Fields -->
                                        <div id="fleetInputs" class="col-md-12 mt-3">
                                            <div class="row col-md-12 mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">
                                                        Fleet Size (Ft.) <span class="text-danger">*</span>
                                                    </label>
                                                    <input name="fleet_size" type="number" class="form-control" />
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">
                                                        Fleet Capacity (Ton) <span class="text-danger">*</span>
                                                    </label>
                                                    <input name="fleet_capacity" type="number" class="form-control" />
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">
                                                        Quantity <span class="text-danger">*</span>
                                                    </label>
                                                    <input name="quantity" type="number" class="form-control" />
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
                                    <option value="">-- Select Supplier -- </option>
                                    <option value="Supplier 1">Supplier 1</option>
                                    <option value="Supplier 2">Supplier 2</option>
                                    <option value="Supplier 3">Supplier 3</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Vehicle Type</label>
                                <input name="vehicle_type" type="text" class="form-control"
                                    placeholder="Vehicle Type" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">PAN No</label>
                                <input name="pan_no" type="text" class="form-control" placeholder="Enter PAN No" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">% Of TDS Applicable</label>
                                <input name="tds_applicable" type="number" step="0.01" class="form-control"
                                    placeholder="% Of TDS Applicable" />
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit px-4">Submit</button>
                        <button type="reset" class="btn btn-clear px-4">Clear</button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            // Function to enable or disable the fleet input fields
            function toggleFleetInputs(enable) {
                $("#fleetInputs input").prop("disabled", !enable);
            }

            // Default: if "No" (0) is checked at page load, disable inputs
            const initialValue = $('input[name="add_fleet"]:checked').val();
            toggleFleetInputs(initialValue === "1");

            // On change of radio buttons
            $('input[name="add_fleet"]').on('change', function() {
                const selectedValue = $('input[name="add_fleet"]:checked').val();
                toggleFleetInputs(selectedValue === "1");
            });
        });
    </script>
@endsection
