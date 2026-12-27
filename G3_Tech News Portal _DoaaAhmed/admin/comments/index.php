<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

$message = '';
$message_type = '';

if (isset($_GET['deleted'])) {
    $message = "Comment deleted successfully!";
    $message_type = "success";
}

$stmt = $pdo->query("SELECT comments.*, posts.title AS post_title
                     FROM comments
                     JOIN posts ON comments.post_id = posts.id
                     ORDER BY comments.created_at DESC");
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Comments";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-4"><i class="bi bi-chat-dots me-2"></i> Comments Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">All Comments</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Post</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td><?php echo $comment['id']; ?></td>
                            <td><?php echo htmlspecialchars($comment['post_title']); ?></td>
                            <td><?php echo htmlspecialchars($comment['name']); ?></td>
                            <td><?php echo htmlspecialchars($comment['email']); ?></td>
                            <td><?php echo htmlspecialchars($comment['comment']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></td>
                            <td>
                                <a href="delete.php?del_id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this comment?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($comments) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center">No comments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
