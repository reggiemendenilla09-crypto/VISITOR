<?php
require_once "../includes/config.php";
require_once "../includes/auth.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM visitors WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
