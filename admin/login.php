<?php
session_start();
require_once __DIR__ . "/../query.php";
if (isset($_SESSION["login"])) {
    header("location: ./");
    exit;
}

if (isset($_POST["masuk"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $dataAccount = getAccount($username, $password);
    if (COUNT($dataAccount) > 0) {
        $_SESSION["login"] = [
            "username" => $username,
            "role" => $dataAccount[0]["is_admin"]
        ];
        header("location: ./");
        exit;
    } else {
        $error = true;
    }
}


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
            padding: 10px 30px;
            box-sizing: border-box;
            border-radius: 5px;
            background-color: rgba(0, 0, 0, 0.3);
        }

        .username input {
            display: block;
            width: 100%;
        }

        .password {
            margin-top: 10px;
        }

        .password input {
            display: block;
            width: 100%;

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

        h2 {
            text-align: center;
        }

        .gbr {
            display: inline-block;
            width: 20%;
        }
    </style>
    <title>Login</title>
</head>

<body>
    <form action="" method="post">
        <div class="box-login">
            <h2> <img src="../assets/img/logo_tk_tiga_putra-removebg.png" class="gbr" alt=""></br>Login</h2>
            <?php if (isset($error)): ?>
                <p style="text-align: center; color:red; font-style:italic;">username/password salah</p>
            <?php endif; ?>
            <div class="username">
                <label for="">username</label>
                <input type="username" name="username" required>
            </div>
            <div class="password">
                <label for="">password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="masuk">Login</button>
        </div>
    </form>

</body>

</html>