@extends('admin.layouts.app')

@section('content')
    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Client
            </p>

            @if (session('success'))
                <div class="alert alert-success mt-2">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-2">{{ session('error') }}</div>
            @endif

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-tit    le">
                        <h3>Client</h3>
                    </div>
                    <div class="make-list-btns">
                        {{-- <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" placeholder="Search ..." />
                        </div> --}}
                        



                        {{-- <form action="{{ route('client.importCsv') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <input type="file" name="csv_file" class="form-control" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">Import CSV</button>
                                </div>
                            </div>
                        </form> --}}

                        {{-- <form action="{{ route('client.importCsv') }}" method="POST" enctype="multipart/form-data">
                        @csrf --}}
                    {{-- </form> --}}

                    <a class='addurl' href="{{ route('client.import') }}">
                        <button class="add-btn" id="goToAddClient">
                            <i class="fa-solid fa-download"></i> Import Clients
                        </button>
                    </a>




                        <form action="{{ route('client.exportCsv') }}" method="GET">
                            <a class='addurl' href="{{ route('add.client') }}">
                                <button class="export-btn">
                                    <i class="fa-solid fa-upload" ></i> Export Clients
                                </button>
                            </a>
                        </form>

                        <a class='addurl' href="{{ route('add.client') }}">
                            <button class="add-btn" id="goToAddClient">
                                <i class="fa-solid fa-plus"></i> Add Client
                            </button>
                        </a>
                    </div>
                </div>

                <div class="mt-3">
                    <table id="clientTable" class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>Company Name</th>
                                <th>Contact Person Name</th>
                                <th>Phone No.</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>

                        {{-- <tbody>

                            @foreach ($clients as $client)
                                <tr>
                                    <td>{{ $client->company_name }}</td>
                                    <td>{{ $client->client_personal_name }}</td>
                                    <td>{{ $client->client_phone }}</td>
                                    <td>{{ $client->city }}</td>
                                    <td class="text-center">
                                        <a class='addurl' href="{{ route('edit.client', $client->id) }}">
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

            // Timeout for Success Message
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);


            // ✅ Initialize DataTable
            var table = $('#clientTable').DataTable({
                processing: true,
                ajax: '{{ route('clients.data') }}',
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
                        data: 'client_personal_name',
                        name: 'client_personal_name'
                    },
                    {
                        data: 'client_phone',
                        name: 'client_phone'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            let editUrl = '{{ route('edit.client', ':id') }}';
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
                if (confirm('Are you sure you want to delete this client?')) {
                    $.ajax({
                        url: '{{ route('clients.delete', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                table.ajax.reload();
                            } else {
                                alert('Failed to delete client.');
                            }
                        },
                        error: function() {
                            alert('Error deleting client.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
