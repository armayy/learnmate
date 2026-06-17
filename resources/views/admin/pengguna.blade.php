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
        <a class="active" href="/admin-user">👥 Pengguna</a>
        <a href="/admin-laporan">📄 Laporan</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- HEADER -->
        <div class="user-header">

            <div>
                <h2>Kelola Pengguna</h2>
                <p class="subtitle">
                    Daftar akun siswa yang telah mendaftar di LearnMate
                </p>
            </div>

            <div class="total-box">
                👥 {{ count($users) }} Pengguna
            </div>

        </div>

        <!-- SEARCH -->
        <div class="search-user-box">
            <input
                type="text"
                id="searchUser"
                placeholder="Cari nama atau email pengguna..."
                onkeyup="cariUser()">
        </div>

        <!-- USER GRID -->
        <div class="user-grid" id="userGrid">

            @forelse($users as $user)

            <div class="user-card">

                <div class="user-top">

                    <div class="avatar-circle">
                        {{ strtoupper(substr($user->name,0,1)) }}
                    </div>

                    <div class="user-info">
                        <h3>{{ $user->name }}</h3>
                        <p>{{ $user->email }}</p>
                    </div>

                </div>

                <div class="user-status">
                    <span class="badge-active">
                        Aktif
                    </span>
                </div>

            </div>

            @empty

            <div class="empty-card">
                <div class="empty-icon">😢</div>
                <h3>Belum Ada Pengguna</h3>
                <p>Belum ada siswa yang mendaftar saat ini.</p>
            </div>

            @endforelse

        </div>

    </div>

</div>

<script>

function cariUser(){

    let input =
    document.getElementById("searchUser")
    .value.toLowerCase();

    let cards =
    document.querySelectorAll(".user-card");

    cards.forEach(card => {

        let nama =
        card.querySelector("h3")
        .innerText.toLowerCase();

        let email =
        card.querySelector("p")
        .innerText.toLowerCase();

        if(
            nama.includes(input) ||
            email.includes(input)
        ){
            card.style.display = "block";
        }else{
            card.style.display = "none";
        }

    });

}

</script>

</body>
</html>