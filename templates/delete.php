<?php
session_start();
// Go up one directory to find config
include('../config/db_connect.php');

// Only proceed if user is logged in
if(!isset($_SESSION['user_email']) || empty($_SESSION['user_email'])) {
    header('Location: ../index.php');
    exit();
}

$user_email = $_SESSION['user_email'];

if(isset($_POST['delete']) && isset($_POST['id_to_delete'])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_POST['id_to_delete']);
    
    // First, verify the pizza belongs to the current user
    $verify_sql = "SELECT id FROM pizzas WHERE id = ? AND email = ?";
    $verify_stmt = mysqli_prepare($conn, $verify_sql);
    mysqli_stmt_bind_param($verify_stmt, "is", $id_to_delete, $user_email);
    mysqli_stmt_execute($verify_stmt);
    $verify_result = mysqli_stmt_get_result($verify_stmt);
    
    if(mysqli_num_rows($verify_result) > 0) {
        // Pizza belongs to user, safe to delete
        $delete_sql = "DELETE FROM pizzas WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "i", $id_to_delete);
        
        if(mysqli_stmt_execute($delete_stmt)) {
            $_SESSION['success_message'] = "Pizza deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting pizza: " . mysqli_error($conn);
        }
        mysqli_stmt_close($delete_stmt);
    } else {
        $_SESSION['error_message'] = "You cannot delete this pizza!";
    }
    
    mysqli_stmt_close($verify_stmt);
}

// Redirect back to index (go up one directory from templates)
header('Location: ../index.php');
exit();
?>