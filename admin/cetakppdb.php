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
    <title>Data Siswa PPDB</title>
    <style>
        th,
        td {
            text-align: center;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        html,
        body {
            height: 80vh;
        }

        body {
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        .gbr {
            text-align: center;
        }

        .gbr img {
            display: inline-block;
            width: 25%;
        }
    </style>
</head>

<body>
    <div class="box" style="width: 80vw;">
        <div class="gbr">
            <img src="../assets/img/logo_tk_tiga_putra-removebg.png" alt="">
        </div>
        <h1>Laporan Penerimaan Siswa Tahun Ajaran 2025/2026<h1>

                <table style="width: 100%;">
                    <tr>
                        <th style="border:1px solid black;padding:10px;">No.</th>
                        <th style="border:1px solid black;padding:10px;">Nama siswa</th>
                        <th style="border:1px solid black;padding:10px;">NIK</th>
                        <th style="border:1px solid black;padding:10px;">Tempat Lahir</th>
                        <th style="border:1px solid black;padding:10px;">Tanggal Lahir</th>
                        <th style="border:1px solid black;padding:10px;">Jenis Kelamin</th>
                        <th style="border:1px solid black;padding:10px;">Nama Orang Tua</th>
                        <th style="border:1px solid black;padding:10px;">No Hp</th>
                        <th style="border:1px solid black;padding:10px;">Kelas</th>
                    </tr>
                    <?php $nomor = 1; ?>
                    <?php foreach (getPPDB() as $dt): ?>

                        <tr>
                            <td style="border:1px solid black;padding:10px;"><?= $nomor++; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["nama"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["nik"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["tempat_lahir"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= (string)date('d-m-Y', strtotime($dt["tanggal_lahir"])); ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["kelamin"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["nama_ortu"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["no_hp"]; ?></td>
                            <td style="border:1px solid black;padding:10px;"><?= $dt["kelas"]; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>