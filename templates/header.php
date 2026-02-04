
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ninja Pizza</title>
  <!-- Compiled and minified CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style type="text/css">
    .brand{
      background: #cbb09c!important;
    }
    .brand-text{
      color: #cbb09c!important;
    }
    form{
      max-width: 460px;
      margin: 20px auto;
      padding: 20px;
    }
    .pizza{
      width: 100px;
      margin: 40px auto -30px;
      display: block;
      position: relative;
      top: -30px;
    }
    
    /* Responsive styles */
    @media only screen and (max-width: 600px) {
      .container {
        padding-left: 10px;
        padding-right: 10px;
      }
      
      .pizza {
        width: 80px;
        top: -25px;
        margin: 30px auto -25px;
      }
      
      h4.center {
        font-size: 1.8rem;
        margin-top: 20px;
      }
      
      h6 {
        font-size: 1.2rem;
      }
      
      .card {
        margin-bottom: 20px;
      }
    }
    
    /* iPhone specific optimizations */
    @media only screen and (max-width: 375px) {
      .pizza {
        width: 70px;
      }
      
      .brand-logo {
        font-size: 1.5rem !important;
      }
      
      .btn {
        padding: 0 10px;
        font-size: 0.9rem;
      }
    }
    
    /* Tablet styles */
    @media only screen and (min-width: 601px) and (max-width: 992px) {
      .container {
        max-width: 95%;
      }
    }
    
    /* Touch-friendly buttons for mobile */
    .btn, input[type="submit"], input[type="text"] {
      min-height: 44px; /* Minimum touch target size */
    }
    
    /* Better spacing for mobile forms */
    @media only screen and (max-width: 600px) {
      form {
        margin: 10px;
        padding: 15px;
      }
      
      input[type="text"] {
        font-size: 16px; /* Prevents iOS zoom on focus */
        padding: 12px;
      }
    }
    
    /* Mobile navigation improvements */
    @media only screen and (max-width: 992px) {
      #nav-mobile {
        display: flex;
        justify-content: center;
        margin-top: 10px;
      }
      
      nav .nav-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
      }
      
      .brand-logo {
        margin-bottom: 10px;
      }
    }
    
    /* Fix for iOS form styling */
    input, textarea, select {
      -webkit-appearance: none;
      border-radius: 0;
    }
    
    /* Better card layout for mobile */
    .card {
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .card-content {
      flex-grow: 1;
    }
    
    /* Mobile-first responsive design */
    .container {
      width: 95%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }
    
    /* Mobile navigation */
    .sidenav-trigger {
      display: none;
    }
    
    @media only screen and (max-width: 992px) {
      .sidenav-trigger {
        display: block;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
      }
      
      #nav-mobile {
        display: none;
      }
    }
    
    /* Chip styling for ingredients */
    .chip-container {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      justify-content: center;
      margin-top: 10px;
    }
    
    .chip {
      background-color: #cbb09c;
      color: white;
      padding: 8px 12px;
      border-radius: 20px;
      font-size: 0.9rem;
    }
    
    /* Full width buttons on mobile */
    @media only screen and (max-width: 600px) {
      .full-width {
        width: 100%;
        margin-bottom: 10px;
      }
      
      .row .col {
        padding: 0 5px;
      }
    }
    
    /* Better touch targets */
    @media (hover: none) and (pointer: coarse) {
      a, button, .btn, [role="button"] {
        min-height: 44px;
        min-width: 44px;
      }
      
      input, select, textarea {
        font-size: 16px !important;
      }
    }
    
    /* iOS specific fixes */
    @supports (-webkit-touch-callout: none) {
      input, textarea {
        font-size: 16px;
      }
    }
    
    /* Card hover effects only on desktop */
    @media (hover: hover) {
      .hoverable:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
        box-shadow: 0 8px 17px 0 rgba(0,0,0,0.2);
      }
    }
    
    /* Better spacing for mobile */
    @media only screen and (max-width: 600px) {
      .section {
        padding: 10px 0;
      }
      
      .card-panel {
        padding: 15px;
      }
    }
    
    /* User info styles */
    .user-info {
      padding: 5px 15px;
      border-radius: 20px;
      background-color: #f5f5f5;
      margin: 0 10px;
    }
    
    /* Success/Error messages */
    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 4px;
    }
    
    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    
    .alert-error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    
    /* Modal styles */
    .modal {
      max-width: 500px;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
      background: #cbb09c;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #b89a86;
    }
  </style>
</head>
<body class="grey lighten-4">
  <!-- Display success/error messages -->
  <?php if(isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success center">
      <?php 
      echo $_SESSION['success_message'];
      unset($_SESSION['success_message']);
      ?>
    </div>
  <?php endif; ?>
  
  <?php if(isset($_SESSION['error_message'])): ?>
    <div class="alert alert-error center">
      <?php 
      echo $_SESSION['error_message'];
      unset($_SESSION['error_message']);
      ?>
    </div>
  <?php endif; ?>
  
  <nav class="white z-depth-0">
    <div class="container">
      <a href="index.php" class="brand-logo brand-text">Ninja Pizza</a>
      <a href="#" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons brand-text">menu</i></a>
      <ul id="nav-mobile" class="right hide-on-med-and-down">
        <?php if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])): ?>
          <li>
            <span class="user-info grey-text">
              <i class="material-icons tiny left">person</i>
              <?php echo htmlspecialchars($_SESSION['user_email']); ?>
            </span>
          </li>
          <li><a href="add.php" class="btn brand z-depth-0 waves-effect waves-light"><i class="material-icons left">add</i>Add Pizza</a></li>
          <li><a href="templates/logout.php" class="btn grey z-depth-0 waves-effect waves-light"><i class="material-icons left">exit_to_app</i>Logout</a></li>
        <?php else: ?>
          <li><a href="add.php" class="btn brand z-depth-0 waves-effect waves-light"><i class="material-icons left">add</i>Add Pizza</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>
  

   <!-- Mobile Sidenav -->
  <ul class="sidenav" id="mobile-demo">
    <li><a href="index.php">Home</a></li>
    <li><a href="add.php">Add Pizza</a></li>
    <?php if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])): ?>
        <li><div class="divider"></div></li>
        <li><a class="grey-text">Logged in as:<br><?php echo htmlspecialchars($_SESSION['user_email']); ?></a></li>
        <li><a href="templates/logout.php" class="red-text">Logout</a></li>
    <?php endif; ?>
  </ul>
  
  <div class="container">