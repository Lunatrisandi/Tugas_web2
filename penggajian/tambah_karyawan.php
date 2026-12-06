<!DOCTYPE html>
<html>
<head>
<title>Tambah Karyawan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Tambah Karyawan</h2>

<form method="POST">

    <input type="text" name="nik" class="form-control mb-2"
           placeholder="NIK">

    <input type="text" name="nama" class="form-control mb-2"
           placeholder="Nama">

    <input type="text" name="jabatan" class="form-control mb-2"
           placeholder="Jabatan">

    <input type="date" name="tgl_masuk"
           class="form-control mb-2">

    <input type="number" name="gaji_pokok"
           class="form-control mb-2"
           placeholder="Gaji Pokok">

    <input type="number" name="tunj_jabatan"
           class="form-control mb-2"
           placeholder="Tunjangan">

    <input type="number" name="uang_makan"
           class="form-control mb-2"
           placeholder="Uang Makan">

    <button class="btn btn-success" name="simpan">
        Simpan
    </button>

</form>

<?php

include "koneksi.php";

if(isset($_POST['simpan']))
{
    mysqli_query($conn,"
        INSERT INTO karyawan
        VALUES(
        '$_POST[nik]',
        '$_POST[nama]',
        '$_POST[jabatan]',
        '$_POST[tgl_masuk]',
        '$_POST[gaji_pokok]',
        '$_POST[tunj_jabatan]',
        '$_POST[uang_makan]'
        )
    ");

    echo "<script>
            alert('Data berhasil disimpan');
            location='dashboard.php';
          </script>";
}
?>

</div>
</body>
</html>