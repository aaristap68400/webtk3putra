<?php
session_start();
ob_start();

if (count($_GET) < 1) {
    $nomorPendaftaran = $_SESSION["no"];
    $nama = $_SESSION["nama"];
    $kelas = $_SESSION["kelas"];
} else {
    $nomorPendaftaran = $_GET["no"];
    $nama = $_GET["nama"];
    $kelas = $_GET["kelas"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nomor Pendaftaran</title>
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
            <img src="assets/img/logo_tk_tiga_putra-removebg.png" alt="">
        </div>
        <h1>Bukti Pendaftaran</h1>
        <table style="width: 100%;">
            <tr>
                <th style="border:1px solid black;padding:10px;">No. Pendaftaran</th>
                <th style="border:1px solid black;padding:10px;">Nama</th>
                <th style="border:1px solid black;padding:10px;">Kelas</th>
            </tr>
            <tr>
                <td style="border:1px solid black;padding:10px;"><?= strtoupper($nomorPendaftaran); ?></td>
                <td style="border:1px solid black;padding:10px;"><?= strtoupper($nama); ?></td>
                <td style="border:1px solid black;padding:10px;"><?= strtoupper($kelas); ?></td>
            </tr>
        </table>
        <div class="ket">
            <p>Keterangan :</p>
            <ol type="1">
                <li>Bagi calon siswa yang telah melakukan pendaftaran online, dimohon untuk melakukan daftar ulang paling lambat 30 Agustus 2026. </li>
                <li>Jika tidak melakukan daftar ulang maka dianggap mengundurkan diri.</li>
            </ol>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>