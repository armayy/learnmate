<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<div class="login-wrapper">

    <div class="login-box">

        <div class="logo-icon">📘</div>
        <div class="logo-title">Learn<span>Mate</span></div>
        <div class="subtitle">Login Admin</div>

        <div class="card">

            <div class="input-icon">
                <span>📧</span>
                <input id="email" type="text" placeholder="Admin Email">
            </div>

            <div class="input-icon">
                <span>🔒</span>
                <input id="password" type="password" placeholder="Password">
            </div>

            <button class="btn" onclick="loginAdmin()">Login</button>

        </div>

    </div>

</div>

<script>
function loginAdmin(){

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if(email === "admin@gmail.com" &&
       password === "admin123"){

        alert("Login admin berhasil 😊");

        window.location.href = "/admin-dashboard";

    }else{

        alert("Email atau password admin salah!");

    }
}
</script>

</body>
</html>