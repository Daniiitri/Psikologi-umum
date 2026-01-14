<?php
session_start();
require "../config.php"; 
if (!isset($_GET['id'])) {
    header("location: index.php");
    exit();
}

$id = $_GET['id'];

// 3. Query dengan JOIN lengkap untuk mengambil Nama Pasien dan Nama Penyakit
$sqlDetail = "SELECT r.*, p.fullname, py.nama_penyakit, py.solusi 
              FROM tbl_riwayat r
              LEFT JOIN tbl_user p ON r.id_pasien = p.userid
              LEFT JOIN tbl_penyakit py ON r.kode_penyakit = py.kode_penyakit
              WHERE r.id_riwayat = '$id'";

$query = mysqli_query($koneksi, $sqlDetail);
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='index.php';</script>";
    exit();
}
$title = "Detail Riwayat - Psikologi Umum";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Hasil Detail Diagnosa</h1>
    </div>

    <div class="card col-lg-8 shadow-sm">
        <div class="card-header bg-primary text-white">
            Laporan Hasil Diagnosa
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="30%">Nama Pasien</th>
                    <td>: <?= $data['fullname'] ?></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>: <?= date('d F Y H:i', strtotime($data['tanggal'])) ?></td>
                </tr>
                <tr>
                    <th>Hasil Diagnosa</th>
                    <td>: <span class="badge bg-danger"><?= $data['nama_penyakit'] ?></span></td>
                </tr>
            </table>
            <hr>
            <h5>Rekomendasi / Solusi :</h5>
            <div class="p-3 bg-light border rounded">
                <?= $data['solusi'] ?>
            </div>
        </div>
        <div class="card-footer">
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
            <button onclick="window.print()" class="btn btn-success btn-sm">Cetak Laporan</button>
        </div>
    </div>
</main>

<?php require "../template/footer.php"; ?>