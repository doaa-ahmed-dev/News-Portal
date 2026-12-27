<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

if (!isset($_GET['del_id'])) {
    header("Location: index.php");
    exit();
}

$del_id = (int) $_GET['del_id'];

$stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
$stmt->execute([$del_id]);

header("Location: index.php?deleted=1");
exit();
?>
