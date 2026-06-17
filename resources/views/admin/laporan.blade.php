<!DOCTYPE html>
<html>
<head>
    <title>Laporan Admin</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo-box">
            <div class="logo-icon">📘</div>
            <div>
                <h2>LearnMate</h2>
                <p>Admin Panel</p>
            </div>
        </div>

        <div class="menu-title">MENU</div>

        <a href="/admin-dashboard">🏠 Dashboard</a>
        <a href="/admin-materi">📚 Materi</a>
        <a href="/admin-user">👥 Pengguna</a>
        <a class="active" href="/admin-laporan">📄 Laporan</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- HEADER -->
        <div class="topbar">

            <div>
                <h2>Laporan Assessment</h2>
                <p class="subtitle">
                    Monitoring hasil self-assessment siswa
                </p>
            </div>

            <div class="admin-badge">
                📊 Statistik Sistem
            </div>

        </div>

        <!-- STATISTIK -->
        <div class="laporan-grid">

            <div class="laporan-card">
                <div class="laporan-icon purple">👥</div>
                <div class="laporan-content">
                    <h3>Total Pengguna</h3>
                    <h1>{{ $totalUser }}</h1>
                </div>
            </div>

            <div class="laporan-card">
                <div class="laporan-icon blue">📚</div>
                <div class="laporan-content">
                    <h3>Total Materi</h3>
                    <h1 id="totalMateri">0</h1>
                </div>
            </div>

            <div class="laporan-card">
                <div class="laporan-icon green">🧠</div>
                <div class="laporan-content">
                    <h3>Total Assessment</h3>
                    <h1 id="totalAssessment">0</h1>
                </div>
            </div>

        </div>

        <!-- ANALISIS -->
        <div class="laporan-grid">

            <div class="laporan-card mini">
                <h3>🔥 Paham</h3>
                <h1 id="paham">0</h1>
            </div>

            <div class="laporan-card mini">
                <h3>👍 Cukup Paham</h3>
                <h1 id="cukup">0</h1>
            </div>

            <div class="laporan-card mini">
                <h3>📚 Belum Paham</h3>
                <h1 id="belum">0</h1>
            </div>

        </div>

        <!-- DETAIL LAPORAN -->
        <div class="form-card">

            <h3>📋 Detail Hasil Assessment</h3>

            <div id="assessmentList"></div>

        </div>

    </div>

</div>

<script>

// DATA
let materi =
JSON.parse(localStorage.getItem("materi")) || [];

let assessment =
JSON.parse(localStorage.getItem("assessmentData")) || [];

// TOTAL
document.getElementById("totalMateri").innerText =
materi.length;

document.getElementById("totalAssessment").innerText =
assessment.length;

// ANALISIS
let paham = 0;
let cukup = 0;
let belum = 0;

assessment.forEach((item)=>{

    if(item.hasil === "paham"){
        paham++;
    }
    else if(item.hasil === "cukup"){
        cukup++;
    }
    else{
        belum++;
    }

});

document.getElementById("paham").innerText = paham;
document.getElementById("cukup").innerText = cukup;
document.getElementById("belum").innerText = belum;

// DETAIL
let html = "";

if(assessment.length === 0){

    html = `
    <div class="empty-card">
        <h3>Belum Ada Assessment 😢</h3>
        <p>Data assessment siswa akan muncul di sini.</p>
    </div>
    `;

}

assessment.forEach((item)=>{

    let warna = "";

    if(item.hasil === "paham"){
        warna = "#dcfce7";
    }
    else if(item.hasil === "cukup"){
        warna = "#dbeafe";
    }
    else{
        warna = "#fee2e2";
    }

    html += `
    <div class="assessment-item"
    style="
        background:${warna};
        padding:20px;
        border-radius:16px;
        margin-bottom:15px;
    ">

        <h3>👤 ${item.nama}</h3>

        <p><b>Tingkat Pemahaman:</b> ${item.hasil}</p>

        <p><b>Materi Sulit:</b> ${item.materi}</p>

        <p><b>Tanggal:</b> ${item.tanggal}</p>

    </div>
    `;
});

document.getElementById("assessmentList").innerHTML =
html;

</script>

</body>
</html>