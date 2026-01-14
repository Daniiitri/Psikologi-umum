<?php
require "../config.php";
$title = " riwayat - Psikologi Umum";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h1 class="h3 mb-3">Riwayat Diagnosa</h1>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Pasien</th>
                <th>Penyakit</th>
                <th>Tanggal</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>

            <?php
            $no = 1;
            $query = mysqli_query(
                $koneksi,
                " SELECT 
                        r.id_riwayat,
                        u.fullname,
                        py.nama_penyakit,
                        r.tanggal
                        FROM tbl_riwayat r
                        LEFT JOIN tbl_user u 
                            ON r.id_pasien = u.userid
                        LEFT JOIN tbl_penyakit py 
                            ON r.kode_penyakit = py.kode_penyakit
                        ORDER BY r.tanggal DESC "
            );

            while ($r = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= !empty($r['fullname']) ? $r['fullname'] : '<span class="text-danger">User ID Tidak Ada</span>' ?>
                    </td>
                    <td><?= $r['nama_penyakit'] ?></td>
                    <td><?= $r['tanggal'] ?></td>
                    <td>
                        <a href="detail.php?id=<?= $r['id_riwayat'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
</main>

<?php require "../template/footer.php"; ?>