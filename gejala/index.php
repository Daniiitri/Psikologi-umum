<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
$title = "Data Gejala - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data Gejala</h1>
        <a href="tambah-gejala.php" class="btn btn-outline-primary btn-sm">
            + Gejala Baru
        </a>
    </div>

    <table class="table table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Gejala</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $q = mysqli_query($koneksi, "SELECT * FROM tbl_gejala");
            while ($g = mysqli_fetch_assoc($q)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $g['kode_gejala'] ?></td>
                <td><?= $g['nama_gejala'] ?></td>
                <td><?= $g['deskripsi'] ?></td>
                <td>
                    <a href="edit-gejala.php?kode=<?= $g['kode_gejala'] ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                    <a href="proses-gejala.php?hapus=<?= $g['kode_gejala'] ?>"
                       onclick="return confirm('Hapus gejala ini?')"
                       class="btn btn-sm btn-outline-danger">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<?php require "../template/footer.php"; ?>
