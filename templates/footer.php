  </div> <!-- Close container div -->
  
  <footer class="section">
    <div class="center grey-text">Copyright <?php echo date('Y'); ?></div>
  </footer>
  
  <!-- Compiled and minified JavaScript -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script>
    // Initialize mobile sidenav
    document.addEventListener('DOMContentLoaded', function() {
      var elems = document.querySelectorAll('.sidenav');
      var instances = M.Sidenav.init(elems);
    });
    
    // Add touch-friendly improvements
    document.addEventListener('DOMContentLoaded', function() {
      // Increase tap area for small buttons on mobile
      if (window.innerWidth <= 600) {
        const buttons = document.querySelectorAll('.btn, input[type="submit"]');
        buttons.forEach(button => {
          button.style.minHeight = '44px';
          button.style.padding = '12px 20px';
        });
        
        // Improve form input experience on mobile
        const inputs = document.querySelectorAll('input[type="text"]');
        inputs.forEach(input => {
          input.style.fontSize = '16px'; // Prevents iOS zoom
        });
      }
      
      // Add visual feedback for touch
      document.addEventListener('touchstart', function() {}, {passive: true});
    });
    
    // Handle orientation changes
    window.addEventListener('orientationchange', function() {
      setTimeout(function() {
        window.scrollTo(0, 0);
      }, 100);
    });
  </script>
</body>
</html>