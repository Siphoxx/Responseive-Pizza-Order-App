<?php
//connect to database
$conn = mysqli_connect('localhost', 'ninjauser','ninjauser@xampp500','ninja_pizza');

//check connection
if(!$conn){
  echo 'Connection error: ' . mysqli_connect_error();
}
?>