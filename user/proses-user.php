<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("location: ../otentikasi/index.php");
    exit();
}

require "../config.php";

if (isset($_POST['simpan'])) {
    $username = trim(htmlspecialchars($_POST['username']));
    $nama = trim(htmlspecialchars($_POST['fullname']));
    $jabatan = $_POST['jabatan'];
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $gambar = htmlspecialchars($_FILES['gambar']['name']);
    $password = trim(htmlspecialchars($_POST['password']));

    $password_aman = password_hash($password, PASSWORD_DEFAULT);

    $cekUsername = mysqli_query($koneksi, "SELECT * FROM
    tbl_user WHERE username ='$username'");
    if (mysqli_num_rows($cekUsername)) {
        echo "<script>
                alert('username sudah terpakai, user baru gagal di registrasi');
                window.location = 'tambah-user.php';
        </script>";
        return;
    }

    if ($jabatan == '1') {
        $cekAdmin = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE jabatan='1'");
        if (mysqli_num_rows($cekAdmin) > 0) {
            echo "<script>
                    alert('Hanya boleh ada satu akun admin!');
                    window.location='tambah-user.php';
            </script>";
            exit;
        }
    }
    if ($gambar != null) {
        $url = 'tambah-user.php';
        $gambar = uploadGbr($url);
    } else {
        $gambar = 'user.png';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_user VALUES (null,
    '$username', '$nama', '$password', '$jabatan', '$alamat', '$gambar')");
    echo "<script>
                alert('user baru berhasil di registrasi');
                window.location = 'tambah-user.php';
        </script>";
    return;
}

if (@$_GET['aksi'] == 'hapus-user') {
    $id = $_GET['id'];
    $gbr = $_GET['gambar'];

    mysqli_query($koneksi, "DELETE FROM tbl_user WHERE userid = $id");
    if ($gbr != 'user.png') {
        unlink('../asset/gambar/' . $gbr);
    }
    echo "<script>
                alert('user baru berhasil di hapus! ');
                window.location = 'index.php';
        </script>";
    return;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $userLama = trim(htmlspecialchars($_POST['userLama']));
    $username = trim(htmlspecialchars($_POST['username']));
    $nama = trim(htmlspecialchars($_POST['fullname']));
    $jabatan = $_POST['jabatan'];
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $gambar = htmlspecialchars($_FILES['gambar']['name']);
    $gbrLama = htmlspecialchars($_POST['gbrLama']);

    $cekUsername = mysqli_query($koneksi, "SELECT * FROM
    tbl_user WHERE username ='$username'");

    if ($username != $userLama) {
        if (mysqli_num_rows($cekUsername)) {
            echo "<script>
                    alert('username sudah terpakai, data user gagal di perbarui');
                    window.location = 'index.php';
                </script>";
            return;
        }
    }

    if ($jabatan == '1') {
        $cekAdmin = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE jabatan='1'");
        if (mysqli_num_rows($cekAdmin) > 0) {
            echo "<script>
                    alert('Hanya boleh ada satu akun admin!');
                    window.location='tambah-user.php';
            </script>";
            exit;
        }
    }
    if ($gambar != null) {
        $url = 'index.php';
        $gbrUser = uploadGbr($url);
        if ($gbrLama !== 'user.png') {
            @unlink('../asset/gambar/' . $gbrLama);
        }
    } else {
        $gbrUser = $gbrLama;
    }

    mysqli_query($koneksi, "UPDATE tbl_user SET 
    username = '$username', 
    fullname = '$nama',
    jabatan = '$jabatan',
    alamat = '$alamat',
    gambar = '$gbrUser'
    WHERE userid = $id
    ");
    echo "<script>
                alert('data user berhasil di perbarui');
                window.location = 'index.php';
        </script>";
    return;
}

if (isset($_POST['ganti-password'])) {
    $curPass = htmlspecialchars($_POST['oldPass']);
    $newPass = htmlspecialchars($_POST['newPass']);
    $confPass = htmlspecialchars($_POST['confPass']);


    $userLogin = $_SESSION['username'];
    $queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$userLogin'");
    $dataUser = mysqli_fetch_assoc($queryUser);

    if ($newPass !== $confPass) {
        echo "<script>
                alert('password gagal di perbarui, konfirmasi password tidak sama');
                window.location = '../otentikasi/password.php';
        </script>";
        return false;
    }

    if (!password_verify($curPass, $dataUser['password'])) {
        echo "<script>
                alert('password gagal di perbarui, password lama tidak cocok');
                window.location = '../otentikasi/password.php';
        </script>";
        return false;
    } else {
        $pass = password_hash($newPass, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE tbl_user SET password = 
        '$pass' WHERE username = '$userLogin'");
        echo "<script>
                alert('password berhasil di perbarui');
                window.location = '../otentikasi/password.php';
        </script>";
        return true;
    }
}
?>