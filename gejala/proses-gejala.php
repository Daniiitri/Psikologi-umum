<?php
session_start();
require "../config.php";

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi, "INSERT INTO tbl_gejala VALUES ('$kode','$nama','$deskripsi')");
    header("location: index.php");
}

if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    mysqli_query($koneksi,
        "DELETE FROM tbl_rule WHERE kode_gejala='$kode'"
    );

    mysqli_query($koneksi,
        "DELETE FROM tbl_gejala WHERE kode_gejala='$kode'"
    );
    header("location: index.php");
}

if (isset($_POST['update'])) {
    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi, "UPDATE tbl_gejala SET 
        nama_gejala='$nama',
        deskripsi='$deskripsi'
        WHERE kode_gejala='$kode'
    ");
    header("location: index.php");
}
