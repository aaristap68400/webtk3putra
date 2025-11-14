<?php 
session_start();
if(!isset($_SESSION["login"])){
    header("location: login.php");
    exit;
}
require "../query.php"; 
$id = $_GET["id"];

$getData = getDataAccountDetail($id);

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
            width: 50vw;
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
        width: 50%;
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
            <div class="css"><label for="username">user name</label> <input type="text" name="username" id="username" value="<?= $getData['username']; ?>" required></div>
            <div class="css"><label for="password">password</label> <input type="text" name="password" id="password" value="<?= $getData['password']; ?>" required></div>
            <div class="css"><a href="dataAccount.php">Kembali</a> <button type="submit" name="save">Save</button></div>
        </ul>
    </form>
    <?php
        if(isset($_POST["save"])){
            $username = strtolower($_POST["username"]);
            $password = strtolower($_POST["password"]);
            $id = $_POST["id"];

                // update ke database
                $data = [
                    "id" => $id,
                    "username" => $username,
                    "password" => $password
                ];
                 updatedataaccount($data);
                   header("location: dataAccount.php");
            exit;
            }
          

    ?>
    </div>

    
</body>
</html>