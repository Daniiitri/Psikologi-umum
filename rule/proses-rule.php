<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";

/* SIMPAN RULE */
if (isset($_POST['simpan'])) {

    $kode_penyakit = $_POST['kode_penyakit'];
    $gejala = $_POST['gejala'];

    if (!empty($gejala)) {
        foreach ($gejala as $g) {
            mysqli_query($koneksi, "
                INSERT INTO tbl_rule (kode_penyakit, kode_gejala)
                VALUES ('$kode_penyakit', '$g')
            ");
        }
    }

    header("location: index.php");
    exit();
}

/* HAPUS  */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "
        DELETE FROM tbl_rule WHERE id_rule='$id'
    ");

    header("location: index.php");
    exit();
}
