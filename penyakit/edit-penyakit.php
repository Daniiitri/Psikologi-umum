<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}
require "../config.php";

$title = "Edit penyakit - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$kode_penyakit = ($_GET['kode']);

$queryPenyakit = mysqli_query($koneksi, "SELECT * FROM tbl_penyakit WHERE kode_penyakit = '$kode_penyakit'");
$penyakit = mysqli_fetch_assoc($queryPenyakit);

?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit penyakit</h1>
        <a href="<?= $main_url ?>penyakit" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                <path
                    d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
            </svg>Kembali</a>
    </div>

    <form action="proses-penyakit.php" method="post">
        <div class="">
            <div class="col-lg-8">
                <input type="hidden" name="kode_penyakit" value="<?=$penyakit['kode_penyakit']?>">
                <div class="form-group mb-3">
                    <label for="nama" class="form-label">Nama penyakit
                    </label>
                    <input type="text" name="nama_penyakit" class="form-control" value="<?=$penyakit['nama_penyakit']?>" required>
                </div>
            </div>
            
             <div class="form-group mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required><?= $penyakit['deskripsi']; ?></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="solusi" class="form-label">solusi
                </label>
                <textarea name="solusi" cols="" rows="" class="form-control"
                    required><?=$penyakit['solusi']?></textarea>
            </div>
            <button type="submit" name="update" class="btn btn-outline-primary btn-sm"><svg
                    xmlns="http://www.w3.org/2000/svg" width="15" height="16" fill="currentColor"
                    class="bi bi-box-arrow-down align-bottom" viewBox="0 0 15 16">
                    <path fill-rule="evenodd"
                        d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
                    <path fill-rule="evenodd"
                        d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
                </svg>
                </svg>Update</button>
        </div>
    </form>

</main>

<?php


require "../template/footer.php";

?>