<?php
require '../query.php';
$id = $_GET ["id"];
hapusnews($id);
header("location:./news.php");
exit;
?>