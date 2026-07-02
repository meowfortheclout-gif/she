<?php
include "db.php";

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email    = $_POST['email'];
$password = $_POST['password'];

// simple security (recommended)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// check if username exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if(mysqli_num_rows($check) > 0){
    echo "<script>alert('Username already exists'); window.location='index.php';</script>";
    exit();
}

// insert user
$sql = "INSERT INTO users (fullname, username, email, password)
        VALUES ('$fullname', '$username', '$email', '$hashedPassword')";

if(mysqli_query($conn, $sql)){
    echo "<script>alert('Registered successfully'); window.location='index.php';</script>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>