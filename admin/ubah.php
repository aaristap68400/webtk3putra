<?php
session_start();
ob_start();
if (!isset($_SESSION["login"])) {
    header("location: login.php");
    exit;
}
require "../query.php";
$ppdb = dataEdit($_GET["id"]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to left, #1f509a, #81bfda, #b1f0f7);
            background-color: rgb(241, 249, 255);
        }

        .box-login {
            width: 30vw;
            box-shadow: 0 0 10px #d6d6d6;
            padding: 30px;
            box-sizing: border-box;
            border-radius: 5px;
        }

        .css {
            display: block;
            width: 100%;
        }

        label {
            display: inline-block;
            width: 30%;
        }

        button {
            display: block;
            margin-top: 20px;
            width: 100%;
            border-radius: 5px;
            border: 1px solid blue;
            outline: none;
            background-color: blue;
            color: white;
            padding: 10px 0px;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background-color: white;
            color: blue;
        }

        h1 {
            text-align: center;
        }
    </style>
    <title>Ubah Data Calon Siswa</title>
</head>

<body>
    <div class="box-login">
        <h1>Ubah Data Calon Siswa</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $ppdb["id"] ?>">
            <input type="hidden" name="updated_by" value="<?= $_SESSION['login']['username']; ?>">
            <div class="css">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" required value="<?= $ppdb['nama'] ?>">
            </div>
            <div class="css">
                <label for="nik">nik</label>
                <input type="text" name="nik" id="nik" required value="<?= $ppdb['nik'] ?>">
            </div>
            <div class="css">
                <label for="tanggal_lahir">tanggal lahir</label>
                <input type="text" name="tanggal_lahir" id="tanggal_lahir" required value="<?= $ppdb['tanggal_lahir'] ?>">
            </div>
            <div class="css">
                <label for="tempat_lahir">tempat lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" required value="<?= $ppdb['tempat_lahir'] ?>">
            </div>
            <div class="css">
                <label for="kelamin">jenis kelamin</label>
                <input type="text" name="kelamin" id="kelamin" required value="<?= $ppdb['kelamin'] ?>">
            </div>
            <div class="css">
                <label for="nama_ortu">nama orang tua</label>
                <input type="text" name="nama_ortu" id="nama_ortu" required value="<?= $ppdb['nama_ortu'] ?>">
            </div>
            <div class="css">
                <label for="no_hp">no hp</label>
                <input type="text" name="no_hp" id="no_hp" required value="<?= $ppdb['no_hp'] ?>">
            </div>
            <div class="css">
                <label for="kelas">kelas</label>
                <input type="text" name="kelas" id="kelas" required value="<?= $ppdb['kelas'] ?>">
            </div>
            <div>
                <button type="submit" name="submit">ubah</button>
            </div>
        </form>
    </div>
    <?php
    if (isset($_POST["submit"])) {
        $datas = $_POST;
        ubah($datas);
        header("location:index.php");
        exit;
    }
    ?>

</body>

</html>