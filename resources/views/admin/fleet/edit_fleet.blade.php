@extends('admin.layouts.app')

@section('content')
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Edit Fleet
            </p>

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Edit Fleet</h3>
                    </div>
                    <div class="make-list-btns">
                        <a class='addurl' href="{{ route('fleet') }}">
                            <button type="button" class="export-btn">Go Back</button>
                        </a>
                    </div>
                </div>

                <form action="{{ route('fleet.update', $fleet->id) }}" method="POST" enctype="multipart/form-data" class="py-3">
                    @csrf

                    {{-- ================= Fleet Details ================= --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Fleet</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Fleet No. / Vehicle No. <span class="text-danger">*</span></label>
                                <input name="vehicle_no" value="{{ old('vehicle_no', $fleet->vehicle_no) }}"
                                    class="form-control">

                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                                <input name="brand_no" value="{{ old('brand_no', $fleet->brand_no) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Fleet Size (Mt.) <span class="text-danger">*</span></label>
                                <input name="fleet_size" value="{{ old('fleet_size', $fleet->fleet_size) }}" class="form-control">
                                
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Fleet Capacity (Ton) <span class="text-danger">*</span></label>
                                <input name="fleet_capacity" value="{{ old('fleet_capacity', $fleet->fleet_capacity) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Type Of Fleet <span class="text-danger">*</span></label>
                                <input name="type_of_fleet" value="{{ old('type_of_fleet', $fleet->type_of_fleet) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Types Of Carrying Material <span
                                        class="text-danger">*</span></label>
                                <input name="carried_material" value="{{ old('carried_material', $fleet->carried_material) }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    {{-- ================= RTO Section ================= --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">RTO</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">RTO Permit</label>
                                    <select name="rto_permit" class="form-select">
                                        <option value="">-- RTO Permit --</option>
                                        <option value="Local Permit (Gujarat Only)"
                                            {{ old('rto_permit', $fleet->rto_permit) == 'Local Permit (Gujarat Only)' ? 'selected' : '' }}>
                                            Local Permit (Gujarat Only)</option>
                                        <option value="National Permit"
                                            {{ old('rto_permit', $fleet->rto_permit) == 'National Permit' ? 'selected' : '' }}>
                                            National Permit</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">RTO Permit Expire Date <span class="text-danger">*</span></label>
                                <input type="date" name="rto_expire_date" value="{{ old('rto_expire_date', $fleet->rto_expire_date) }}" class="form-control">
                                {{-- <input type="date" name="rto_expire_date" value="{{ old('rto_expire_date') }}"
                                    class="form-control">
                                @error('rto_expire_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Upload RTO Permit (jpg, jpeg, png, pdf)</label>
                                <input type="file" name="rto_permit_image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                @error('rto_permit_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                @if ($fleet->rto_permit_image)
                                    <p class="mt-2">Current RTO Permit:
                                        <a href="{{ asset('storage/app/public/' . $fleet->rto_permit_image) }}"
                                            target="_blank">View</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ================= PUC Section ================= --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">PUC</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">PUC No. <span class="text-danger">*</span></label>
                                <input name="puc_no" value="{{ old('puc_no', $fleet->puc_no) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">PUC Expire Date <span class="text-danger">*</span></label>
                                <input type="date" name="puc_expire_date" value="{{ old('puc_expire_date', $fleet->puc_expire_date) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Upload PUC (jpg, jpeg, png, pdf)</label>
                                <input type="file" name="puc_image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                @error('puc_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                @if ($fleet->puc_image)
                                    <p class="mt-2">Current PUC:
                                        <a href="{{ asset('storage/app/public/' . $fleet->puc_image) }}"
                                            target="_blank">View</a>
                                    </p>
                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- ================= Insurance Section ================= --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Insurance</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Insurance No. <span class="text-danger">*</span></label>
                                <input name="insurence_no" value="{{ old('insurence_no', $fleet->insurence_no) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Insurance Expire Date <span class="text-danger">*</span></label>
                                <input type="date" name="insurence_expire_date" value="{{ old('insurence_expire_date', $fleet->insurence_expire_date) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Upload Insurance (jpg, jpeg, png, pdf)</label>
                                <input type="file" name="insurence_image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                @error('insurence_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                @if ($fleet->insurence_image)
                                    <p class="mt-2">Current Insurance:
                                        <a href="{{ asset('storage/app/public/' . $fleet->insurence_image) }}"
                                            target="_blank">View</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ================= Fitness Section ================= --}}
                    <div class="border p-4 rounded client-add-box">
                        <h4 class="fw-bold mb-4 pb-2 border-bottom">Fitness</h4>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Fitness No. <span class="text-danger">*</span></label>
                                <input name="fitness_no" value="{{ old('fitness_no', $fleet->fitness_no) }}" class="form-control">
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Fitness Expire Date <span class="text-danger">*</span></label>
                                <input type="date" name="fitness_expire_date" value="{{ old('fitness_expire_date', $fleet->fitness_expire_date) }}" class="form-control">
                                {{-- <input type="date" name="fitness_expire_date"
                                    value="{{ old('fitness_expire_date') }}" class="form-control">
                                @error('fitness_expire_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label">Upload Fitness Certificate (jpg, jpeg, png, pdf)</label>
                                <input type="file" name="fitness_image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                @error('fitness_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                @if ($fleet->fitness_image)
                                    <p class="mt-2">Current Fitness Certificate:
                                        <a href="{{ asset('storage/app/public/' . $fleet->fitness_image) }}"
                                            target="_blank">View</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ================= Submit Buttons ================= --}}
                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit px-4">Update</button>
                        <button type="reset" class="btn btn-clear px-4">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
