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
    <link rel="stylesheet" href="../css/datappdb.css">
    <!-- Sheet JS -->
    <script src="../utils/sheetjs/xlsx.full.min.js" type="text/javascript"></script>
    <!-- font awesome -->
    <link rel="stylesheet" href="../assets/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="Icon" type="image/png" href="../assets/img/logo_tk_tiga_putra-removebg.png">
    <title>Data PPDB</title>
    <style>
        .navbar {
            height: 100px;
            width: 100%;
            display: flex;
            justify-content: center;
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <a href="" style="color: blueviolet;">PPDB</a>
        <a href="news.php">News</a>
        <?php if ($_SESSION["login"]["role"] === "Y"): ?>
            <a href="dataAccount.php">List Account</a>
        <?php endif; ?>
        <a href="logout.php">logout</a>
    </div>
    <!-- ./Navbar -->
    <div class="key">
        <h1>Data PPDB</h1>
        <div class="search">
            <form action="" method="post">
                <input type="text" name="keyword" class="keyword" placeholder="Masukan NIK siswa" id="keyword">
                <button type="submt" name="cari" class="cari" id="tombol_cari"><span style="margin-right: 3px;"><i class="fa fa-search"></i></span> cari data</button>
            </form>
        </div>
    </div>
    <div class="tabel">
        <div class="box-tabel">

            <table cellpadding="0" cellspacing="0" id="tabel">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Nama Orang Tua</th>
                    <th>No Hp</th>
                    <th>Kelas</th>
                    <th>Action</th>
                    <th>Berkas</th>
                    <th>edit</th>
                </tr>
                <?php $nomor = 1; ?>
                <?php if (isset($_POST["cari"])): ?>
                    <?php foreach (getPPDBbyNIK($_POST["keyword"]) as $dc): ?>

                        <tr>
                            <td><?= $nomor++; ?></td>
                            <td><?= $dc["nama"]; ?></td>
                            <td><?= $dc["nik"]; ?></td>
                            <td><?= $dc["tempat_lahir"]; ?></td>
                            <td><?= (string)date('d-m-Y', strtotime($dc["tanggal_lahir"])); ?></td>
                            <td><?= $dc["kelamin"]; ?></td>
                            <td><?= $dc["nama_ortu"]; ?></td>
                            <td><?= $dc["no_hp"]; ?></td>
                            <td><?= $dc["kelas"]; ?></td>
                            <td><a href="ubah.php?id=<?= $dt["id"]; ?>">Ubah</a> | <a href="hapus.php?id=<?= $dt["id"]; ?>" onclick="return confirm('apakah anda yakin ingin di hapus?')">Hapus</a></td>
                            <td><a href="../upload/<?= $dc["kk"]; ?>" download>KK</a> | <a href="../upload/<?= $dc["akta"]; ?>" download>Akta</a></td>
                            <td><?= $dc["updated_by"]; ?></td>
                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach (getPPDB() as $dt): ?>

                        <tr>
                            <td><?= $nomor++; ?></td>
                            <td><?= $dt["nama"]; ?></td>
                            <td><?= $dt["nik"]; ?></td>
                            <td><?= $dt["tempat_lahir"]; ?></td>
                            <td><?= (string)date('d-m-Y', strtotime($dt["tanggal_lahir"])); ?></td>
                            <td><?= $dt["kelamin"]; ?></td>
                            <td><?= $dt["nama_ortu"]; ?></td>
                            <td><?= $dt["no_hp"]; ?></td>
                            <td><?= $dt["kelas"]; ?></td>
                            <td><a href="ubah.php?id=<?= $dt["id"]; ?>">Ubah</a> | <a href="hapus.php?id=<?= $dt["id"]; ?>" onclick="return confirm('apakah anda yakin ingin di hapus?')">Hapus</a></td>
                            <td><a href="../upload/<?= $dt["kk"]; ?>" download>KK</a> | <a href="../upload/<?= $dt["akta"]; ?>" download>Akta</a></td>
                            <td><?= $dt["updated_by"]; ?></td>
                        </tr>

                    <?php endforeach; ?>
                <?php endif; ?>

            </table>
        </div>
        <br>
        <a href="cetakppdb.php" onclick="exportToExcel()"><span style="margin-right: 3px;cursor:pointer;"><i class="fa fa-print"></i></span> CETAK DATA PPDB</a>
    </div>
    <!-- 
    <script type="text/javascript">
        window.onload = () => {
            setTimeout(() => {
                document.querySelector(".keyword").focus();
            }, 500)
        }

        function exportToExcel() {
            const tabel = document.getElementById("tabel");
            const ws = XLSX.utils.table_to_sheet(tabel);
            console.log(ws);
            // Object.keys(ws).forEach((cell)=>{
            //     const cellValue = ws[cell].v;
            //     if(typeof cellValue !== 'string'){
            //         ws[cell].t = 's';
            //         delete ws[cell].z;
            //     }
            //     console.log(ws[cell]);
            // });

            // const wb = XLSX.utils.book_new();
            // XLSX.utils.book_append_sheet(wb,ws,'data calon siswa');
            // XLSX.writeFile(wb,'dataPPDB.xlsx');
        }
    </script> -->
</body>

</html>