<?php 
session_start();
if(!isset($_SESSION["login"])){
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
    <title>Data Account</title>
     <style>
        body{
             background: linear-gradient(to left, #1f509a, #81bfda, #b1f0f7);
        }
        .navbar{
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .navbar a{
            margin-right: 10px;
            text-decoration: none;
            color: black;
        }

        .navbar a:hover{
            color: blueviolet;
        }
  h1{
            text-align: center;
        }

        .box-tabel{
            padding: 20px;
            text-align: center;
        }

        .box-tabel table{
            display: inline-block;
        }
        table .r{
            width: 200px;
        } 

        .box-form{
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
     <!-- Navbar -->
     <div class="navbar">
        <a href="./" >PPDB</a>
        <a href="news.php">News</a>
        <?php if($_SESSION["login"]["role"] === "Y"): ?>
            <a href="" style="color: blueviolet;">List Account</a>
        <?php endif;?>
        <a href="logout.php">logout</a>
     </div>
    <!-- ./Navbar -->
    
<h1>Data Account</h1>
<div class="box-form">
        <form action="" method="post">
        <input type="text" name="keyword" class="keyword" placeholder="Masukan nama user" autocomplete="off">
        <button type="submit" name="cari">Cari</button>
        </form>
    </div>
<div class="box-tabel">
    <table border="1">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Action</th>
        </tr>
        <?php $nomor = 1; ?>
        <?php if(isset($_POST["cari"])): ?>
          <?php foreach(getCariAccount($_POST["keyword"]) as $dc): ?>
            <tr>
            <td><?= $nomor++; ?></td>
            <td class="r"><?= $dc["username"]; ?></td>
            <td class="r">
            <?php if($dc["is_admin"] === 'N'): ?>    
            <a href="editdataAccount.php?id=<?= $dc["id"]; ?>">Ubah</a> | <a href="hapusdataAccount.php?id=<?= $dc["id"]; ?>" onclick="return confirm('apakah anda yakin ingin di hapus?')">Hapus</a>
            <?php endif; ?>
            </td>
            </tr>
          <?php endforeach;?>
        <?php else:?>
            <?php foreach(getDataAccount() as $dt): ?>
                <tr>
            <td><?= $nomor++; ?></td>
            <td class="r"><?= $dt["username"]; ?></td>
            <td class="r">
            <?php if($dt["is_admin"] === 'N'): ?>    
            <a href="editdataAccount.php?id=<?= $dt["id"]; ?>">Ubah</a> | <a href="hapusdataAccount.php?id=<?= $dt["id"]; ?>" onclick="return confirm('apakah anda yakin ingin di hapus?')">Hapus</a>
            <?php endif; ?>
            </td>
            </tr>
          <?php endforeach;?>
        <?php endif;?>
    </table>
</div>
<div class="tambah" style="text-align: center;">
        <a href="tambahAccount.php">TambahData</a>
   </div>
    
</body>
</html>