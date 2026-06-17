<!DOCTYPE html>
<html>
<head>
    <title>Materi</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>📚 Materi Pembelajaran</h2>
        <p class="small">Silakan pilih materi untuk mulai belajar</p>
    </div>

    <!-- LIST MATERI -->
    <div id="listMateri" class="materi-grid"></div>

</div>

<!-- MODAL PREVIEW -->
<div id="previewModal" class="modal-preview">
    <div class="modal-box">

        <div class="modal-header">
            <h3 id="judulPreview">Preview Materi</h3>
            <button onclick="tutupPreview()">✖</button>
        </div>

        <iframe id="frameMateri"></iframe>

    </div>
</div>

<script>

// ================= AMBIL DATA =================
let materi = JSON.parse(localStorage.getItem("materi")) || [];
let progress = JSON.parse(localStorage.getItem("progressMateri")) || [];

// ================= RENDER =================
function renderMateri(){

    let html = "";

    // KOSONG
    if(materi.length === 0){
        html = `
        <div style="text-align:center; width:100%;">
            <p>⚠️ Belum ada materi dari guru</p>
        </div>`;
    }

    // LOOP DATA
    materi.forEach((m, i) => {

        let sudah = progress.includes(i);

        html += `
        <div class="materi-card">

            <div class="materi-header">
                <div class="materi-icon">📘</div>
                <h3>${m.judul}</h3>
            </div>

            <p class="small">${m.deskripsi}</p>

            ${
                sudah
                ? `<button class="btn-materi done-btn"
                        onclick="bukaMateri(${i})">
                        ✅ Pelajari Lagi
                   </button>`
                : `<button class="btn-materi"
                        onclick="bukaMateri(${i})">
                        ▶ Mulai Belajar
                   </button>`
            }

        </div>
        `;
    });

    document.getElementById("listMateri").innerHTML = html;
}

// ================= BUKA MATERI =================
function bukaMateri(i){

    let data = materi[i];

    if(!data.file || data.file === ""){
        alert("Materi belum ada file 😊");
        return;
    }

    // JUDUL
    document.getElementById("judulPreview").innerText = data.judul;

    // FRAME
    document.getElementById("frameMateri").src = data.file;

    // MODAL
    document.getElementById("previewModal").style.display = "flex";

    // SIMPAN PROGRESS
    if(!progress.includes(i)){
        progress.push(i);
        localStorage.setItem("progressMateri", JSON.stringify(progress));
    }

    renderMateri();
}

// ================= TUTUP =================
function tutupPreview(){
    document.getElementById("previewModal").style.display = "none";
    document.getElementById("frameMateri").src = "";
}

// ================= INIT =================
renderMateri();

</script>

<style>

/* ================= MODAL ================= */
.modal-preview{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.55);
    justify-content:center;
    align-items:center;
    z-index:999;
}

/* BOX */
.modal-box{
    width:96%;
    height:95%;
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
    animation:zoomIn .25s ease;
    display:flex;
    flex-direction:column;
}

/* HEADER */
.modal-header{
    padding:15px 20px;
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.modal-header h3{
    margin:0;
    font-size:18px;
}

.modal-header button{
    background:white;
    border:none;
    width:35px;
    height:35px;
    border-radius:50%;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
}

/* FRAME */
#frameMateri{
    width:100%;
    height:calc(100% - 65px);
    border:none;
}

/* BUTTON DONE */
.done-btn{
    background:#22c55e !important;
}

/* ANIMASI */
@keyframes zoomIn{
    from{
        transform:scale(.9);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

</style>

</body>
</html>