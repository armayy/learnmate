<!DOCTYPE html>
<html>
<head>
    <title>Assessment Belajar</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>🧠 Self Assessment</h2>
        <p class="small">
            Isi assessment untuk mengetahui tingkat pemahamanmu terhadap materi yang telah dipelajari.
        </p>
    </div>

    <!-- BOX -->
    <div class="assessment-box">

        <!-- TINGKAT -->
        <div class="question">
            <label>Tingkat Pemahaman</label>

            <select id="tingkat" class="select">

                <option value="">
                    -- Pilih Tingkat Pemahaman --
                </option>

                <option value="Paham">
                    🔥 Paham
                </option>

                <option value="Cukup Paham">
                    👍 Cukup Paham
                </option>

                <option value="Belum Paham">
                    📚 Belum Paham
                </option>

            </select>
        </div>

        <!-- MATERI SULIT -->
        <div class="question">
            <label>Materi yang Dianggap Sulit</label>

            <input
                id="sulit"
                class="input-text"
                placeholder="Contoh: Subnetting"
            >
        </div>

        <!-- BUTTON -->
        <button
            class="btn-submit"
            onclick="proses()">

            Simpan Assessment

        </button>

        <!-- HASIL -->
        <div
            id="hasil"
            class="result-box"
            style="display:none;">
        </div>

    </div>

</div>

<script>

function proses(){

    let tingkat =
    document.getElementById("tingkat").value;

    let sulit =
    document.getElementById("sulit").value;

    let nama =
    localStorage.getItem("namaUser") || "Siswa";

    if(
        tingkat === "" ||
        sulit === ""
    ){
        alert("Isi semua data terlebih dahulu 😊");
        return;
    }

    let tanggal =
    new Date().toLocaleDateString();

    // ==========================
    // SIMPAN DATA UNTUK LAPORAN
    // ==========================

    let assessment =
    JSON.parse(
        localStorage.getItem("assessmentData")
    ) || [];

    assessment.push({

        nama: nama,
        hasil: tingkat,
        materi: sulit,
        tanggal: tanggal

    });

    localStorage.setItem(
        "assessmentData",
        JSON.stringify(assessment)
    );

    // ==========================
    // SIMPAN UNTUK REKOMENDASI
    // ==========================

    localStorage.setItem(
        "tingkat",
        tingkat
    );

    localStorage.setItem(
        "sulit",
        sulit
    );

    // ==========================
    // TAMPILKAN HASIL
    // ==========================

    document.getElementById("hasil").style.display = "block";

    document.getElementById("hasil").innerHTML = `

        <h3>📋 Assessment Berhasil Disimpan</h3>

        <p><b>Nama:</b> ${nama}</p>

        <p><b>Tingkat Pemahaman:</b> ${tingkat}</p>

        <p><b>Materi Sulit:</b> ${sulit}</p>

        <p><b>Tanggal:</b> ${tanggal}</p>

        <br>

        <button
        class="btn-submit"
        onclick="window.location='/rekomendasi'">

            Lihat Rekomendasi Materi

        </button>
    `;
}

</script>

</body>
</html>