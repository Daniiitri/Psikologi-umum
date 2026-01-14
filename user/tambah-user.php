<?php
session_start();
if (!isset($_SESSION['userid'])) {
  header("location: ../otentikasi/index.php");
  exit();
}
require "../config.php";

$title = "Tambah User - Psikologi Umum";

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
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">User Baru</h1>
    <a href="<?= $main_url ?>user" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg" width="16"
        height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
        <path
          d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
      </svg>Kembali</a>
  </div>

  <form action="proses-user.php" method="post" enctype="multipart/form-data">
    <div class="row">
      <div class="col-lg-4 mb-4 text-center">
        <div class="px-4 mb-4">
          <img src="<?= $main_url ?>asset/gambar/user.png" alt="user" class="img-thumbnail mb-3 rounded-circle tampil"
            width="120px">
          <input type="file" class="form-control form-control-sm" name="gambar" onchange="imgView()" id="gambar">
          <span class="text-sm">Type file gambar JPG | PNG | GIF</span><br>
          <span class="text-sm">width=Height</span>
        </div>
        <button type="reset" class="btn btn-outline-danger btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16"
            height="14" fill="currentColor" class="bi bi-x-lg align-center" viewBox="0 0 16 14">
            <path
              d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
          </svg> Reset</button>
        <button type="submit" name="simpan" class="btn btn-outline-primary btn-sm"><svg
            xmlns="http://www.w3.org/2000/svg" width="15" height="16" fill="currentColor" class="bi bi-box-arrow-down align-bottom"
            viewBox="0 0 15 16">
            <path fill-rule="evenodd"
              d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
            <path fill-rule="evenodd"
              d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
          </svg>
          </svg> Simpan</button>
      </div>
      <div class="col-lg-8">
        <div class="form-group mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" class="form-control" id="username" 
          placeholder="masukan username" autocomplete="off" autofocus required>
        </div>

        <div class="form-group mb-3">
          <label for="fullname" class="form-label">Fullname</label>
          <input type="text" name="fullname" class="form-control" id="fullname" 
          placeholder="masukan nama lengkap user" required>
        </div>

        <div class="form-group mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="password" 
          placeholder="masukan password user" required>
        </div>

        <div class="form-group mb-3">
          <label for="jabatan" class="form-label">Jabatan</label>
          <select name="jabatan" id="jabatan" class="form-select" required>
            <option value="">-- pilih jabatan --</option>
            <option value="1">Administrator</option>
            <option value="2">User</option>
            <option value="3">Dokter</option>
          </select>
        </div>
         <div class="form-group mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <textarea name="alamat" id="alamat" cols="3" rows="" class="form-control"
          placeholder="masukan alamat user"></textarea>
        </div>
      </div>
    </div>
  </form>
</main>

<script>
  function imgView() {
    let gambar = document.getElementById('gambar');
    let tampil = document.querySelector('.tampil');

    let fileReader = new FileReader();
    fileReader.readAsDataURL(gambar.files[0]);
    
    fileReader.addEventListener('load', (e)=> {
      tampil.src = e.target.result;
    })
  }
</script>

<?php


require "../template/footer.php";

?>