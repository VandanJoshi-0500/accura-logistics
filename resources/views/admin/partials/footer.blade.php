{{-- </body>

<script src="{{ asset('Assets/js/script.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

<script src="https://kit.fontawesome.com/071561e07b.js" crossorigin="anonymous"></script>

@yield('script')

    

</html> --}}


<script src="{{ asset('Assets/js/script.js') }}"></script>
<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}" defer></script>
<script src="https://kit.fontawesome.com/071561e07b.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



  <script>
    const hamburger = document.getElementById('uniqueHamburger');
    const sidebar = document.getElementById('uniqueSidebar');
    const masterToggle = document.getElementById('uniqueMasterToggle');
    const masterMenu = document.getElementById('uniqueMasterMenu');

    // Sidebar collapse
    hamburger.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
    });

    // Master dropdown toggle
    masterToggle.addEventListener('click', () => {
      masterMenu.parentElement.classList.toggle('show');
    });
    
    
    
// 🔥 Active link functionality
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('uniqueSidebar');

  if (!sidebar) return;

  // Remove active from all
  function clearActive() {
    sidebar.querySelectorAll('.unique-sidebar-link.active, .unique-sidebar-dropdown-toggle.active, .unique-dropdown-menu a.active')
      .forEach(el => el.classList.remove('active'));
  }

  // Event delegation: handle clicks inside sidebar
  sidebar.addEventListener('click', (e) => {
    // Find the closest sidebar link or dropdown toggle that was clicked
    const link = e.target.closest('.unique-sidebar-link, .unique-sidebar-dropdown-toggle, .unique-dropdown-menu a');

    if (!link || !sidebar.contains(link)) return;

    // Prevent default for href="#" links so page doesn't jump/reload
    if (link.tagName.toLowerCase() === 'a' && link.getAttribute('href') === '#') {
      e.preventDefault();
    }

    // Clear previous active(s)
    clearActive();

    // Mark clicked as active
    link.classList.add('active');

    // If clicked is inside a dropdown menu, ensure that dropdown is shown
    const parentDropdown = link.closest('.unique-sidebar-dropdown');
    if (parentDropdown) {
      parentDropdown.classList.add('show');

      // Also mark the dropdown toggle active (optional, gives visual cue on parent)
      const toggle = parentDropdown.querySelector('.unique-sidebar-dropdown-toggle');
      if (toggle) toggle.classList.add('active');
    } else {
      // If clicked a top-level item, close any open dropdowns (optional)
      sidebar.querySelectorAll('.unique-sidebar-dropdown.show').forEach(dd => dd.classList.remove('show'));
    }
  });
});
        
    
    
  </script>


@yield('script')



</body>
</html>