<!DOCTYPE html>
<html>
<head>
    <title>Login - LearnMate</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<!DOCTYPE html>

<html>
<head>
    <title>Login - LearnMate</title>


<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="/style.css">

</head>
<body>

<div class="login-wrapper">

<div class="login-box">

    <div class="logo-icon">📘</div>

    <div class="logo-title">
        Learn<span>Mate</span>
    </div>

    <div class="subtitle">
        Masuk untuk mulai belajar
    </div>

    <div class="card">

        <div class="input-icon">
            <span>📧</span>
            <input
                id="email"
                type="email"
                placeholder="Masukkan email">
        </div>

        <div class="input-icon">
            <span>🔒</span>
            <input
                id="password"
                type="password"
                placeholder="Masukkan password">

            <span class="eye"
                  onclick="togglePassword()">
                👁️
            </span>
        </div>

        <button class="btn"
                onclick="loginUser()">
            Login
        </button>

        <div class="register-link">
            Belum punya akun?
            <a href="/register">
                Daftar di sini
            </a>
        </div>

        <div class="register-link"
             style="margin-top:10px;">
            Login sebagai admin?
            <a href="/admin/login">
                Klik di sini
            </a>
        </div>

    </div>

</div>


</div>

<script>

function togglePassword(){

    let pass =
    document.getElementById("password");

    pass.type =
    pass.type === "password"
    ? "text"
    : "password";
}

function loginUser(){

    let email =
    document.getElementById("email").value.trim();

    let password =
    document.getElementById("password").value.trim();

    if(email === "" || password === ""){

        alert("Isi email dan password dulu ya 😊");
        return;
    }

    fetch('/login-user', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN':
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content

        },

        body: JSON.stringify({

            email: email,
            password: password

        })

    })

    .then(response => response.json())

    .then(data => {

        if(data.success){

            localStorage.setItem(
                "namaUser",
                data.nama
            );

            localStorage.setItem(
                "emailUser",
                data.email
            );

            alert("Login berhasil 😊");

            window.location.href =
            "/dashboard";

        }else{

            alert(data.message);

        }

    })

    .catch(error => {

        console.log(error);

        alert("Terjadi kesalahan saat login");

    });

}

</script>

</body>
</html>

<script>

function togglePassword(){

    let pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
    }else{
        pass.type = "password";
    }
}

function loginUser(){

    let email =
    document.getElementById("email").value.trim();

    let password =
    document.getElementById("password").value.trim();

    if(email === "" || password === ""){

        alert("Isi email dan password dulu ya 😊");
        return;
    }

    fetch('/login-user', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN':
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content

        },

        body: JSON.stringify({

            email: email,
            password: password

        })

    })

    .then(response => response.json())

    .then(data => {

        if(data.success){

            localStorage.setItem(
                "namaUser",
                data.nama
            );

            localStorage.setItem(
                "emailUser",
                data.email
            );

            alert("Login berhasil 😊");

            window.location.href =
            "/dashboard";

        }else{

            alert(data.message);

        }

    })

    .catch(error => {

        console.log(error);

        alert("Terjadi kesalahan saat login");

    });

}

</script>

</body>
</html>