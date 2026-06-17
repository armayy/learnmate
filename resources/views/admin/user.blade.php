<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pengguna</title>
    <link rel="stylesheet" href="/admin.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">📘 LearnMate</div>
        <a href="/admin-dashboard">Dashboard</a>
        <a href="/admin-materi">Materi</a>
        <a class="active" href="#">Pengguna</a>
    </div>

    <!-- MAIN -->
    <div class="main-content">

        <div class="topbar">
            <h2>👥 Kelola Pengguna</h2>
        </div>

        <!-- LIST USER -->
        <div id="userList"></div>

    </div>

</div>

<script>

let users = JSON.parse(localStorage.getItem("users")) || [];

let html = "";

// KALAU KOSONG
if(users.length === 0){
    html = `<p style="text-align:center;">Belum ada pengguna 😢</p>`;
}

// LOOP USER
users.forEach((u, i) => {
    html += `
    <div class="user-card">
        <div>
            <b>${u.nama}</b><br>
            <span>${u.email}</span>
        </div>

        <button onclick="hapusUser(${i})">Hapus</button>
    </div>
    `;
});

document.getElementById("userList").innerHTML = html;

// HAPUS USER
function hapusUser(index){
    users.splice(index, 1);
    localStorage.setItem("users", JSON.stringify(users));
    location.reload();
}

</script>

</body>
</html>