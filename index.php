<?php
session_start();
include('config/db_connect.php');

// Check if user has set an email
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

if(empty($user_email)) {
    // No email set yet - show empty state
    $pizzas = [];
} else {
    // Write query for user's pizzas only
    $sql = "SELECT title, ingredients, id, email, created_at FROM pizzas WHERE email = ? ORDER BY created_at DESC";
    
    // Use prepared statement
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $user_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Fetch the resulting rows as an array
    $pizzas = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    mysqli_stmt_close($stmt);
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<?php include('templates/header.php'); ?>

<div class="container">
  <h4 class="center grey-text">
    <?php if(!empty($user_email)): ?>
      My Pizzas (<?php echo htmlspecialchars($user_email); ?>)
    <?php else: ?>
      Ninja Pizza
    <?php endif; ?>
  </h4>
  
  <?php if(empty($user_email)): ?>
    <div class="card-panel center">
      <h5>Welcome to Ninja Pizza!</h5>
      <p>Add your first pizza to get started. Your email will be saved for future sessions.</p>
      <a href="add.php" class="btn brand">Add Your First Pizza</a>
    </div>
  <?php elseif(empty($pizzas)): ?>
    <div class="col s12">
      <div class="card-panel center">
        <h5>No pizzas yet!</h5>
        <p>Add your first pizza using the button above.</p>
        <a href="add.php" class="btn brand">Add First Pizza</a>
      </div>
    </div>
  <?php else: ?>
    <div class="row">
      <?php foreach($pizzas as $pizza): ?>
        <div class="col s12 m6 l4">
          <div class="card z-depth-0 hoverable">
            <img src="img/pizza.svg" class="pizza" alt="Pizza Icon">
            <div class="card-content center">
              <h6><?php echo htmlspecialchars($pizza['title']); ?></h6>
              <p class="grey-text"><small><?php echo date('M j, Y', strtotime($pizza['created_at'])); ?></small></p>
              <ul class="grey-text">
                <?php 
                $ingredients = explode(',', $pizza['ingredients']);
                $limitedIngredients = array_slice($ingredients, 0, 3);
                foreach($limitedIngredients as $ing): 
                ?>
                  <li><?php echo htmlspecialchars(trim($ing)); ?></li>
                <?php endforeach; ?>
                <?php if(count($ingredients) > 3): ?>
                  <li class="grey-text">+<?php echo count($ingredients) - 3; ?> more</li>
                <?php endif; ?>
              </ul>
            </div>               
            <div class="card-action right-align">
              <a class="btn-small brand" href="details.php?id=<?php echo $pizza['id']; ?>">
                <i class="material-icons tiny">info</i> Details
              </a>
              <button onclick="deletePizza(<?php echo $pizza['id']; ?>)" class="btn-small red">
                <i class="material-icons tiny">delete</i> Remove
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h4>Delete Pizza</h4>
    <p>Are you sure you want to delete this pizza? This action cannot be undone.</p>
  </div>
  <div class="modal-footer">
    <form id="deleteForm" method="POST" action="templates/delete.php">
      <input type="hidden" name="id_to_delete" id="pizzaIdToDelete">
      <a href="#!" class="modal-close btn grey">Cancel</a>
      <button type="submit" name="delete" class="btn red">Delete</button>
    </form>
  </div>
</div>

<script>
// JavaScript for delete confirmation
function deletePizza(pizzaId) {
    document.getElementById('pizzaIdToDelete').value = pizzaId;
    var modal = document.getElementById('deleteModal');
    var instance = M.Modal.init(modal);
    instance.open();
}

// Initialize modals
document.addEventListener('DOMContentLoaded', function() {
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);
});
</script>

<?php include('templates/footer.php'); ?>
</html>