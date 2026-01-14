<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";
$title = "User - Psikologi Umum";

require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if ($dataUser['jabatan'] != 1) {
    echo "<script>
        alert ('halaman tidak di temukan...');
        window.location = '../index.php';
    </script>";
    exit();
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data User</h1>
    </div>



    <a href="<?= $main_url ?>user/tambah-user.php" class="btn btn-outline-secondary btn-sm mb-3"
        tittle="tambah-user baru">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg"
            viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2" />
        </svg>User Baru
    </a>

    <table class="table table-responsive table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user");
            while ($user = mysqli_fetch_assoc($queryUser)) {
                $jabatan = $user['jabatan'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="col-1">
                        <img src="../asset/gambar/<?= $user['gambar'] ?>" alt="user" class="img-thumbnail rounded-circle 
                            img-fluid">
                    </td>

                    <td><?= $user['username']; ?></td>
                    <td><?= $user['fullname']; ?></td>
                    <td>
                        <?php
                        if ($jabatan == 1) {
                            echo 'Administrator';
                        } else if ($jabatan == 2) {
                            echo 'User';
                        } else {
                            echo 'Dokter';
                        }
                        ?>

                    </td>
                    <td><?= $user['alamat'] ?></td>
                    <td>
                        <a href="edit-user.php?aksi=edit-user&id=<?= $user['userid'] ?>&gambar=<?= $user['gambar'] ?>"
                            class="btn btn-sm btn-outline-warning" title="edit-user"><svg xmlns="http://www.w3.org/2000/svg"
                                width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path
                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                <path fill-rule="evenodd"
                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                            </svg></a>
                        <a href="proses-user.php?aksi=hapus-user&id=<?= $user['userid'] ?>&gambar=<?= $user['gambar'] ?>"
                            onclick="return confirm ('Anda yakin mau menghapus user ini ?')"
                            class="btn btn-sm btn-outline-danger" title="hapus-user"><svg xmlns="http://www.w3.org/2000/svg"
                                width="16" height="16" fill="red" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                            </svg></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>


</main>

<?php


require "../template/footer.php";

?>