<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

  <!DOCTYPE html>

<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

<!DOCTYPE html>

<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

<!DOCTYPE html>

<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo-box">

        <div class="logo-icon">
            📘
        </div>

        <div>
            <h2>LearnMate</h2>
            <p>Admin Panel</p>
        </div>

    </div>

    <div class="menu-title">
        MENU
    </div>

    <a class="active" href="/admin-dashboard">
        🏠 Dashboard
    </a>

    <a href="/admin-materi">
        📚 Materi
    </a>

    <a href="/admin-user">
        👥 Pengguna
    </a>

    <a href="/admin-laporan">
        📄 Laporan
    </a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <h2>Halo Admin 👋</h2>
            <p class="subtitle">
                Kelola pembelajaran dengan lebih mudah
            </p>
        </div>

        <div class="admin-profile">
            Admin
        </div>

    </div>

    <!-- STATISTIK -->
    <div class="stats-grid">

        <div class="stat-card">
            <h3 id="totalMateri">0</h3>
            <p>Materi</p>
        </div>

        <div class="stat-card">
    <h3>{{ $totalUser }}</h3>
    <p>Pengguna</p>
</div>

        <div class="stat-card">
            <h3 id="totalKategori">0</h3>
            <p>Kategori</p>
        </div>

    </div>

    <!-- MENU -->
<div class="menu-title">
    Kelola Sistem
</div>

<div class="menu-grid-admin">

    <div class="menu-card-admin"
         onclick="location.href='/admin-materi'">

        <div class="icon">📚</div>

        <h4>Kelola Materi</h4>

        <p>Tambah & edit materi</p>

    </div>

    <div class="menu-card-admin"
         onclick="location.href='/admin-user'">

        <div class="icon">👤</div>

        <h4>Kelola Pengguna</h4>

        <p>Manajemen akun siswa</p>

    </div>

    <div class="menu-card-admin"
         onclick="location.href='/admin-laporan'">

        <div class="icon">📊</div>

        <h4>Laporan</h4>

        <p>Monitoring pembelajaran</p>

    </div>

</div>

</div>

</div>

<script>

// Data Materi
let materi =
JSON.parse(localStorage.getItem("materi")) || [];

// Data User

// Data Assessment
let assessment =
JSON.parse(localStorage.getItem("assessmentData")) || [];

// Tampilkan Statistik
document.getElementById("totalMateri").innerText =
materi.length;


document.getElementById("totalKategori").innerText =
assessment.length;

</script>

</body>
</html>

<script>

// DATA MATERI
let materi =
JSON.parse(localStorage.getItem("materi")) || [];

// DATA USER
let users =
JSON.parse(localStorage.getItem("users")) || [];

// DATA ASSESSMENT
let assessment =
JSON.parse(localStorage.getItem("assessmentData")) || [];

// TAMPILKAN TOTAL
document.getElementById("totalMateri").innerText =
materi.length;

document.getElementById("totalUser").innerText =
users.length;

document.getElementById("totalKategori").innerText =
assessment.length;

</script>

</body>
</html>