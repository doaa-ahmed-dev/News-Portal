<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

if (!isset($_GET['del_id'])) {
    header("Location: create.php");
    exit();
}

$id = (int) $_GET['del_id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if ($post) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);

    if (!empty($post['image']) && file_exists("../../uploads/" . $post['image'])) {
        unlink("../../uploads/" . $post['image']);
    }
}

header("Location: create.php?deleted=1");
exit();
?>
