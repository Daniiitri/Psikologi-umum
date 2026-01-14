<?php 
session_start();
require "../config.php"; 

$username = @$_POST['username']; 
$password = @$_POST['password'];

if (empty($username) || empty($password)) {
    echo "<script>
              alert('Username dan password tidak boleh kosong!');
              window.location = 'index.php';
    </script>";
    die();
}

$query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
$row = mysqli_fetch_assoc($query);

if ($row) {
    if (password_verify($password ,$row['password'])) { 
        $_SESSION['userid'] = true;
        $_SESSION['ssUserPS'] = $row['id_user'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['jabatan'] = $row['jabatan'];
        
        header("location: ../index.php"); 
        exit();

    } else {
        echo "<script>
              alert('Username atau Password Anda Salah!');
              window.location = 'index.php';
        </script>";
        die();
    }
} else {
    echo "<script>
          alert('Username atau Password Anda Salah!');
          window.location = 'index.php';
    </script>";
    die();
}
?>