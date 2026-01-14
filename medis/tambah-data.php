<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}
require "../config.php";

$title = "Tambah Data - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";


?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Data Psikologi</h1>
        <a href="<?= $main_url ?>medis" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                <path
                    d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
            </svg>Kembali</a>
    </div>

    <form action="proses-data.php" method="post">
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-body shadow-sm mb-3">
                    <div class="form-group mb-3">
                        <label for="no" class="form-label">No Data Psikologi</label>
                        <input type="text" name="no_rp" class="form-control bg-light" id="nama" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label for="tgl" class="form-label">Tanggal</label>
                        <input type="date" name="tgl" class="form-control" id="tgl" value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group mb-3">
                        <label for="pasien" class="form-label">Pasien</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="pasien_id" name="id" placeholder="ID pasien"
                                readonly>
                            <button class="btn btn-primary" type="button" id="cari" data-bs-toggle="modal"
                                data-bs-target="#modalPasien">
                                <i class="bi bi-search"></i> Cari Pasien
                            </button>
                        </div>
                        <input type="text" id="namaPasien" class="form-control border-0 border-bottom mb-3"
                            placeholder="Nama pasien" readonly>
                        <textarea id="alamatPasien" class="form-control border-0 border-bottom"
                            placeholder="Alamat pasien" rows="1" readonly></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="keluhan" class="form-label">Keluhan</label>
                        <textarea name="keluhan" id="keluhan" class="form-control" rows="3"
                            placeholder="Masukkan keluhan pasien..."></textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-body shadow-sm">
                    <h5 class="card-title">Aksi Pemeriksaan</h5>
                    <hr>
                    <p class="text-muted small">Pastikan semua data pasien sudah benar sebelum menekan tombol simpan.
                    </p>

                    <div class="d-grid gap-2"> <button type="submit" name="simpan" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Data
                        </button>
                        <button type="reset" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i> Reset Form
                        </button>
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label for="diagnosa" class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" id="diagnosa" class="form-control" rows="3"
                        placeholder="hasil diagnosa..."></textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="keterangan gangguan" class="form-label">keterangan gangguan</label>
                    <textarea name="keterangan gangguan" id="keterangan gangguan" class="form-control" rows="3"
                        placeholder="tindakan pertama..."></textarea>
                </div>
                
            </div>

        </div>
    </form>

    <div class="modal fade" id="modalPasien" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <h3>Cari pasien</h3>
                    <table class="table table-responsive table-hover" id="myTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Pasien</th>
                                <th>Nama </th>
                                <th>Alamat</th>
                                <th>Pilih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?=
                                $no = 1;
                            $queryPasien = mysqli_query($koneksi, "SELECT * FROM tbl_pasien");
                            while ($pasien = mysqli_fetch_assoc($queryPasien)) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $pasien['id'] ?></td>
                                    <td><?= $pasien['nama'] ?></td>
                                    <td><?= $pasien['alamat'] ?></td>
                                    <td>
                                        <button type="button" title="pilih pasien" id="cek pasien"
                                            data-id="<?= $pasien['id'] ?>" data-namapasien="<?= $pasien['nama'] ?>"
                                            data-address="<?= $pasien['alamat'] ?>"
                                            class="btn btn-sm btn-outline-primary cekPasien"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                                <path
                                                    d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                                            </svg></button>
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</main>

<script>
    $(document).ready(function () {
        $(document).on('click', '.cekPasien', function () {
            let pasienID = $(this).data('id');
            let pasienName = $(this).data('namapasien');
            let pasienAddress = $(this).data('address');
            $('#pasien_id').val(pasienID);
            $('#namaPasien').val(pasienName);
            $('#alamatPasien').val(pasienAddress);

            $('#modalPasien').modal('hide');
        })
    })
</script>

<?php


require "../template/footer.php";

?>