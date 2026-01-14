<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";

$title = "Edit Gejala - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

// ambil kode gejala dari URL
if (!isset($_GET['kode'])) {
    header("location: index.php");
    exit();
}

$kode = $_GET['kode'];

// query data gejala
$query = mysqli_query($koneksi, "
    SELECT * FROM tbl_gejala 
    WHERE kode_gejala = '$kode'
");

$g = mysqli_fetch_assoc($query);

if (!$g) {
    echo "<script>
        alert('Data gejala tidak ditemukan');
        window.location = 'index.php';
    </script>";
    exit();
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Gejala</h1>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            Kembali
        </a>
    </div>

    <form action="proses-gejala.php" method="post">
        <div class="col-lg-8">

            <!-- kode gejala (hidden) -->
            <input type="hidden" name="kode_gejala" value="<?= $g['kode_gejala']; ?>">

            <div class="mb-3">
                <label class="form-label">Kode Gejala</label>
                <input type="text" class="form-control"
                       value="<?= $g['kode_gejala']; ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Gejala</label>
                <input type="text" name="nama_gejala"
                       class="form-control"
                       value="<?= $g['nama_gejala']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Gejala</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          required><?= $g['deskripsi']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-outline-primary btn-sm">
                Simpan Perubahan
            </button>

            <a href="index.php" class="btn btn-outline-danger btn-sm">
                Batal
            </a>
        </div>
    </form>
</main>

<?php
require "../template/footer.php";
?>
