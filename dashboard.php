<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Cultural Gym</title>
    <link rel="stylesheet" href="designlogin.css">
</head>
<body>

<div class="dashboard">

    <h1>Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>

    <p>You are successfully logged in to Cultural Gym.</p>

    <a href="logout.php">
        <button class="btn">Logout</button>
    </a>

</div>

</body>
</html>