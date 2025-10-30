@extends('admin.layouts.app')

@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Driver
            </p>

            @if (session('success'))
                <div class="alert alert-success mt-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Driver</h3>
                    </div>
                    <div class="make-list-btns">
                        {{-- <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" placeholder="Search ..." />
                        </div> --}}
                        <a class='addurl' href="{{ route('driver.import') }}">
                            <button class="add-btn" id="goToAddClient">
                                <i class="fa-solid fa-download"></i> Import Drivers
                            </button>
                        </a>

                        <form action="{{ route('driver.exportCsv') }}" method="GET">
                            <a class='addurl' href="#">
                                <button class="export-btn">
                                    <i class="fa-solid fa-upload" ></i> Export Drivers
                                </button>
                            </a>
                        </form>


                        <a class='addurl' href="{{ route('add.driver') }}">
                            <button class="add-btn">
                                <i class="fa-solid fa-plus"></i> Add Driver
                            </button>
                        </a>
                        {{-- <button class="add-btn" id="goToAddDriver">
                            <i class="fa-solid fa-plus" ></i> Add Driver
                        </button> --}}
                    </div>
                </div>

                <!-- {/* Table */} -->
                <div class="mt-3">
                    <table id="driverTable" class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>DL Expiry Date</th>
                                <th>Aadhar No.</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection


@section('script')
<!-- Include jQuery and DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            // Timeout for Success Message
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);


            // ✅ Initialize DataTable
            var table = $('#driverTable').DataTable({
                processing: true,
                ajax: '{{ route('drivers.data') }}',
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'driver_name',
                        name: 'driver_name'
                    },
                    {
                        data: 'phone_no',
                        name: 'phone_no'
                    },
                    {
                        data: 'dl_expiry',
                        name: 'dl_expiry'
                    },
                    {
                        data: 'aadhar_no',
                        name: 'aadhar_no'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            let editUrl = '{{ route('edit.driver', ':id') }}';
                            editUrl = editUrl.replace(':id', id);

                            return `
                            <a class='addurl' href="${editUrl}">
                                <button class="btn btn-sm me-1"><i class="fas fa-pen"></i></button>
                            </a>
                            <button class="btn btn-sm btn-delete" data-id="${id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // ✅ Custom search
            $('#customSearch').keyup(function() {
                table.search($(this).val()).draw();
            });

            // ✅ Delete via AJAX
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                if (confirm('Are you sure you want to delete this driver?')) {
                    $.ajax({
                        url: '{{ route('drivers.delete', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                table.ajax.reload();
                            } else {
                                alert('Failed to delete driver.');
                            }
                        },
                        error: function() {
                            alert('Error deleting driver.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
