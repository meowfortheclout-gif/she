<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cultural Gym</title>
    <link rel="stylesheet" href="designlogin.css">
</head>
<body>

<div class="container">

    <div class="left-panel">
        <h1>CULTURAL GYM</h1>
        <p>Strength • Discipline • Dedication</p>
    </div>

    <div class="right-panel">

        <!-- LOGIN -->
        <div class="form-box" id="loginBox">
            <h2>Login</h2>

            <form action="login.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" class="btn">Login</button>
            </form>

            <p>
                Don't have an account?
                <a href="#" onclick="showRegister()">Register</a>
            </p>
        </div>

        <!-- REGISTER -->
        <div class="form-box hidden" id="registerBox">
            <h2>Register</h2>

            <form action="register.php" method="POST">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" class="btn">Register</button>
            </form>

            <p>
                Already have an account?
                <a href="#" onclick="showLogin()">Login</a>
            </p>
        </div>

    </div>

</div>

<script>
function showRegister(){
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("registerBox").classList.remove("hidden");
}

function showLogin(){
    document.getElementById("registerBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
}
</script>

</body>
</html>