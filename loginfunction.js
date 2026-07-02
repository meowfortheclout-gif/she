// Show Register Form
function showRegister() {
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("registerBox").classList.remove("hidden");
}

// Show Login Form
function showLogin() {
    document.getElementById("registerBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
}

// Register User
function registerUser() {

    let fullname = document.getElementById("regFullname").value.trim();
    let username = document.getElementById("regUsername").value.trim();
    let email = document.getElementById("regEmail").value.trim();
    let password = document.getElementById("regPassword").value.trim();

    if(fullname === "" || username === "" || email === "" || password === ""){
        alert("Please fill in all fields.");
        return;
    }

    let users = JSON.parse(localStorage.getItem("users")) || [];

    let exists = users.find(user => user.username === username);

    if(exists){
        alert("Username already exists.");
        return;
    }

    users.push({
        fullname: fullname,
        username: username,
        email: email,
        password: password
    });

    localStorage.setItem("users", JSON.stringify(users));

    alert("Registration Successful!");

    document.getElementById("regFullname").value = "";
    document.getElementById("regUsername").value = "";
    document.getElementById("regEmail").value = "";
    document.getElementById("regPassword").value = "";

    showLogin();
}

// Login User
function login() {

    let username = document.getElementById("loginUsername").value.trim();
    let password = document.getElementById("loginPassword").value.trim();

    let users = JSON.parse(localStorage.getItem("users")) || [];

    let user = users.find(function(u){
        return u.username === username &&
               u.password === password;
    });

    if(user){

        localStorage.setItem(
            "loggedInUser",
            JSON.stringify(user)
        );

        alert("Welcome, " + user.fullname + "!");
        window.location.href = "dashboard.html";

    }else{
        alert("Invalid username or password.");
    }
}