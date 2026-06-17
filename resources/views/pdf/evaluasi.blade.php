<!DOCTYPE html>
<html>
<head>
    <title>Hasil Evaluasi RPP</title>
    <style>
        body {
            font-family: Arial;
        }
        h2 {
            text-align: center;
        }
        .box {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>Hasil Evaluasi RPP</h2>

<div class="box">
    <p><b>Nama Guru:</b> {{ $rpp->nama_guru }}</p>
    <p><b>Mata Pelajaran:</b> {{ $rpp->mata_pelajaran }}</p>
    <p><b>Kelas:</b> {{ $rpp->kelas }}</p>
</div>

<div class="box">
    <p><b>Tujuan:</b><br>{{ $rpp->tujuan_pembelajaran }}</p>
    <p><b>Kegiatan:</b><br>{{ $rpp->kegiatan_pembelajaran }}</p>
    <p><b>Penilaian:</b><br>{{ $rpp->penilaian }}</p>
</div>

<div class="box">
    <p><b>Skor:</b> {{ $rpp->skor }}</p>
    <p><b>Kategori:</b> {{ $kategori }}</p>
</div>


</body>
</html>