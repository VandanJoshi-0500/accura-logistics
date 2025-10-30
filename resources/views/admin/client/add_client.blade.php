@extends('admin.layouts.app')
@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title"> Dashboard
                <i class="fa-solid fa-angles-right"></i>
                Master
                <i class="fa-solid fa-angles-right"></i> Client Add
            </p>
            <div class="delivery-challan-top-title-container1">
                <div class="export-addnew-btn0-container-back-btn">
                    <a href="{{ route('client') }}" class="float-right d-flex">
                        Go Back
                    </a>
                </div>
            </div>

            <form class="challan-add-main-right-container py-3" action="{{ route('client.store') }}" method="POST">
                @csrf
                <div class="border p-4 rounded client-add-box">
                    <h4 class="fw-bold mb-4 pb-2 border-bottom">Client Add</h4>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Company Name
                                <span class="text-danger">
                                    <span class="text-danger">*</span>
                                </span>
                            </label>
                            <input name="company_name" class="form-control" placeholder="Enter Company Name"/>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Contact Person Name
                                <span class="text-danger">
                                    <span class="text-danger">*</span>
                                </span>
                            </label>
                            <input name="client_personal_name" class="form-control" placeholder="Enter Contact Person Name"/>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Phone No.
                                <span class="text-danger">
                                    <span class="text-danger">*</span>
                                </span>
                            </label>
                            <input name="client_phone" class="form-control" placeholder="Enter Phone No." />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Email
                            </label>
                            <input name="client_email" type="email" class="form-control" placeholder="Enter Email"/>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                GST No.
                                <span class="text-danger">
                                    <span class="text-danger">*</span>
                                </span>
                            </label>
                            <input name="gst_no" class="form-control" placeholder="Enter Gst No."/>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                PAN Card No.
                                <span class="text-danger">
                                    <span class="text-danger">*</span>
                                </span>
                            </label>
                            <input name="pan_no" class="form-control" placeholder="Enter Pan No."/>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                GST Applicable or Not
                                <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gst_applicable" id="gstYes"
                                        value="1" />
                                    <label class="form-check-label" for="gstYes">
                                        Yes
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gst_applicable" id="gstNo"
                                        value="0" />
                                    <label class="form-check-label" for="gstNo">
                                        No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border p-4 rounded client-add-box">
                    <h4 class="fw-bold mb-4 pb-2 border-bottom">
                        Billing Address
                    </h4>
                    <div>
                        <div class=" mb-4 border-bottom border-1 pb-3">
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Person Name
                                            <span class="text-danger">
                                                <span class="text-danger">*</span>
                                            </span>
                                        </label>
                                        <input class="form-control" name="billing_person_name"
                                            placeholder="Enter full name" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Phone No.
                                            <span class="text-danger">
                                                <span class="text-danger">*</span>
                                            </span>
                                        </label>
                                        <input class="form-control" name="billing_phone" placeholder="e.g. 9876543210" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Email
                                        </label>
                                        <input type="email" class="form-control" name="billing_email"
                                            placeholder="e.g. user@gmail.com" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Address
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" name="billing_address"
                                            placeholder="Street, Area, etc." />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            City
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" name="city" placeholder="e.g. Mumbai" />
                                    </div>
                                    {{-- <div class="col-md-3">
                                        <label class="form-label">
                                            State
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="state" class="form-select" defaultValue="" required>
                                            <option value=""> Select State </option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Gujrat">Gujrat</option>
                                            <option value="Rajasthan">Rajasthan</option>
                                            <option value="Punjab">Punjab</option>
                                        </select>
                                    </div> --}}
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            State
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" name="state" required placeholder="e.g. Gujrat" />
                                        {{-- <select name="state" class="form-select" defaultValue="" required>
                                            <option value=""> Select State </option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Gujrat">Gujrat</option>
                                            <option value="Rajasthan">Rajasthan</option>
                                            <option value="Punjab">Punjab</option>
                                        </select> --}}
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Pin Code
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" name="postal_code" placeholder="e.g. 400001" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Country
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="country" class="form-select" defaultValue="">
                                            <option value=""> Select Country </option>
                                            <option value="India">India</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Payment Terms
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="payment_terms" class="form-select" defaultValue="">
                                            <option value="" disabled> Select Payment Terms </option>
                                            <option value="due on receipt">Due on Receipt</option>
                                            <option value="advance">Advance</option>
                                            <option value="15 days credit">15 Days Credit</option>
                                            <option value="30 days credit">30 Days Credit</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-submit px-4">
                        Submit
                    </button>
                    <button type="reset" class="btn btn-clear px-4"> Clear </button>
                </div>
            </form>
        </div>
    </main>
@endsection
@section('script')
    <script>
        document.getElementById("goToAddClient").onclick = function() {
            window.location.href = "./client-master-add.html";
        };
    </script>
@endsection
