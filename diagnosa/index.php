<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
$title = "Diagnosa Pasien";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <h1 class="h2 mb-4">Diagnosa Gangguan Psikologis</h1>

    <form action="proses-diagnosa.php" method="post">
        <div class="card shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">Pilih Gejala yang Dialami</h5>

                <?php
                $gejala = mysqli_query($koneksi, "SELECT * FROM tbl_gejala ORDER BY kode_gejala ASC");
                while ($g = mysqli_fetch_assoc($gejala)) {
                ?>
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="gejala[]"
                               value="<?= $g['kode_gejala']; ?>"
                               id="<?= $g['kode_gejala']; ?>">
                        <label class="form-check-label" for="<?= $g['kode_gejala']; ?>">
                            <strong><?= $g['kode_gejala']; ?></strong> - <?= $g['nama_gejala']; ?>
                        </label>
                    </div>
                <?php } ?>

                <button type="submit" name="diagnosa" class="btn btn-primary mt-4">
                    Proses Diagnosa
                </button>
            </div>
        </div>
    </form>
</main>

<?php require "../template/footer.php"; ?>
