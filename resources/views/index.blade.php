<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accura Logistics</title>

    <!-- <link rel="stylesheet" href="style.css"> -->
    {{-- <link rel="stylesheet" href="./Assets/css/style.css"> --}}
    <link rel="stylesheet" href="{{ asset('Assets/css/style.css') }}">


    <!-- BOOTSTRAP CSS -->
    {{-- <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"> --}}
    {{-- <script src="./bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js" defer></script> --}}

    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}" defer></script>


    <!-- Optional: Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />

</head>
<style>
    /* CHALLAN ADD NEW STYLE*/
    .challan-add-main-right-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .client-info-container {
        background-color: #cfcfcf35;
        border-radius: 5px;
        width: 100%;
    }

    .client-info-conatiner {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .border-right {
        border-right: 1px solid #00000080;
    }

    .party-name {
        display: flex;
        gap: 20px;
        align-items: center;
        width: 100%;
        padding: 5px 0px;
    }

    .party-name label {
        width: 30%;
    }

    .party-name input,
    textarea.form-control {
        border: 1px solid #cfcfcf80;
        padding: 10px;
        border-radius: 10px;
        width: 70%;
    }

    .party-name textarea.form-control {
        border: 1px solid #cfcfcf80;
        padding: 10px;
        border-radius: 10px;
        width: 70%;
    }

    .party-name select.form-control {
        border: 1px solid #cfcfcf80;
        padding: 10px;
        border-radius: 10px;
        width: 70%;
    }

    .party-name .direct-party-dropdown {
        border: 1px solid #cfcfcf80;
        padding: 10px;
        border-radius: 10px;
        width: 70% !important;
    }

    .item-info-labels-container {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
    }

    .party-name textarea {
        border: 1px solid #cfcfcf80;
        padding: 10px;
        border-radius: 10px;
        width: 80%;
    }
</style>

<body>

    <!-- NAVBAR (fixed-top) -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top px-3">
        <div class="d-flex align-items-center">
            <button id="sidebarToggle" class="btn btn-light me-3" aria-controls="sidebar" aria-expanded="false"
                aria-label="Toggle sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="text-white fs-5">Welcome Back, accuralogistics</span>
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="circle-icon">
                {{-- <img src="./Assets/login/login-side-img.jpg" alt="User" class="img-fluid rounded-circle" style="width:40px;height:40px;object-fit:cover;border:2px solid #fff;"> --}}

                <img src="{{ asset('./Assets/login/login-side-img.jpg') }}" alt="User" class="img-fluid rounded-circle" style="width:40px;height:40px;object-fit:cover;border:2px solid #fff;">

            </div>
            <span class="text-white">accuralogistics <i class="fa-solid fa-caret-down"></i></span>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar-container" role="navigation" aria-label="Main sidebar">
        <nav class="nav flex-column py-3">
            <a class="nav-link sidebar-links d-flex align-items-center gap-2" href="/">
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>

            <a class="nav-link sidebar-links d-flex align-items-center gap-2" href="/delivery-challan">
                <i class="fa-solid fa-file-invoice-dollar"></i><span>LR Generation</span>
            </a>

            <!-- Master Menu -->
            <button
                class="btn btn-link text-start w-100 sidebar-links d-flex align-items-center justify-content-between"
                type="button" data-bs-toggle="collapse" data-bs-target="#masterCollapse" aria-expanded="false"
                aria-controls="masterCollapse" id="masterToggleBtn">
                <span class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Master</span>
                </span>
                <i class="fa-solid fa-angle-down" id="masterCaret"></i>
            </button>

            <div class="collapse" id="masterCollapse">
                <ul class="list-unstyled ps-4 mb-0">
                    <li><a class="nav-link sidebar-links" href="/client">Client</a></li>
                    <li><a class="nav-link sidebar-links" href="/driver">Driver</a></li>
                    <li><a class="nav-link sidebar-links" href="/vendor">Vendor</a></li>
                    <li><a class="nav-link sidebar-links" href="/user">User</a></li>
                    <li><a class="nav-link sidebar-links" href="/fleet">Fleet</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- overlay used on small screens -->
    <div id="overlay" class="overlay" tabindex="-1" aria-hidden="true"></div>

    <!-- MAIN CONTENT -->
    <main id="mainContent" class="container-fluid main-content">
        <div class="main-content">
            <p class="main-container-title">
                Dashboard <i class="fa-solid fa-angles-right"></i> Master
                <i class="fa-solid fa-angles-right"></i> Client Master
            </p>

            <div class="challan-add-main-right-container">
                <div class="make-search-and-btn-container">
                    <div class="make-title">
                        <h3>Client Master</h3>
                    </div>
                    <div class="make-list-btns">
                        <div class="make-list-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" placeholder="Search ..." />
                        </div>

                        <!-- {/* <button class="import-btn">
                            <i class="fa-solid fa-download"></i> Import
                        </button>

                        <button class="export-btn">
                            <i class="fa-solid fa-upload"></i> Export
                        </button> */} -->

                        <button class="add-btn" id="goToAddClient">
                            <i class="fa-solid fa-plus"></i> Add
                        </button>
                    </div>
                </div>

                <div class="mt-3">
                    <table class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Company Name</th>
                                <th>Contact Person Name</th>
                                <th>Phone No.</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>DHL</td>
                                <td>Manish Thakor</td>
                                <td>+91 8511759685</td>
                                <td>Mumbai</td>
                                <td class="text-center">
                                    <button class="btn btn-sm me-1">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button class="btn btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>DTDC</td>
                                <td>Prakash Gohel</td>
                                <td>+91 9711759685</td>
                                <td>Ahmedabad</td>
                                <td class="text-center">
                                    <button class="btn btn-sm me-1">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button class="btn btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>

{{-- <script src="./Assets/js/script.js"></script> --}}
<script src="{{ asset('Assets/js/script.js') }}"></script>


<!-- GO TO CLIENT ADD PAGE -->
 <script>
  document.getElementById("goToAddClient").onclick = function () {
    window.location.href = "./client-master-add.html";
  };
</script>

</html>
