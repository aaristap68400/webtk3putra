<?php
require '../query.php';
$id = $_GET ["id"];
hapusdataAccount($id);
header("location:./dataAccount.php");
exit;
?>