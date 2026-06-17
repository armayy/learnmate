<!DOCTYPE html>
<html>
<head>
    <title>Register - LearnMate</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="/style.css">
</head>
<body>

<div class="login-wrapper">

    <div class="login-box">

        <!-- LOGO -->
        <div class="logo-icon">📘</div>
        <div class="logo-title">Learn<span>Mate</span></div>
        <div class="subtitle">Buat akun untuk mulai belajar</div>

        <!-- NOTIF -->
        <div id="notif" class="alert" style="display:none;">
            ✅ Akun berhasil dibuat!
        </div>

        <!-- FORM -->
        <div class="card">

            <!-- NAMA -->
            <div class="input-icon">
                <span>👤</span>
                <input id="nama" placeholder="Nama Lengkap">
            </div>

            <!-- EMAIL -->
            <div class="input-icon">
                <span>📧</span>
                <input id="email" type="email" placeholder="Email">
            </div>

            <!-- PASSWORD -->
            <div class="input-icon">
                <span>🔒</span>
                <input id="password" type="password" placeholder="Password">
            </div>

            <button class="btn" onclick="registerSuccess()">
                Daftar
            </button>

            <div class="register-link">
                Sudah punya akun?
                <a href="/">Login</a>
            </div>

        </div>

    </div>

</div>

<script>

function registerSuccess(){

    let nama =
    document.getElementById("nama").value.trim();

    let email =
    document.getElementById("email").value.trim();

    let password =
    document.getElementById("password").value.trim();

    if(
        nama === "" ||
        email === "" ||
        password === ""
    ){
        alert("Semua data harus diisi 😊");
        return;
    }

    fetch('/register-user',{

        method:'POST',

        headers:{

            'Content-Type':'application/json',

            'X-CSRF-TOKEN':
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content
        },

        body: JSON.stringify({

            nama:nama,
            email:email,
            password:password

        })

    })

    .then(response=>response.json())

    .then(data=>{

        if(data.success){

            document.getElementById("notif")
                .style.display="block";

            setTimeout(()=>{

                window.location="/";

            },1500);

        }else{

            alert(data.message ||
            "Register gagal");

        }

    })

    .catch(error=>{

        console.log(error);

        alert("Terjadi kesalahan");

    });

}

</script>

</body>
</html>

