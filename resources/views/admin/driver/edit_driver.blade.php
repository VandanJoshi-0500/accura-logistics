@extends('admin.layouts.app')

@section('content')
<!-- MAIN CONTENT -->
<main id="mainContent" class="container-fluid main-content">
    <div class="main-content">
        <p class="main-container-title"> Dashboard
            <i class="fa-solid fa-angles-right"></i>
            Master
            <i class="fa-solid fa-angles-right"></i> Edit Driver
        </p>
        <div class="delivery-challan-top-title-container1">
            <div class="export-addnew-btn0-container-back-btn">
                <a href="{{ route('driver') }}" class="float-right d-flex">
                    Go Back
                </a>
            </div>
        </div>

        <form class="challan-add-main-right-container py-3" method="POST" action="{{ route('driver.update', $driver->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="border p-4 rounded client-add-box">
                <h4 class="fw-bold mb-4 pb-2 border-bottom">Edit Driver</h4>

                <div class="row">
                    <!-- Driver Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Driver Name <span class="text-danger">*</span></label>
                        <input name="driver_name" class="form-control" placeholder="Enter Driver Name"
                            value="{{ old('driver_name', $driver->driver_name) }}" />
                    </div>

                    <!-- Phone No -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone No. <span class="text-danger">*</span></label>
                        <input name="phone_no" class="form-control" placeholder="Enter Phone No."
                            value="{{ old('phone_no', $driver->phone_no) }}" />
                    </div>

                    <!-- Mobile No -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile No. (Optional)</label>
                        <input name="mobile_no" class="form-control" placeholder="Enter Mobile No."
                            value="{{ old('mobile_no', $driver->mobile_no) }}" />
                    </div>

                    <!-- Salary -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary Per Month <span class="text-danger">*</span></label>
                        <input type="number" name="salary" placeholder="Enter Salary Per Month" class="form-control"
                            value="{{ old('salary', $driver->salary) }}" />
                    </div>

                    <!-- Driving Licence -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Upload Driving Licence</label>
                        <input type="file" class="form-control" name="dl_image" />
                        @if($driver->dl_image)
                            <p class="mt-2">Current DL: 
                                <a href="{{ asset('storage/app/public/' . $driver->dl_image) }}" target="_blank">View</a>
                            </p>
                        @endif
                    </div>

                    <!-- DL Expiry -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">DL Expiry Date <span class="text-danger">*</span></label>
                        <input type="date" name="dl_expiry" class="form-control"
                            value="{{ old('dl_expiry', $driver->dl_expiry) }}" />
                    </div>

                    <!-- Aadhar Image -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Upload Aadhar Card</label>
                        <input type="file" class="form-control" name="aadhar_image" />
                        @if($driver->aadhar_image)
                            <p class="mt-2">Current Aadhar: 
                                <a href="{{ asset('storage/app/public/' . $driver->aadhar_image) }}" target="_blank">View</a>
                            </p>
                        @endif
                    </div>

                    <!-- Aadhar No -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Aadhar No. <span class="text-danger">*</span></label>
                        <input type="number" name="aadhar_no" placeholder="Enter Aadhar No." class="form-control"
                            value="{{ old('aadhar_no', $driver->aadhar_no) }}" />
                    </div>

                    <!-- Bank Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                        <input type="text" name="bank_name" placeholder="Enter Bank Name" class="form-control"
                            value="{{ old('bank_name', $driver->bank_name) }}" />
                    </div>

                    <!-- Account Number -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Number <span class="text-danger">*</span></label>
                        <input type="number" name="account_number" placeholder="Enter Account Number" class="form-control"
                            value="{{ old('account_number', $driver->account_number) }}" />
                    </div>

                    <!-- Account Holder Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" name="account_holder_name" placeholder="Enter Account Holder Name" class="form-control"
                            value="{{ old('account_holder_name', $driver->account_holder_name) }}" />
                    </div>

                    <!-- IFSC Code -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                        <input type="text" name="ifsc_code" placeholder="Enter IFSC Code" class="form-control"
                            value="{{ old('ifsc_code', $driver->ifsc_code) }}" />
                    </div>

                    <!-- Branch Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" name="branch_name" placeholder="Enter Branch Name" class="form-control"
                            value="{{ old('branch_name', $driver->branch_name) }}" />
                    </div>

                    <!-- Driver Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Driver Type</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="driver_type" id="driverTypeHired" value="Hired"
                                    {{ old('driver_type', $driver->driver_type) == 'Hired' ? 'checked' : '' }} />
                                <label class="form-check-label" for="driverTypeHired">Hired</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="driver_type" id="driverTypeOwn" value="Own"
                                    {{ old('driver_type', $driver->driver_type) == 'Own' ? 'checked' : '' }} />
                                <label class="form-check-label" for="driverTypeOwn">Own</label>
                            </div>
                        </div>
                    </div>

                    <!-- Reference Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Driver Reference Person Name <span class="text-danger">*</span></label>
                        <input type="text" name="reference_person_name" placeholder="Enter Driver Reference Person Name" class="form-control"
                            value="{{ old('reference_person_name', $driver->reference_person_name) }}" />
                    </div>

                    <!-- Reference Number -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Driver's Reference Person Mobile No. <span class="text-danger">*</span></label>
                        <input type="text" name="reference_person_number" placeholder="Driver's Reference Person Mobile No." class="form-control"
                            value="{{ old('reference_person_number', $driver->reference_person_number) }}" />
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn btn-submit px-4">Update</button>
                <button type="reset" class="btn btn-clear px-4">Clear</button>
            </div>
        </form>
    </div>
</main>
@endsection
