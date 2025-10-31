{{-- <!-- SIDEBAR -->
<div id="sidebar" class="sidebar-container" role="navigation" aria-label="Main sidebar">
    <nav class="nav flex-column py-3">
        <a class="nav-link sidebar-links d-flex align-items-center gap-2" href="{{route('dashboard')}}">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
        </a>

        <a class="nav-link sidebar-links d-flex align-items-center gap-2" href="/delivery-challan">
            <i class="fa-solid fa-file-invoice-dollar"></i><span>LR Generation</span>
        </a>

        <!-- Master Menu -->
        <button class="btn btn-link text-start w-100 sidebar-links d-flex align-items-center justify-content-between"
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
                <li><a class="nav-link sidebar-links" href="{{route('client')}}">Client</a></li>
                <li><a class="nav-link sidebar-links" href="{{route('driver')}}">Driver</a></li>
                <li><a class="nav-link sidebar-links" href="{{route('vendor')}}">Vendor</a></li>
                <li><a class="nav-link sidebar-links" href="{{route('user')}}">User</a></li>
                <li><a class="nav-link sidebar-links" href="{{route('fleet')}}">Fleet</a></li>
            </ul>
        </div>
    </nav>
</div>

<!-- overlay used on small screens -->
<div id="overlay" class="overlay" tabindex="-1" aria-hidden="true"></div> --}}



<div class="unique-sidebar" id="uniqueSidebar">
    <div class="unique-sidebar-links">
      <a href="{{route('dashboard')}}" class="unique-sidebar-link">
        <i class="fas fa-home" style="color: #E65127"></i>
        <span class="unique-link-text">Dashboard</span>
      </a>

      <a href="{{route('lr')}}" class="unique-sidebar-link">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span class="unique-link-text">LR Generation</span>
      </a>
      
      <!-- Master dropdown -->
      <div class="unique-sidebar-dropdown">
        <div class="unique-sidebar-dropdown-toggle" id="uniqueMasterToggle">
          <i class="fa-solid fa-layer-group" style="color: #E65127"></i>
          <span class="unique-link-text">Master</span>
          <i class="fas fa-chevron-down ms-auto" style="color: #E65127"></i>
        </div>
        <div class="unique-dropdown-menu" id="uniqueMasterMenu">
          <a class="unique-sidebar-link" href="{{route('client')}}">Client</a>
          <a class="unique-sidebar-link" href="{{route('driver')}}">Driver</a>
          <a class="unique-sidebar-link" href="{{route('vendor')}}">Vendor</a>
          <a class="unique-sidebar-link" href="{{route('user')}}">User</a>
          <a class="unique-sidebar-link" href="{{route('fleet')}}">Fleet</a>
        </div>
      </div>
    </div>
  </div>