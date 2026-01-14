<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
$title = "Data Rule Diagnosa";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Rule Diagnosa</h1>
    <a href="tambah-rule.php" class="btn btn-outline-primary btn-sm">
        + Tambah Rule
    </a>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Penyakit</th>
            <th>Gejala</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "
            SELECT r.id_rule, p.nama_penyakit, g.nama_gejala
            FROM tbl_rule r
            JOIN tbl_penyakit p ON r.kode_penyakit = p.kode_penyakit
            JOIN tbl_gejala g ON r.kode_gejala = g.kode_gejala
            ORDER BY p.nama_penyakit
        ");

        while ($r = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['nama_penyakit'] ?></td>
            <td><?= $r['nama_gejala'] ?></td>
            <td>
                <a href="proses-rule.php?hapus=<?= $r['id_rule'] ?>"
                   onclick="return confirm('Hapus rule ini?')"
                   class="btn btn-sm btn-outline-danger">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</main>

<?php require "../template/footer.php"; ?>
