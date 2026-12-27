<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

if (!isset($_GET['del_id'])) {
    header("Location: create.php");
    exit();
}

$id = (int) $_GET['del_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
$stmt->execute([$id]);

if ($stmt->fetchColumn() > 0) {
    header("Location: create.php?has_posts=1");
    exit();
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

header("Location: create.php?deleted=1");
exit();
?>
