<?php
session_start();
include('config/db_connect.php');

// Check if user is logged in
if(!isset($_SESSION['user_email']) || empty($_SESSION['user_email'])) {
    header('Location: index.php');
    exit();
}

$user_email = $_SESSION['user_email'];
$pizza = null;
$message = '';

// Check GET request id param
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Only select pizza if it belongs to current user
    $sql = "SELECT * FROM pizzas WHERE id = ? AND email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id, $user_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $pizza = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if(!$pizza) {
        // Pizza doesn't exist or doesn't belong to user
        $message = "Pizza not found or you don't have permission to view it.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<?php include('templates/header.php'); ?>

<div class="container">
    <?php if(!empty($message)): ?>
        <div class="card-panel red lighten-4">
            <h5 class="center red-text"><?php echo $message; ?></h5>
            <div class="center">
                <a href="index.php" class="btn grey waves-effect waves-light">
                    <i class="material-icons left">arrow_back</i>Back to Pizzas
                </a>
            </div>
        </div>
    <?php elseif($pizza): ?>
        <div class="card">
            <div class="card-content">
                <div class="center">
                    <img src="img/pizza.svg" class="pizza" alt="Pizza Icon">
                    <h4 class="truncate"><?php echo htmlspecialchars($pizza['title']); ?></h4>
                    
                    <div class="divider"></div>
                    
                    <div class="section">
                        <div class="row">
                            <div class="col s12 m6">
                                <p><strong><i class="material-icons left tiny">email</i> Created by:</strong><br>
                                <?php echo htmlspecialchars($pizza['email']); ?></p>
                            </div>
                            <div class="col s12 m6">
                                <p><strong><i class="material-icons left tiny">date_range</i> Date Added:</strong><br>
                                <?php echo date('F j, Y \a\t g:i a', strtotime($pizza['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="section">
                        <h5><i class="material-icons left tiny">restaurant</i> Ingredients:</h5>
                        <div class="chip-container">
                            <?php 
                            $ingredients = explode(',', $pizza['ingredients']);
                            foreach($ingredients as $ing): 
                                $trimmed_ing = trim($ing);
                                if(!empty($trimmed_ing)):
                            ?>
                                <div class="chip"><?php echo htmlspecialchars($trimmed_ing); ?></div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                    
                    <div class="section">
                        <h5><i class="material-icons left tiny">info</i> Pizza Details:</h5>
                        <div class="row">
                            <div class="col s12 m6">
                                <div class="card-panel teal lighten-5">
                                    <p><strong>Total Ingredients:</strong> <?php echo count($ingredients); ?></p>
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="card-panel teal lighten-5">
                                    <p><strong>Pizza ID:</strong> #<?php echo $pizza['id']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-action">
                <div class="row">
                    <div class="col s12">
                        <div class="center">
                            <a href="index.php" class="btn grey waves-effect waves-light">
                                <i class="material-icons left">arrow_back</i>Back to Pizzas
                            </a>
                            <a href="add.php" class="btn brand waves-effect waves-light">
                                <i class="material-icons left">add</i>Add New Pizza
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card-panel center">
            <h5>No Such Pizza Exists!</h5>
            <p>The pizza you're looking for doesn't exist or has been removed.</p>
            <div class="section">
                <a href="index.php" class="btn brand waves-effect waves-light">
                    <i class="material-icons left">home</i>Back to Pizzas
                </a>
                <a href="add.php" class="btn brand waves-effect waves-light">
                    <i class="material-icons left">add</i>Add New Pizza
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include('templates/footer.php'); ?>

</html>