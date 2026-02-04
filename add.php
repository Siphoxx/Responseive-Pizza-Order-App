<?php 
session_start();
include('config/db_connect.php');

// INITIALIZE VARIABLES AT THE VERY TOP
$title = $email = $ingredients = '';
$errors = array('email' => '', 'title' => '', 'ingredients' => '');

// Pre-fill email with session value if exists
if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
}

if(isset($_POST['submit'])){

    //check email
    if(empty($_POST['email'])){
        $errors['email'] = 'An Email is Required <br/>';
    } else {
        $email = $_POST['email'];
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors['email'] = 'Email must be a valid email address';
        } else {
            // Set user email in session
            $_SESSION['user_email'] = $email;
        }
    }

    //check title
    if(empty($_POST['title'])){
        $errors['title'] = 'A title is Required <br/>';
    } else {
        $title = $_POST['title'];
        if(!preg_match('/^[a-zA-Z\s]+$/', $title)){
            $errors['title'] = 'Title must contain only letters and spaces <br/>';
        }
    }

    //check ingredients
    if(empty($_POST['ingredients'])){
        $errors['ingredients'] = 'Ingredients are Required <br/>';
    } else {
        $ingredients = $_POST['ingredients'];  
        if(!preg_match('/^[a-zA-Z\s]+(,\s*[a-zA-Z\s]+)*$/', $ingredients)){
            $errors['ingredients'] = 'Ingredients must contain only letters and spaces <br/>';
        }
    } 

    if (!array_filter($errors)){
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $ingredients = mysqli_real_escape_string($conn, $_POST['ingredients']);

        //create sql 
        $sql = "INSERT INTO pizzas(title,email,ingredients) VALUES('$title','$email','$ingredients')";

        //save to db and check
        if(mysqli_query($conn, $sql)){
            //success
            header('Location: index.php');
            exit();
        } else {
            //error
            echo 'query error: ' . mysqli_error($conn);
        }
    }
}//end of CHECK post
?>

<!DOCTYPE html>
<html>
<?php include('templates/header.php'); ?>

<section class="container grey-text">
    <h4 class="center">Add a Pizza</h4>
    
    <?php if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])): ?>
        <div class="card-panel teal lighten-4">
            <p class="center"><strong>Note:</strong> You are adding a pizza as <strong><?php echo htmlspecialchars($_SESSION['user_email']); ?></strong></p>
            <p class="center small">This pizza will only be visible to you.</p>
        </div>
    <?php endif; ?>
    
    <form class="white" action="add.php" method="POST">
        <div class="input-field">
            <label for="email">Your Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" class="validate" required>
            <div class="red-text"><?php echo $errors['email']; ?></div>
        </div>
        
        <div class="input-field">
            <label for="title">Pizza Title</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>
            <div class="red-text"><?php echo $errors['title']; ?></div>
        </div>
        
        <div class="input-field">
            <label for="ingredients">Ingredients (comma separated)</label>
            <input type="text" name="ingredients" id="ingredients" value="<?php echo htmlspecialchars($ingredients); ?>" required>
            <div class="red-text"><?php echo $errors['ingredients']; ?></div>
        </div>
        
        <div class="center">
            <input type="submit" name="submit" value="Add Pizza" class="btn brand z-depth-0 waves-effect waves-light">
            <a href="index.php" class="btn grey z-depth-0 waves-effect waves-light" style="margin-left: 10px;">Cancel</a>
        </div>
        
        <?php if(isset($_SESSION['user_email']) && !empty($_SESSION['user_email'])): ?>
            <p class="center grey-text small">
                Want to use a different email? 
                <a href="logout.php" class="brand-text">Logout</a> first.
            </p>
        <?php endif; ?>
    </form>
</section>

<?php include('templates/footer.php'); ?>
</html>