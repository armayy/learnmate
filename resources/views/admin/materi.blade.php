<!DOCTYPE html>
<html>
<head>
    <title>Kelola Materi</title>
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

    <a href="/admin-dashboard">
        🏠 Dashboard
    </a>

    <a class="active" href="/admin-materi">
        📚 Materi
    </a>

    <a href="/admin-user">
        👥 Pengguna
    </a>

    <a href="/admin-laporan">
        📄 Laporan
    </a>

</div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- HEADER -->
        <div class="topbar">
            <div>
                <h2>Kelola Materi</h2>
                <p class="subtitle">Tambah dan atur materi pembelajaran</p>
            </div>
        </div>

        <!-- FORM -->
        <div class="form-card">
            <h3>➕ Tambah Materi</h3>

            <div class="form-group">
                <label>Judul Materi</label>
                <input id="judul" placeholder="Contoh: Dasar Jaringan">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <input id="deskripsi" placeholder="Penjelasan singkat materi">
            </div>

            <div class="form-group">
                <label>Link Google Drive</label>
                <input id="fileMateri" placeholder="Tempel link Google Drive di sini">
            </div>

            <button class="btn-primary" onclick="tambahMateri()">
                Simpan Materi
            </button>
        </div>

        <!-- LIST -->
        <div class="materi-admin-grid" id="listMateri"></div>

    </div>

</div>

<script>

// ================= UTIL =================
function getIcon(link){
    if(!link) return "📘";
    if(link.includes("pdf")) return "📄";
    if(link.includes("presentation")) return "📊";
    if(link.includes("video")) return "🎥";
    return "📘";
}

function formatDriveLink(link){
    if(link.includes("drive.google.com")){
        let id = link.split("/d/")[1];
        if(id){
            id = id.split("/")[0];
            return `https://drive.google.com/file/d/${id}/preview`;
        }
    }
    return link;
}
function previewMateri(link){
    document.getElementById("previewModal").style.display = "flex";
    document.getElementById("framePreview").src = link;
}

function tutupPreview(){
    document.getElementById("previewModal").style.display = "none";
    document.getElementById("framePreview").src = "";
}

// ================= DATA =================
let data = JSON.parse(localStorage.getItem("materi")) || [];

// ================= RENDER =================
function render(){

    let html = "";

    if(data.length === 0){
        html = `<p style="text-align:center;">Belum ada materi 😢</p>`;
    }

    data.forEach((item, i) => {
        html += `
        <div class="materi-card-admin">

            <div style="font-size:28px;">
                ${getIcon(item.original)}
            </div>

            <h3>${item.judul}</h3>
            <p class="materi-desc">${item.deskripsi}</p>

            ${item.file ? `
            <button class="btn-file" onclick="previewMateri('${item.file}')">
    👁 Preview
</button>
            </a>` : ""}

            <div class="action">
                <button class="btn-edit" onclick="editMateri(${i})">Edit</button>
                <button class="btn-delete" onclick="hapusMateri(${i})">Hapus</button>
            </div>

        </div>
        `;
    });

    document.getElementById("listMateri").innerHTML = html;
}

// ================= TAMBAH =================
function tambahMateri(){

    let judul = document.getElementById("judul").value.trim();
    let deskripsi = document.getElementById("deskripsi").value.trim();
    let link = document.getElementById("fileMateri").value.trim();

    if(judul === "" || deskripsi === "" || link === ""){
        alert("Isi semua data ya!");
        return;
    }

    let formattedLink = formatDriveLink(link);

    data.push({
        judul: judul,
        deskripsi: deskripsi,
        file: formattedLink,
        original: link
    });

    simpan();
}

// ================= SIMPAN =================
function simpan(){
    localStorage.setItem("materi", JSON.stringify(data));
    resetForm();
    render();
}

// ================= HAPUS =================
function hapusMateri(i){
    if(confirm("Yakin mau hapus?")){
        data.splice(i,1);
        simpan();
    }
}

// ================= EDIT =================
function editMateri(i){
    let judulBaru = prompt("Edit judul:", data[i].judul);
    let deskBaru = prompt("Edit deskripsi:", data[i].deskripsi);

    if(judulBaru && deskBaru){
        data[i].judul = judulBaru;
        data[i].deskripsi = deskBaru;
        simpan();
    }
}

// ================= RESET =================
function resetForm(){
    document.getElementById("judul").value = "";
    document.getElementById("deskripsi").value = "";
    document.getElementById("fileMateri").value = "";
}

// ================= INIT =================
render();

</script>
<!-- MODAL PREVIEW -->
<div id="previewModal" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <span>📘 Preview Materi</span>
            <button onclick="tutupPreview()">✖</button>
        </div>

        <iframe id="framePreview"></iframe>

    </div>
</div>
</body>
</html>