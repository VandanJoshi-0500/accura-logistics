@extends('admin.layouts.app')

@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Client Edit
            </p>
            <div class="delivery-challan-top-title-container1">
                <div class="export-addnew-btn0-container-back-btn">
                    <a href="{{ route('client') }}" class="float-right d-flex">
                        Go Back
                    </a>
                </div>
            </div>

            <form class="challan-add-main-right-container py-3" action="{{ route('client.update', $client->id) }}"
                method="POST">
                @csrf
                <div class="border p-4 rounded client-add-box">
                    <h4 class="fw-bold mb-4 pb-2 border-bottom">Client Edit</h4>

                    <div class="row">

                        <div class="mb-3 col-md-6">
                            <label class="form-label">Company Name
                                <span class="text-danger">*</span>
                            </label>
                            <input name="company_name" class="form-control"
                                value="{{ old('company_name', $client->company_name) }}" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Contact Person Name <span class="text-danger"> <span
                                        class="text-danger">*</span></span></label>
                            <input name="client_personal_name" class="form-control"
                                value="{{ old('client_personal_name', $client->client_personal_name) }}" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Phone No. <span class="text-danger"> <span
                                        class="text-danger">*</span></span></label>
                            <input name="client_phone" class="form-control"
                                value="{{ old('client_phone', $client->client_phone) }}" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Email</label>
                            <input name="client_email" class="form-control" type="email"
                                value="{{ old('client_email', $client->client_email) }}" />

                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">GST No. <span class="text-danger"> <span
                                        class="text-danger">*</span></span></label>
                            <input name="gst_no" class="form-control" value="{{ old('gst_no', $client->gst_no) }}" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">PAN Card No. <span class="text-danger"> <span
                                        class="text-danger">*</span></span></label>
                            <input name="pan_no" class="form-control" value="{{ old('pan_no', $client->pan_no) }}" />
                        </div>

                        <div class="mb-3 col-md-6">
                            <label class="form-label">GST Applicable of Not <span class="text-danger"> <span
                                        class="text-danger">*</span></span></label>
                            <div class="d-flex gap-3">

                                <!-- GST applicable radio -->
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentTerms" id="paymentYes"
                                        value="Yes" {{ $client->gst_applicable == 1 ? 'checked' : '' }} />
                                    <label class="form-check-label" for="paymentYes">Yes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentTerms" id="paymentNo"
                                        value="No" {{ $client->gst_applicable == 0 ? 'checked' : '' }} />
                                    <label class="form-check-label" for="paymentNo">No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="border p-4 rounded client-add-box">
                    <h4 class="fw-bold mb-4 pb-2 border-bottom">Billing Address</h4>
                    <div>
                        <div class=" mb-4 border-bottom border-1 pb-3">
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label"> Person Name <span class="text-danger"> <span
                                                    class="text-danger">*</span></span></label>
                                        <input name="billing_person_name" class="form-control" type="text"
                                            value="{{ old('billing_person_name', $client->billing_person_name) }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Phone No. <span class="text-danger"> <span
                                                    class="text-danger">*</span></span></label>
                                        <input name="billing_phone" class="form-control" type="text"
                                            value="{{ old('billing_phone', $client->billing_phone) }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Email</label>
                                        <input name="billing_email" type="email" class="form-control"
                                            value="{{ old('billing_email', $client->billing_email) }}" />
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Address <span class="text-danger">*</span></label>
                                        <input name="billing_address" class="form-control"
                                            placeholder="Street, Area, etc."
                                            value="{{ old('billing_address', $client->billing_address) }}" />
                                    </div>


                                    <div class="col-md-3">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <select name="city" class="form-select" defaultValue="">
                                            <option value="">
                                                Select City
                                            </option>
                                            <option value="Mumbai"
                                                {{ old('city', $client->city ?? '') == 'Mumbai' ? 'selected' : '' }}>
                                                Mumbai
                                            </option>
                                            <option value="Delhi"
                                                {{ old('city', $client->city ?? '') == 'Delhi' ? 'selected' : '' }}>
                                                Delhi
                                            </option>
                                            <option value="Bangalore"
                                                {{ old('city', $client->city ?? '') == 'Bangalore' ? 'selected' : '' }}>
                                                Bangalore
                                            </option>
                                            <option value="Chennai"
                                                {{ old('city', $client->city ?? '') == 'Chennai' ? 'selected' : '' }}>
                                                Chennai
                                            </option>
                                        </select>
                                    </div>


                                    <div class="col-md-3">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <input name="state" class="form-control" placeholder="State"
                                        value="{{ old('state', $client->state) }}" />
                                        {{-- <select name="state" class="form-select" defaultValue=""> --}}
                                            {{-- <option value="">
                                                Select State
                                            </option> --}}
                                            {{-- <option value="Maharashtra"
                                                {{ old('state', $client->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>
                                                Maharashtra
                                            </option>
                                            <option value="Rajasthan"
                                                {{ old('state', $client->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>
                                                Rajasthan
                                            </option>
                                            <option value="Gujrat"
                                                {{ old('state', $client->state ?? '') == 'Gujrat' ? 'selected' : '' }}>
                                                Gujrat
                                            </option>
                                            <option value="Punjab"
                                                {{ old('state', $client->state ?? '') == 'Punjab' ? 'selected' : '' }}>
                                                Punjab
                                            </option> --}}
                                        </select>
                                    </div>



                                    <div class="col-md-3">
                                        <label class="form-label">Pin Code <span class="text-danger">*</span></label>
                                        <input name="postal_code" class="form-control" placeholder="e.g. 400001"
                                            value="{{ old('postal_code', $client->postal_code) }}" />
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <select name="country" class="form-select" defaultValue="">
                                            <option value="" disabled>
                                                Select Country
                                            </option>

                                            <option value="India"
                                                {{ old('state', $client->country ?? '') == 'India' ? 'selected' : '' }}>
                                                India
                                            </option>
                                            {{-- <option value="United States"
                                                {{ old('state', $client->country ?? '') == 'United States' ? 'selected' : '' }}>
                                                United States
                                            </option>
                                            <option value="United Kingdom"
                                                {{ old('state', $client->country ?? '') == 'United Kingdom' ? 'selected' : '' }}>
                                                United Kingdom
                                            </option>
                                            <option value="Canada"
                                                {{ old('state', $client->country ?? '') == 'Canada' ? 'selected' : '' }}>
                                                Canada
                                            </option> --}}
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Payment Terms <span class="text-danger">*</span></label>
                                        <select class="form-select" name="payment_terms" required>
                                            <option value="" disabled
                                                {{ old('payment_terms', $client->payment_terms ?? '') == '' ? 'selected' : '' }}>
                                                Select Payment Terms
                                            </option>
                                            <option value="due on receipt"
                                                {{ old('payment_terms', $client->payment_terms ?? '') == 'due on receipt' ? 'selected' : '' }}>
                                                Due on Receipt
                                            </option>
                                            <option value="advance"
                                                {{ old('payment_terms', $client->payment_terms ?? '') == 'advance' ? 'selected' : '' }}>
                                                Advance
                                            </option>
                                            <option value="15 days credit"
                                                {{ old('payment_terms', $client->payment_terms ?? '') == '15 days credit' ? 'selected' : '' }}>
                                                15 Days Credit
                                            </option>
                                            <option value="30 days credit"
                                                {{ old('payment_terms', $client->payment_terms ?? '') == '30 days credit' ? 'selected' : '' }}>
                                                30 Days Credit
                                            </option>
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
                    <button type="reset" class="btn btn-clear px-4">
                        Clear
                    </button>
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
