<?php
session_start();
session_destroy();
header("location:/simtaka1/pages/pengunjung/masukpengunjung.php");
exit();
?>
