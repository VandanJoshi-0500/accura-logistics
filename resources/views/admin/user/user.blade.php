@extends('admin.layouts.app')
@section('content')

<!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> User
            </p>
            <div class="challan-add-main-right-container">
                <!-- {/* Search + buttons */} -->
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>User</h3>
                    </div>
                    <div class="make-list-btns">
                        {{-- <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass" ></i>
                            <input type="search" placeholder="Search ..." />
                        </div> --}}
                        <!-- {/* <button class="import-btn">
                            <i class="fa-solid fa-upload" ></i> Import
                        </button>
                        <button class="export-btn">
                            <i class="fa-solid fa-download" ></i> Export
                        </button> */} -->
                        <a class='addurl' href="{{ route('user.create') }}">
                            <button class="add-btn" onClick={handleGoToAddUserPage}>
                                <i class="fa-solid fa-plus" ></i> Add User
                            </button>
                        </a>
                    </div>
                </div>

                <!-- {/* Table */} -->
                <div class="mt-3">
                    <table id="userTable" class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>S.No</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Phone No</th>
                                <th>Active</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        {{-- <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone_number }}</td>
                                    <td>{{ $user->active ? 'Active' : 'Inactive' }}</td>
                                    <td class="text-center">
                                        <a class='addurl' href="{{ route('user.edit', $user->id) }}">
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
            var table = $('#userTable').DataTable({
                processing: true,
                ajax: '{{ route('users.data') }}',
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'username',
                        name: 'username'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'phone_number',
                        name: 'phone_number'
                    },
                    {
                        data: 'active',
                        name: 'active'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            let editUrl = '{{ route('user.edit', ':id') }}';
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
                if (confirm('Are you sure you want to delete this user?')) {
                    $.ajax({
                        url: '{{ route('users.delete', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                table.ajax.reload();
                            } else {
                                alert('Failed to delete user.');
                            }
                        },
                        error: function() {
                            alert('Error deleting user.');
                        }
                    });
                }
            });
        });
    </script>
@endsection


