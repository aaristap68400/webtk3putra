<?php
require '../query.php';
$id = $_GET ["id"];
hapus($id);
header("location:./index.php");
exit;
?>