<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

if($user){

    if(password_verify($password, $user['password'])){

        $_SESSION['user'] = $user['fullname'];

        header("Location: dashboard.php");
        exit();

    }else{
        echo "<script>alert('Wrong password'); window.location='index.php';</script>";
    }

}else{
    echo "<script>alert('User not found'); window.location='index.php';</script>";
}
?>