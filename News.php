<?php
require "query.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/news.css" />
  <link
    rel="Icon"
    type="image/png"
    href="assets/img/logo_tk_tiga_putra-removebg.png" />
  <title>Berita Sekolah</title>
</head>

<body>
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

    </ul>
  </div>
  <!-- ======= -->
  <h1>Berita Sekolah</h1>

  <?php $berita = getNews(); ?>
  <?php if (count($berita) > 0): ?>
    <!-- berita -->
    <?php foreach ($berita as $dt): ?>
      <div class="news">
        <h1><?= strtoupper($dt['title']); ?></h1>
      </div>
      <!-- ============== -->
      <div class="teks">
        <img src="admin/news/<?= $dt["gambar"] ?>" class="gbr" alt="" />
        <p class="isi">
          <?= ucwords($dt['content'], " "); ?> . <span style="font-style: italic;">(di buat pada tanggal: <?= date('d M Y', strtotime($dt["created_date"])); ?>)</span>
        </p>
      </div>
    <?php endforeach; ?>
    <!-- ./berita -->
  <?php else: ?>
    <h1 style="text-align: center;">Belum Ada berita</h1>
  <?php endif; ?>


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
</body>

</html>