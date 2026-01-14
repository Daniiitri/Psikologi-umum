<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
if (isset($_POST['simpan'])) {
    $nama = trim(htmlspecialchars($_POST['nama']));
    $tglLahir = $_POST['tgl_lahir'];
    $gender = $_POST['gender'];
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $id = date('ymdhis');

    mysqli_query($koneksi, "INSERT INTO tbl_pasien VALUES 
     ('$id', '$nama', '$tglLahir', '$gender', '$alamat')");
    echo "<script>
                alert('pasien baru berhasil di registrasi');
                window.location = 'tambah-pasien.php';
        </script>";
    return;
}
if (@$_GET['aksi'] == 'hapus-pasien') {
    $id = $_GET['id'];

    mysqli_query($koneksi, "DELETE FROM tbl_pasien WHERE id = $id");
    echo "<script>
                alert('pasien berhasil di hapus! ');
                window.location = 'index.php';
        </script>";
    return;
}
if (isset($_POST['update'])) {
    $nama = trim(htmlspecialchars($_POST['nama']));
    $tglLahir = $_POST['tgl_lahir'];
    $gender = $_POST['gender'];
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $id = trim(htmlspecialchars($_POST['id']));
    mysqli_query($koneksi, "UPDATE tbl_pasien SET
                                         nama = '$nama',    
                                         tgl_lahir = '$tglLahir',
                                         gender = '$gender',
                                         alamat = '$alamat'
                                         WHERE id = '$id'");
    echo "<script>
                alert('data pasien berhasil di perbarui');
                window.location = 'index.php';
        </script>";
    return;
}

?>