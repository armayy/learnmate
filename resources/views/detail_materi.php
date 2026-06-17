<!DOCTYPE html>
<html>
<head>
    <title>Detail Materi</title>
    <link rel="stylesheet" href="/dashboard.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h2>📘 Detail Materi</h2>
    </div>

    <div class="materi-card">

        <h3 id="judul"></h3>
        <p id="isi" class="small"></p>

    </div>

</div>

<script>
let nama = "{{ $nama }}";

let isi = "";

// LOGIKA MATERI
if(nama === "dasar"){
    isi = "Materi dasar jaringan membahas konsep jaringan komputer...";
}
else if(nama === "ip"){
    isi = "IP Address adalah identitas unik dalam jaringan...";
}
else if(nama === "subnet"){
    isi = "Subnetting adalah teknik pembagian jaringan...";
}

document.getElementById("judul").innerHTML = nama.toUpperCase();
document.getElementById("isi").innerHTML = isi;
</script>

</body>
</html>