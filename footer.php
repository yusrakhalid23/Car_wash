<div class="footer">
<div class="container">
<div class="row">
<div class="col">
<h3 class="text-center text-white py-4">&copy; 2025 CarWash | All Right Reserved</h3>
</div>
</div>
</div>
</div>
 <script>
    // Enable nested dropdowns and close previous submenu when a new category is clicked
    $(document).ready(function(){
      $('.dropdown-submenu a.dropdown-toggle').on("click", function(e){
        // Close any already open submenus
        $('.dropdown-submenu .dropdown-menu').hide();
        
        // Open the clicked submenu
        $(this).next('ul').toggle();
        e.stopPropagation();
        e.preventDefault();
      });

      // Close all submenus when clicking outside the dropdown
      $('.dropdown').on("hidden.bs.dropdown", function() {
        $('.dropdown-submenu .dropdown-menu').hide();
      });
    });
  </script>