<!DOCTYPE html>
<html>
<head>
    <title>Rekomendasi Belajar</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>🎯 Rekomendasi Belajar</h2>
        <p class="small">
            Sistem memberikan rekomendasi materi sesuai hasil assessment kamu
        </p>
    </div>

    <!-- HASIL -->
    <div class="rekomendasi-wrapper">
        <div id="hasilRekomendasi"></div>
    </div>

</div>

<script>

let tingkat = localStorage.getItem("tingkat");
let sulit = localStorage.getItem("sulit");

let materi =
JSON.parse(localStorage.getItem("materi")) || [];

let html = "";

function bukaMateri(link){
    window.open(link, "_blank");
}

if(!tingkat){

    html = `
    <div class="rekomendasi-card">
        <h3>⚠️ Belum Ada Data Assessment</h3>
        <p>Silakan isi assessment terlebih dahulu agar sistem dapat memberikan rekomendasi materi.</p>

        <button class="btn-rekomendasi"
        onclick="window.location='/assessment'">
            Isi Assessment
        </button>
    </div>
    `;
}

else{

    html += `
    <div class="rekomendasi-card">

        <h3>📊 Hasil Evaluasi</h3>

        <p><b>Tingkat Pemahaman:</b> ${tingkat}</p>
        <p><b>Materi Sulit:</b> ${sulit}</p>

        <hr>

        <h3>📚 Materi Rekomendasi</h3>
    `;

    let filtered = materi.filter(item =>
        item.judul.toLowerCase().includes(sulit.toLowerCase()) ||
        item.deskripsi.toLowerCase().includes(sulit.toLowerCase())
    );

    if(filtered.length === 0){
        filtered = materi;
    }

    filtered.forEach(item => {

        html += `
        <div class="materi-rekomendasi-item">

            <div>
                <h4>📘 ${item.judul}</h4>
                <p>${item.deskripsi}</p>
            </div>

            <button
            class="btn-rekomendasi"
            onclick="bukaMateri('${item.file}')">
                Buka Materi
            </button>

        </div>
        `;
    });

    html += `</div>`;
}

document.getElementById("hasilRekomendasi").innerHTML = html;

</script>

</body>
</html>