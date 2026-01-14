<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}
require "../config.php";

$title = "tambah penyakit - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if ($dataUser['jabatan'] == 3) {
    echo "<script>
        alert ('halaman tidak di temukan...');
        window.location = '../index.php';
    </script>";
    exit();
}

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert = "";

if ($msg == 'added') {
    $alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✔ Data penyakit berhasil ditambahkan</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">tambah penyakit</h1>
        <a href="<?= $main_url ?>penyakit" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg"
                width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                <path
                    d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
            </svg>Kembali</a>
    </div>

    <form action="proses-penyakit.php" method="post">
        <div class="">
            <div class="col-lg-8">
                <?php if ($msg !== '') {
                    echo $alert;
                }
                ?>
                <div class="form-group mb-3">
                    <label for="kode_penyakit" class="form-label">kode penyakit
                    </label>
                    <input type="text" name="kode_penyakit" class="form-control" placeholder="Contoh: P01" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Penyakit</label>
                <input type="text" name="nama_penyakit" class="form-control" placeholder="Nama penyakit" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Penjelasan penyakit"
                    required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Solusi / Rekomendasi Penanganan</label>
                <textarea name="solusi" class="form-control" rows="3" placeholder="Saran penanganan"
                    required></textarea>
            </div>

            <button type="reset" class="btn btn-outline-danger btn-sm"><svg xmlns="http://www.w3.org/2000/svg"
                    width="16" height="14" fill="currentColor" class="bi bi-x-lg align-center" viewBox="0 0 16 14">
                    <path
                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                </svg> Reset</button>
            <button type="submit" name="simpan" class="btn btn-outline-primary btn-sm"><svg
                    xmlns="http://www.w3.org/2000/svg" width="15" height="16" fill="currentColor"
                    class="bi bi-box-arrow-down align-bottom" viewBox="0 0 15 16">
                    <path fill-rule="evenodd"
                        d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
                    <path fill-rule="evenodd"
                        d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
                </svg>
                </svg> Simpan</button>
        </div>
    </form>

</main>

<?php


require "../template/footer.php";

?>