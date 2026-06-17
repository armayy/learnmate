<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>👤 Profile Saya</h2>
        <p class="small">Informasi akun dan progress belajar</p>
    </div>

    <!-- PROFILE CARD -->
    <div class="profile-card">

        <div class="profile-avatar">👩‍🎓</div>

        <h3 id="namaUser">-</h3>
        <p id="emailUser" class="small">-</p>

        <button class="btn-edit" onclick="editNama()">Edit Nama</button>
        <input type="file" id="uploadFoto" accept="image/*">
        <script>
// UPLOAD FOTO
document.getElementById("uploadFoto").addEventListener("change", function(e){
    let file = e.target.files[0];

    if(file){
        let reader = new FileReader();

        reader.onload = function(event){
            localStorage.setItem("fotoUser", event.target.result);
            location.reload();
        }

        reader.readAsDataURL(file);
    }
});
</script>

    </div>

    <!-- INFO BELAJAR -->
    <div class="profile-info">

        <div class="info-box">
            <h4>🧠 Status Belajar</h4>
            <p id="statusBelajar">-</p>
        </div>

        <div class="info-box">
            <h4>🎯 Rekomendasi</h4>
            <p id="rekomendasiText">-</p>
        </div>

    </div>

</div>

<script>

// AMBIL DATA
let nama = localStorage.getItem("namaUser");
let email = localStorage.getItem("emailUser");
let tingkat = localStorage.getItem("tingkat");

// TAMPILKAN
document.getElementById("namaUser").innerText = nama || "-";
document.getElementById("emailUser").innerText = email || "-";

// STATUS
let status = "-";
let rekom = "-";

if(tingkat === "paham"){
    status = "Kamu sudah paham materi 👍";
    rekom = "Lanjut ke materi lanjutan 🚀";
}
else if(tingkat === "cukup"){
    status = "Cukup paham 👌";
    rekom = "Perdalam lagi materi yang sulit";
}
else if(tingkat === "belum"){
    status = "Masih belum paham 📚";
    rekom = "Ulangi dari materi dasar";
}

document.getElementById("statusBelajar").innerText = status;
document.getElementById("rekomendasiText").innerText = rekom;

// EDIT NAMA
function editNama(){
    let baru = prompt("Masukkan nama baru:", nama);
    if(baru){
        localStorage.setItem("namaUser", baru);
        location.reload();
    }
}

</script>

</body>
</html>