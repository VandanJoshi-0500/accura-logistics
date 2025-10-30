@extends('admin.layouts.app')
@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Fleet
            </p>
            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Fleet</h3>
                    </div>

                    <div class="make-list-btns">
                        {{-- <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" placeholder="Search ..." />
                        </div> --}}

                        {{-- <a class='addurl' href="#">
                            <button class="import-btn">
                                <i class="fa-solid fa-download"></i> Import
                            </button>
                        </a>

                        <a class='addurl' href="#">
                            <button class="export-btn">
                                <i class="fa-solid fa-upload"></i> Export
                            </button>
                        </a> --}}

                        <a class='addurl' href="{{ route('add.fleet') }}">
                            <button class="add-btn">
                                <i class="fa-solid fa-plus"></i>
                                Add Fleet
                            </button>
                        </a>

                        {{-- <button class="add-btn">
                            <a href="{{ route('add_fleet') }}">
                                <i class="fa-solid fa-plus" ></i>
                                Add
                            </a>
                        </button> --}}

                    </div>
                </div>
                <div class="mt-3">
                    <table id="fleetTable" class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Fleet No. / Vehicle No. </th>
                                <th>Brand</th>
                                <th>Fleet Size (Mt.)</th>
                                <th>Fleet Capacity (Ton)</th>
                                <th>Type of Fleet</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        {{-- <tbody>
                            @foreach ($fleets as $fleet)
                                <tr>
                                    <td>{{ $fleet->vehicle_no }}</td>
                                    <td>{{ $fleet->brand_no }}</td>
                                    <td>{{ $fleet->fleet_size }}</td>
                                    <td>{{ $fleet->fleet_capacity }}</td>
                                    <td>{{ $fleet->type_of_fleet }}</td>
                                    <td class="text-center">
                                        <a class='addurl' href="{{ route('edit.fleet', $fleet->id) }}">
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
            var table = $('#fleetTable').DataTable({
                processing: true,
                ajax: '{{ route('fleets.data') }}',
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'vehicle_no',
                        name: 'vehicle_no'
                    },
                    {
                        data: 'brand_no',
                        name: 'brand_no'
                    },
                    {
                        data: 'fleet_size',
                        name: 'fleet_size'
                    },
                    {
                        data: 'fleet_capacity',
                        name: 'fleet_capacity'
                    },
                    {
                        data: 'type_of_fleet',
                        name: 'type_of_fleet'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            let editUrl = '{{ route('edit.fleet', ':id') }}';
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
                if (confirm('Are you sure you want to delete this fleet?')) {
                    $.ajax({
                        url: '{{ route('fleets.delete', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                table.ajax.reload();
                            } else {
                                alert('Failed to delete fleet.');
                            }
                        },
                        error: function() {
                            alert('Error deleting fleet.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
