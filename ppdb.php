<?php
ob_start();
session_start();
require_once "query.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- css -->
  <link rel="stylesheet" href="css/ppdb.css" />
  <!-- sweetalert -->
  <script src="utils/sweetalert/sweetalert.min.js" type="text/javascript"></script>
  <link rel="stylesheet" href="assets/font-awesome-4.7.0/css/font-awesome.min.css">
  <link
    rel="Icon"
    type="image/png"
    href="assets/img/logo_tk_tiga_putra-removebg.png" />
  <title>PPDB</title>
</head>

<body>
  <!-- Navbar -->
  <div class="navbar">
    <div class="brand" style="width:25%;">
      <img src="assets/img/logo_tk_tiga_putra-removebg.png" alt="" />
      <h3>TK Putra III</h3>
    </div>
    <ul class="box-link">
      <li><a href="index.php">Home</a></li>
      <li><a href="Profile.php">Profile</a></li>
      <li><a href="News.php">News</a></li>
      <li><a href="ppdb.php">PPDB</a></li>
      <li><a href="cetak.php">Cetak Bukti Pendaftaran</a></li>
      <li><a href="admin/index.php">Login</a></li>
    </ul>
  </div>
  <!-- ======= -->

  <!-- ppdb -->
  <div class="ppdb">
    <h1>PENERIMAAN PESERTA DIDIK BARU TAHUN AJARAN 2025/2026</h1>
  </div>

  <!-- === -->

  <!-- syarat masuk dan waktu tempat pendaftaran -->

  <div class="wrapper">
    <div class="syarat">
      <h2 class="syr">Syarat Pendaftaran Peserta Didik Baru</h2>
      <ul>
        <li>Menerima KB, Kelompok A & B</li>
        <li>Usia 3-6 Tahun</li>
        <li>Fotokopi Kartu Keluarga</li>
        <li>Fotokopi Akta Kelahiran</li>
        <li>Mengisi Formulir Pendaftaran</li>
      </ul>
    </div>
    <div class="wt">
      <h2 class="wkt">Waktu dan Tempat Pendaftaran</h2>
      <h3 class="per">Periode Pendaftaran</h3>
      <ul>
        <li>November 2025 s.d Juli 2026</li>
      </ul>
      <h3 class="tem">Tempat</h3>
      <ul>
        <li>TK Putra III Pejompongan</li>
      </ul>
      <h3 class="hari">Waktu</h3>
      <ul>
        <li>Senin-Jum'at: 07:00-13:00</li>
        <li>Sabtu: 08:00-11:00</li>
      </ul>
    </div>
  </div>

  <!-- ==== -->
  <!-- Form Pendaftaran -->
  <form method="post" action="" class="Form" onsubmit="return confirm('Apakah data sudah diisi dengan benar?')" enctype="multipart/form-data">
    <h2 class="title-form">Formulir Pendaftaran</h2>
    <h2 class="title-form" style="font-size: 16px;">Sisa Kuota <?= getKuota(); ?> orang</h2>
    <?php if (getKuota() > 0): ?>
      <ul>
        <li><label for="nama">Nama Calon Siswa</label><input type="text" name="nama" id="nama" required /></li>
        <li><label for="nik">NIK</label><input type="text" name="nik" id="nik" minlength="16" required /></li>
        <li>
          <label for="lahir">Tempat Lahir</label><input type="text" name="tempat_lahir" id="lahir" required />
        </li>
        <li>
          <label for="ttl">Tanggal Lahir</label><input type="date" name="tanggal_lahir" id="ttl" required />
        </li>

        <li>
          <label for="Kelamin">Jenis Kelamin</label><select name="kelamin" id="kelamin">
            <option value="laki-laki">Laki-Laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </li>
        <li>
          <label for="nama_ortu">Nama Orang Tua</label><input type="text" name="nama_ortu" id="nama_ortu" required />
        </li>
        <li><label for="nmr">Nomor HP</label><input type="text" name="no_hp" id="nmr" required /></li>
        <li><label for="kelas">Kelas</label><select name="kelas" id="kelas">
            <option value="TK A">TK A</option>
            <option value="TK B">TK B</option>
          </select></li>
        <li>
          <label for="kk">Kartu Keluarga</label><input type="file" name="kk" id="kk" required />
        </li>
        <li>
          <label for="akta">Akta Kelahiran</label><input type="file" name="akta" id="akta" required />
        </li>
      </ul>
      <div class="tbl"><button type="submit" name="submit"><span style="margin-right: 2px;"><i class="fa fa-book"></i></span> Daftar</button></div>
    <?php endif; ?>
  </form>
  <?php
  if (isset($_POST["submit"])) {
    $nama = htmlspecialchars($_POST["nama"]);
    $nik = htmlspecialchars($_POST["nik"]);
    $tanggal_lahir = htmlspecialchars($_POST["tanggal_lahir"]);
    $tempat_lahir = htmlspecialchars($_POST["tempat_lahir"]);
    $kelamin = htmlspecialchars($_POST["kelamin"]);
    $no_hp = htmlspecialchars($_POST["no_hp"]);
    $kelas = htmlspecialchars($_POST["kelas"]);
    $nama_ortu = htmlspecialchars($_POST["nama_ortu"]);

    $kk = $_FILES["kk"];
    $akta = $_FILES["akta"];

    $nameKK = explode(".", $kk["name"]);
    $nameAkta = explode(".", $akta["name"]);

    $path = "upload/";

    $fixKK = uniqid() . "." . end($nameKK);
    $fixAkta = uniqid() . "." . end($nameAkta);

    $tmpKK = $kk["tmp_name"];
    $tmpAkta = $akta["tmp_name"];

    $tanggalHariIni = date('dmY');

    $nomorPendaftaran = $kelas . "-" . $tanggalHariIni . "-" . uniqid();

    $data = [
      "nama" => $nama,
      "tanggal_lahir" => $tanggal_lahir,
      "tempat_lahir" => $tempat_lahir,
      "kelamin" => $kelamin,
      "no_hp" => $no_hp,
      "kelas" => $kelas,
      "nik" => $nik,
      "nama_ortu" => $nama_ortu,
      "kk" => $fixKK,
      "akta" => $fixAkta,
      "noPendaftaran" => $nomorPendaftaran
    ];

    move_uploaded_file($tmpKK, $path . $fixKK);
    move_uploaded_file($tmpAkta, $path . $fixAkta);

    if (cekNik($nik) < 1) {
      if (inputDataSiswa($data) > 0) {
        $_SESSION["no"] = $nomorPendaftaran;
        $_SESSION["nama"] = $nama;
        $_SESSION["kelas"] = $kelas;
        header("location: cetakNomor.php");
        exit;
      } else {
        echo "<script>swal({
                title:'Gagal',
                icon :'error',
                text :'Anda tidak berhasil daftar online',
                button : false,
                timer : '2000'
              })</script>";
      }
    } else {
      echo "<script>swal({
                title:'Warning',
                icon :'warning',
                text :'mohon maaf, nik yang anda input sudah terdaftar',
                button : false,
                timer : '2000'
              })</script>";
    }
  }
  ?>
  <div class="ketentuan">
    <h3><input type="checkbox" style="margin-right: 5px;">Segala data yang saya kirimkan adalah benar dan sesuai dengan dokumen legal yang saya miliki. Saya siap menerima konsekuensi bila ada kekeliruan akibat kesalahan saya mengisi atau mengirim data.
    </h3>
  </div>
  <!-- footer -->
  <div class="footer">
    <div class="alamat">
      <h2>Alamat Sekolah</h2>
      <ul>
        <li>
          Komp. Kementrian PU Jalan Pam Baru II No. 1, Pejompongan, Benhil,
          Jakarta Pusat 1021.
        </li>
        <li>+6285103200025</li>
        <li>tkputra3pejompongan@gmail.com</li>
      </ul>
    </div>
    <a href="https://maps.app.goo.gl/kXmQdmXctNUCWaQh8" target="_blank"><img src="assets/img/map.PNG" alt="" /></a>
  </div>
  <!-- ======= -->
  <script>
  </script>
</body>

</html>