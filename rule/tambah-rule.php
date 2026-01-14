<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
$title = "Tambah Rule Diagnosa";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">

<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Rule Diagnosa</h1>
</div>

<form action="proses-rule.php" method="post">

<div class="col-lg-6 mb-3">
    <label class="form-label">Pilih Penyakit</label>
    <select name="kode_penyakit" class="form-control" required>
        <option value="">-- pilih penyakit --</option>
        <?php
        $p = mysqli_query($koneksi, "SELECT * FROM tbl_penyakit");
        while ($row = mysqli_fetch_assoc($p)) {
        ?>
        <option value="<?= $row['kode_penyakit'] ?>">
            <?= $row['nama_penyakit'] ?>
        </option>
        <?php } ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Pilih Gejala</label>
    <div class="row">
        <?php
        $g = mysqli_query($koneksi, "SELECT * FROM tbl_gejala");
        while ($gejala = mysqli_fetch_assoc($g)) {
        ?>
        <div class="col-md-6">
            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       name="gejala[]"
                       value="<?= $gejala['kode_gejala'] ?>">
                <label class="form-check-label">
                    <?= $gejala['nama_gejala'] ?>
                </label>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<button type="submit" name="simpan" class="btn btn-outline-primary btn-sm">
    Simpan Rule
</button>

<a href="index.php" class="btn btn-outline-secondary btn-sm">
    Kembali
</a>

</form>

</main>

<?php require "../template/footer.php"; ?>
