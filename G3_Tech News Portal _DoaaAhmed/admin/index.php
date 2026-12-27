<?php
require_once '../config/database.php';
$path = "";
include 'includes/auth.php';

$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

$stmt = $pdo->query("SELECT posts.*, categories.name AS category_name
                     FROM posts
                     JOIN categories ON posts.category_id = categories.id
                     ORDER BY posts.created_at DESC LIMIT 5");
$latest_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_drafts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();

$stmt = $pdo->query("SELECT comments.*, posts.title AS post_title
                     FROM comments
                     JOIN posts ON comments.post_id = posts.id
                     ORDER BY comments.created_at DESC LIMIT 4");
$latest_comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Dashboard";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-1"><i class="bi bi-speedometer2 me-2"></i> Dashboard Overview</h3>
    <p class="text-muted mb-4">
        Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
        Here is what is happening on your portal.
    </p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Categories</div>
                        <div class="display-6 fw-bold"><?php echo $total_categories; ?></div>
                    </div>
                    <div class="stat-icon stat-blue"><i class="bi bi-tags"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Posts</div>
                        <div class="display-6 fw-bold"><?php echo $total_posts; ?></div>
                    </div>
                    <div class="stat-icon stat-green"><i class="bi bi-file-earmark-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Comments</div>
                        <div class="display-6 fw-bold"><?php echo $total_comments; ?></div>
                    </div>
                    <div class="stat-icon stat-amber"><i class="bi bi-chat-dots"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="quick-actions mb-4">
        <a href="posts/create.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> New post</a>
        <a href="categories/create.php" class="btn btn-outline-primary"><i class="bi bi-tag me-1"></i> New category</a>
        <a href="comments/index.php" class="btn btn-outline-primary"><i class="bi bi-chat-dots me-1"></i> Review comments</a>
        <span class="ms-auto text-muted small align-self-center"><?php echo $total_drafts; ?> draft post(s) waiting</span>
    </div>

    <div class="row g-4">
    <div class="col-xl-8">
    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Latest Posts</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest_posts as $post): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($post['title']); ?></td>
                            <td><?php echo htmlspecialchars($post['category_name']); ?></td>
                            <td>
                                <?php if ($post['status'] == 'published'): ?>
                                    <span class="badge bg-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <div class="col-xl-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Latest Comments</div>
            <div class="card-body">
                <?php foreach ($latest_comments as $item): ?>
                    <div class="mini-comment">
                        <div class="comment-avatar"><?php echo strtoupper(substr($item['name'], 0, 1)); ?></div>
                        <div>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                            <span class="text-muted small">on <?php echo htmlspecialchars($item['post_title']); ?></span>
                            <p class="mb-0 small"><?php echo htmlspecialchars(substr($item['comment'], 0, 80)); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (count($latest_comments) == 0): ?>
                    <p class="text-muted mb-0">No comments yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
