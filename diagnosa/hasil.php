<?php
session_start();
require "../config.php";
if (!isset($_SESSION['userid'])) {
    header("location: index.php");
    exit();
}

$data = $_SESSION['hasil_diagnosa'];
$persen = round(($data['skor'] / $data['total_gejala']) * 100, 2);

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <h1 class="h2 mb-4">Hasil Diagnosa</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="text-primary"><?= $data['penyakit']['kode_penyakit']; ?></h4>

            <p class="mt-3">
                <strong>Deskripsi:</strong><br>
                <?= $data['penyakit']['deskripsi']; ?>
            </p>

            <p>
                <strong>Rekomendasi Penanganan:</strong><br>
                <?= $data['penyakit']['solusi']; ?>
            </p>

            <span class="badge bg-success">
                Tingkat Kecocokan: <?= $persen; ?>%
            </span>

            <div class="mt-4">
                <a href="index.php" class="btn btn-secondary btn-sm">
                    Diagnosa Ulang
                </a>
            </div>
        </div>
    </div>
</main>

<?php require "../template/footer.php"; ?>