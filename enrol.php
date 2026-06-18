<?php
require_once 'includes/header.php';
requireLogin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
header("Location: /payment.php?id=$id");
exit();
?>
