<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";


if (isset($_POST['simpan'])) {

    $kode_penyakit = trim(htmlspecialchars($_POST['kode_penyakit']));
    $nama_penyakit = trim(htmlspecialchars($_POST['nama_penyakit']));
    $deskripsi     = trim(htmlspecialchars($_POST['deskripsi']));
    $solusi        = trim(htmlspecialchars($_POST['solusi']));

    mysqli_query($koneksi, "
        INSERT INTO tbl_penyakit 
        (kode_penyakit, nama_penyakit, deskripsi, solusi)
        VALUES 
        ('$kode_penyakit', '$nama_penyakit', '$deskripsi', '$solusi')
    ");

    header("location: index.php?msg=added");
    exit();
}


if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus-penyakit') {

    $kode_penyakit = $_GET['kode'];

    mysqli_query($koneksi, "
        DELETE FROM tbl_penyakit
        WHERE kode_penyakit = '$kode_penyakit'
    ");

    header("location: index.php?msg=deleted");
    exit();
}

if (isset($_POST['update'])) {

    $kode_penyakit = trim(htmlspecialchars($_POST['kode_penyakit']));
    $nama_penyakit = trim(htmlspecialchars($_POST['nama_penyakit']));
    $deskripsi     = trim(htmlspecialchars($_POST['deskripsi']));
    $solusi        = trim(htmlspecialchars($_POST['solusi']));

    mysqli_query($koneksi, "
        UPDATE tbl_penyakit SET
            nama_penyakit = '$nama_penyakit',
            deskripsi     = '$deskripsi',
            solusi        = '$solusi'
        WHERE kode_penyakit = '$kode_penyakit'
    ");

    header("location: index.php?msg=updated");
    exit();
}

// fallback
header("location: index.php");
exit();
