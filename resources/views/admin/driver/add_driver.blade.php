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
                    <a href="{{ route('driver') }}" class="float-right d-flex">
                        Go Back
                    </a>
                </div>
            </div>

        <form class="challan-add-main-right-container py-3" method="POST" action="{{ route('driver.store') }}" enctype="multipart/form-data">
        @csrf
            <div class="border p-4 rounded client-add-box">
              <h4 class="fw-bold mb-4 pb-2 border-bottom">Add Driver</h4>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Driver Name <span class="text-danger">*</span></label>
                  <input name="driver_name" class="form-control" placeholder="Enter Driver Name" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Phone No. <span class="text-danger">*</span></label>
                  <input name="phone_no" class="form-control" placeholder="Enter Phone No." />
                    
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Mobile No. (Optional)</label>
                  <input name="mobile_no" class="form-control" placeholder="Enter Mobile No." />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Salary Per Month <span class="text-danger">*</span></label>
                  <input type="number" name="salary" placeholder="Enter Salary Per Month"  class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Upload Driving Licence <span class="text-danger">*</span></label>
                  <input type="file" class="form-control" name="dl_image" />
                 
                    {{-- <div class="mt-2">
                     
                        <img
                          src={URL.createObjectURL(dlFile)}
                          alt="DL Preview"
                          height="100"
                          style= "display: block;"
                        />
                     
                        <a
                          href={URL.createObjectURL(dlFile)}
                          target="_blank"
                          rel="noopener noreferrer"
                        >
                          {dlFile.name}
                        </a>
                    
                      <button
                        type="button"
                        class="btn btn-sm btn-danger ms-2"
                      >
                        Delete
                      </button>
                    </div> --}}
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">DL Expiry Date <span class="text-danger">*</span></label>
                  <input type="date" name="dl_expiry" class="form-control" />
                </div>
                
                <div class="col-md-6 mb-3">
                  <label class="form-label">Upload Aadhar Card <span class="text-danger">*</span></label>
                  <input type="file" class="form-control" name="aadhar_image" />
                  
                    {{-- <div class="mt-2">
                        <img
                          src={URL.createObjectURL(aadharFile)}
                          alt="Aadhar Preview"
                          height="100"
                          style="display: block;"
                        />
                        <a
                          href={URL.createObjectURL(aadharFile)}
                          target="_blank"
                          rel="noopener noreferrer"
                        >
                          {aadharFile.name}
                        </a>
                      <button
                        type="button"
                        class="btn btn-sm btn-danger ms-2"
                      >
                        <i class="fas fa-close"></i>
                      </button>
                    </div> --}}
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Aadhar No. <span class="text-danger">*</span></label>
                  <input type="number" name="aadhar_no" placeholder="Enter Aadhar No." class="form-control" />
                </div>
                
                <div class="col-md-6 mb-3">
                  <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                  <input type="text" name="bank_name" placeholder="Enter Bank Name" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Account Number <span class="text-danger">*</span></label>
                  <input type="number" name="account_number" placeholder="Enter Account Number" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                  <input type="text" name="account_holder_name" placeholder="Enter Account Holder Name" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                  <input type="text" name="ifsc_code" placeholder="Enter IFSC Code" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                  <input type="text" name="branch_name" placeholder="Enter Branch Name" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Driver Type</label>
                  <div class="d-flex gap-4">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="driver_type" id="driverTypeHired" value="Hired" />
                      <label class="form-check-label" htmlFor="driverTypeHired">
                        Hired
                      </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="driver_type" id="driverTypeOwn" value="Own" />
                      <label class="form-check-label" htmlFor="driverTypeOwn">
                        Own
                      </label>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Driver Reference Person Name <span class="text-danger">*</span></label>
                  <input type="text" name="reference_person_name" placeholder="Enter Driver Reference Person Name" class="form-control" />
                </div>  
                <div class="col-md-6 mb-3">
                  <label class="form-label">Driver's Referance Person Mobile No. <span class="text-danger">*</span></label>
                  <input type="text" name="reference_person_number" placeholder="Driver's Referance Person Mobile No." class="form-control" />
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
        </div>
    </main>
@endsection


@section('script')
{{-- <script>
  document.getElementById("goToAddDriver").onclick = function () {
    window.location.href = "./driver-add.html";
  };
</script> --}}
@endsection
