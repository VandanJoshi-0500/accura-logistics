@extends('admin.layouts.app')

@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Import Client
            </p>
            <div class="delivery-challan-top-title-container1">
                <div class="export-addnew-btn0-container-back-btn">
                    <a href="{{ route('client') }}" class="float-right d-flex">
                        Go Back
                    </a>
                </div>
            </div>

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Client Import</h3>
                    </div>
                </div>
            </div>


            @if (session('success'))
                <div class="alert alert-success mt-2">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-2">{{ session('error') }}</div>
            @endif



            <form action="{{ route('client.importCsv') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <input type="file" name="csv_file" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="importbtn">Import CSV</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection


@section('script')
    
@endsection
