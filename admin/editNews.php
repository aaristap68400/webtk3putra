<?php 
session_start();
if(!isset($_SESSION["login"])){
    header("location: login.php");
    exit;
}
require "../query.php"; 
$id = $_GET["id"];

$getData = getNewsDetail($id);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News</title>
    <style>
        body{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to left, #1f509a, #81bfda, #b1f0f7);
            background-color: rgb(241, 249, 255);
        }

        .box-login{
            width: 70vw;
            box-shadow: 0 0 50px #d6d6d6;
            padding: 50px;
            box-sizing: border-box;
            border-radius: 7px;
        }
        label{
            display: inline-block;
            width: 200px;
        }
       input{
        display: inline-block;
        width: 70%;
       }
       button:hover{
            background-color: black;
            color: blue;
        }
       textarea{
        display: inline-block;
        width: 70%;
       }

        .css{
            display: block;
            width: 100%;
            margin-top: 20px;
        }
        h1{
            text-align: center;
        }
        
    </style>
</head>
<body>
    <div class="box-login">
    <h1>Edit Berita</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <input type="hidden" name="id" value="<?= $getData['id']; ?>">
            <div class="css">
            <label for="judul">Judul</label> <input type="text" name="judul" id="judul" value="<?= $getData['title']; ?>" required>
            </div>
            <div class="css">
            <label for="isi">Isi Berita</label> <textarea name="isi_berita" id="isi" required><?= $getData['content'];?></textarea>
            </div>
            <div class="css">
            <input type="file" name="gambar">
            </div>
            <div class="css">
            <input type="hidden" name="gambarLama" value="<?= $getData['gambar']; ?>">
            </div>
            <div><a href="news.php">Kembali</a> <button type="submit" name="save">Save</button></div>
        </ul>
    </form>
    <?php
        if(isset($_POST["save"])){
            $path = "./news/";
            $judul = strtolower($_POST["judul"]);
            $isi = strtolower($_POST["isi_berita"]);
            $tanggal = date('Y-m-d');
            $gambarLama = $_POST["gambarLama"];
            $id = $_POST["id"];

            // handle gambar
            if($_FILES["gambar"]["error"] === 0){
                $namaGambar = uniqid().'.'.end(explode('.',$_FILES["gambar"]["name"]));
                $tmpGambar = $_FILES["gambar"]["tmp_name"];
                // taro gambar di folder news
                move_uploaded_file($tmpGambar,$path.$namaGambar);

                // update ke database
                $data = [
                    "id" => $id,
                    "judul" => $judul,
                    "isi" => $isi,
                    "gambar" => $namaGambar
                ];
                 updateBerita($data);
            }else{

                // update ke database
                $data = [
                    "id" => $id,
                    "judul" => $judul,
                    "isi" => $isi,
                    "gambar" => $gambarLama
                ];
                updateBerita($data);
            }

            header("location: news.php");
            exit;
            
        }

    ?>
    </div>

    
</body>
</html>