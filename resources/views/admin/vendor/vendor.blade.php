@extends('admin.layouts.app')
@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Vendor
            </p>
            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Vendor</h3>
                    </div>
                    <div class="make-list-btns">
                        <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" placeholder="Search ..." />
                        </div>
                        {{-- <button class="import-btn">
                            <i class="fa-solid fa-download"></i> Import
                        </button>
                        <button class="export-btn"> <i class="fa-solid fa-upload"></i> Export
                        </button> --}}
                        <a class='addurl' href="{{ route('add.vendor') }}">
                            <button class="add-btn">
                                <i class="fa-solid fa-plus"></i> Add Vendor
                            </button>
                        </a>
                    </div>
                </div>

                <!-- {/* list */} -->
                <div class="mt-3">

                    <table id="vendorTable" class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Company Name</th>
                                <th>Contact Person Name</th>
                                <th>Contact Person Address</th>
                                <th>Phone No.</th>
                                <th>City</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>

                        {{-- <tbody>
                            @foreach ($vendors as $vendor)
                                <tr>
                                    <td>{{ $vendor->company_name }}</td>
                                    <td>{{ $vendor->contact_person_name }}</td>
                                    <td>{{ $vendor->address }}</td>
                                    <td>{{ $vendor->phone_no }}</td>
                                    <td>{{ $vendor->city }}</td>
                                    <td class="text-center">
                                        <a class='addurl' href="{{ route('edit.vendor', $vendor->id) }}">
                                            <button class="btn btn-sm me-1"><i class="fas fa-pen"></i></button>
                                        </a>
                                        <button class="btn btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody> --}}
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
            // ✅ Initialize DataTable
            var table = $('#vendorTable').DataTable({
                processing: true,
                ajax: '{{ route('vendors.data') }}',
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'contact_person_name',
                        name: 'contact_person_name'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'phone_no',
                        name: 'phone_no'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            let editUrl = '{{ route('edit.vendor', ':id') }}';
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
                if (confirm('Are you sure you want to delete this vendor?')) {
                    $.ajax({
                        url: '{{ route('vendors.delete', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                table.ajax.reload();
                            } else {
                                alert('Failed to delete vendor.');
                            }
                        },
                        error: function() {
                            alert('Error deleting vendor.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
