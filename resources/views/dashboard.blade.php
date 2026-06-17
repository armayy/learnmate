<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<!-- 🔴 PROFILE BULAT POJOK -->
<div class="topbar-profile">

    <div class="profile-btn" onclick="toggleMenu()" id="profileIcon">
</div>

    <div id="dropdownMenu" class="dropdown-menu">
        <p onclick="window.location='/profile'">👤 Lihat Profil</p>
        <p onclick="logout()">🚪 Logout</p>
    </div>

</div>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2 id="welcomeText">Halo 👋</h2>
        <p class="small" id="subText">Semangat belajar hari ini ya!</p>
    </div>

    <!-- SEARCH -->
    <div class="search">
        <input placeholder="Cari materi yang ingin kamu pelajari...">
    </div>

    <!-- MENU -->
    <div class="menu-grid">

        <div class="card" onclick="window.location='/materi'">
            <div class="icon">📚</div>
            <h3>Materi</h3>
            <p class="small">Pelajari materi dengan mudah</p>
        </div>

        <div class="card" onclick="window.location='/assessment'">
            <div class="icon">🧠</div>
            <h3>Assessment</h3>
            <p class="small">Uji pemahaman kamu</p>
        </div>

        <div class="card" onclick="window.location='/rekomendasi'">
            <div class="icon">🎯</div>
            <h3>Rekomendasi</h3>
            <p class="small">Materi sesuai kebutuhanmu</p>
        </div>

    </div>

</div>

<script>

// ================= USER =================
let nama = localStorage.getItem("namaUser");

if(nama && nama !== "null"){
    document.getElementById("welcomeText").innerText =
        "Halo, " + nama + " 👋";

    document.getElementById("subText").innerText =
        "Siap belajar hari ini? Yuk lanjutkan!";
} else {
    document.getElementById("welcomeText").innerText =
        "Halo 👋";

    document.getElementById("subText").innerText =
        "Silakan login terlebih dahulu ya";
}

// ================= DROPDOWN =================
function toggleMenu(){
    let menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

function logout(){
    localStorage.clear();
    window.location = "/";
}

// klik luar nutup
window.onclick = function(e){
    if(!e.target.closest(".profile-btn")){
        document.getElementById("dropdownMenu").style.display = "none";
    }
}

</script>
<script>
// AMBIL DATA
let namaUser = localStorage.getItem("namaUser");
let fotoUser = localStorage.getItem("fotoUser");

let icon = document.getElementById("profileIcon");

// JIKA ADA FOTO
if(fotoUser){
    icon.innerHTML = `<img src="${fotoUser}" class="foto-profile">`;
}
else if(namaUser){
    // INISIAL NAMA
    let inisial = namaUser.charAt(0).toUpperCase();
    icon.innerText = inisial;
}
else{
    icon.innerText = "👤";
}
</script>

</body>
</html>