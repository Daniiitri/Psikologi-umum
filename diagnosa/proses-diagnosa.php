<?php
session_start();
require "../config.php";

if (!isset($_POST['diagnosa'])) {
    header("location: index.php");
    exit();
}

$gejalaDipilih = $_POST['gejala'] ?? [];

if (count($gejalaDipilih) == 0) {
    echo "<script>
        alert('Pilih minimal satu gejala');
        window.location='index.php';
    </script>";
    exit();
}

$hasil = [];

foreach ($gejalaDipilih as $kode_gejala) {
    $rule = mysqli_query($koneksi, "
        SELECT kode_penyakit 
        FROM tbl_rule 
        WHERE kode_gejala = '$kode_gejala'
    ");

    while ($r = mysqli_fetch_assoc($rule)) {
        $kode_penyakit = $r['kode_penyakit'];
        if (!isset($hasil[$kode_penyakit])) {
            $hasil[$kode_penyakit] = 1;
        } else {
            $hasil[$kode_penyakit]++;
        }
    }
}


arsort($hasil);
$kode_penyakit = array_key_first($hasil);


$penyakit = mysqli_fetch_assoc(mysqli_query($koneksi, " SELECT * FROM tbl_penyakit 
    WHERE kode_penyakit = '$kode_penyakit'
"));


$_SESSION['hasil_diagnosa'] = [
    'penyakit' => $penyakit,
    'skor' => $hasil[$kode_penyakit],
    'total_gejala' => count($gejalaDipilih)
];

$id_pasien = $_SESSION['userid'];
$penyakit_final = $kode_penyakit;
$gejala = $_POST['gejala'];
$tgl = date('Y-m-d H:i:s');

if (!empty($id_pasien) && !empty($penyakit_final)) {
    mysqli_query($koneksi, "INSERT INTO tbl_riwayat (id_pasien, kode_penyakit, tanggal)
    VALUES ('$id_pasien', '$penyakit_final', '$tanggal')
    ");
}
// simpan riwayat utama
mysqli_query($koneksi, "INSERT INTO tbl_riwayat (id_pasien, kode_penyakit)
    VALUES ('$id_pasien', '$kode_penyakit')
");

// ambil id riwayat terakhir
$id_riwayat = mysqli_insert_id($koneksi);

// simpan detail gejala
foreach ($gejala as $kode) {
    mysqli_query($koneksi, " INSERT INTO tbl_riwayat_gejala (id_riwayat, kode_gejala)
        VALUES ('$id_riwayat', '$kode')
    ");
}

header("location: hasil.php");
exit();
