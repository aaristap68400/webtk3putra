<?php
ob_start();
require_once "query.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        th,
        td {
            text-align: center;
        }

        .gbr {
            text-align: center;
        }

        .gbr img {
            display: inline-block;
            width: 25%;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to left, #1f509a, #81bfda, #b1f0f7);
            background-color: rgb(241, 249, 255);
        }

        .box-login {
            width: 20vw;
            box-shadow: 0 10 10px #d6d6d6;
            padding: 30px 20px;
            box-sizing: border-box;
            border-radius: 20px;
            background-color: rgba(0, 0, 0, 0.3);
        }

        h1 {
            text-align: center;
            margin-bottom: 50px;
        }
    </style>
    <title>cetak nomor Pendaftaran</title>
</head>

<body>
    <div class="box-login">
        <h1>cetak nomor</h1>
        <form action="" method="post">
            <input type="text" name="keyword" class="keyword" placeholder="masukan unik id" autocomplete="off">
            <button type="submit" name="cetak">Cetak</button>
        </form>
    </div>

    <?php if (isset($_POST["cetak"])): ?>
        <?php $nik = $_POST["keyword"];
        $datas = getDataNik($nik); ?>
        <?php if (count($datas) > 0): ?>
            <?php header("location: cetakNomor.php?no=" . $datas[0]["no_pendaftaran"] . "&nama=" . $datas[0]["nama"] . "&kelas=" . $datas[0]["kelas"]);
            exit; ?>
        <?php else: ?>
            <script>
                alert('data tidak ditemukan')
            </script>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>