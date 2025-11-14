<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("location: login.php");
    exit;
}
require "../query.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News</title>
    <style>
        body {
            background: linear-gradient(to left, #1f509a, #81bfda, #b1f0f7);
        }

        .navbar {
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            align-items: center;
        }

        .navbar a {
            margin-right: 10px;
            text-decoration: none;
            color: black;

        }

        .navbar a:hover {
            color: blueviolet;
        }

        h1 {
            text-align: center;
        }

        .box-tabel {
            padding: 20px;
            text-align: center;
        }

        .box-tabel table {
            display: inline-block;
        }

        .r {
            width: 500px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <a href="./">PPDB</a>
        <a href="" style="color: blueviolet;">News</a>
        <?php if ($_SESSION["login"]["role"] === "Y"): ?>
            <a href="dataAccount.php">List Account</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </div>
    <!-- ./Navbar -->

    <h1>Sistem Management Berita</h1>
    <div class="box-tabel">
        <table border="1">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Berita</th>
                <th>Pembuat</th>
                <th>Tanggal Di Buat</th>
                <th>Gambar</th>
                <th>Action</th>
            </tr>
            <?php $nomor = 1; ?>
            <?php foreach (getNews() as $dt): ?>
                <tr>
                    <td><?= $nomor++; ?></td>
                    <td><?= ucwords($dt['title']); ?></td>
                    <td class="r"><?= ucwords($dt['content'], " "); ?></td>
                    <td><?= $dt['created_by']; ?></td>
                    <td><?= date('d-m-Y', strtotime($dt['created_date'])); ?></td>
                    <td> <img src="news/<?= $dt['gambar']; ?>" width="50" alt=""></td>
                    <td><a href="editNews.php?id=<?= $dt["id"]; ?>">Ubah</a> | <a href="hapusNews.php?id=<?= $dt["id"]; ?>" onclick="return confirm('apakah anda yakin ingin di hapus?')">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="tambah" style="text-align: center;">
        <a href="tambahNews.php">Tambah Berita</a>
    </div>

</body>

</html>