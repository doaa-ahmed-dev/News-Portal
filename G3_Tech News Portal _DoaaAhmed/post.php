<?php
require_once 'config/database.php';

$post_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name
                       FROM posts
                       JOIN categories ON posts.category_id = categories.id
                       WHERE posts.id = ? AND posts.status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found!");
}

$message = '';
$message_type = '';

if (isset($_POST['add_comment'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if (empty($name) || empty($email) || empty($comment)) {
        $message = "Please fill in all the fields.";
        $message_type = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$post_id, $name, $email, $comment]);

        $message = "Your comment was added successfully!";
        $message_type = "success";
    }
}

$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY created_at DESC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category_id = ? AND id != ? AND status = 'published' ORDER BY created_at DESC LIMIT 3");
$stmt->execute([$post['category_id'], $post_id]);
$related = $stmt->fetchAll(PDO::FETCH_ASSOC);

$reading_time = max(1, ceil(str_word_count(strip_tags($post['content'])) / 200));

$pageTitle = $post['title'];
include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb post-breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="index.php?category=<?php echo $post['category_id']; ?>"><?php echo htmlspecialchars($post['category_name']); ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Story</li>
                </ol>
            </nav>

            <article class="post-header p-4 p-md-5">
                <a href="index.php?category=<?php echo $post['category_id']; ?>" class="badge badge-cat rounded-pill">
                    <?php echo htmlspecialchars($post['category_name']); ?>
                </a>

                <h1 class="post-title my-3"><?php echo htmlspecialchars($post['title']); ?></h1>

                <p class="card-meta post-meta mb-4">
                    <span><i class="bi bi-calendar3 me-1"></i><?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                    <span><i class="bi bi-clock me-1"></i><?php echo $reading_time; ?> min read</span>
                    <span><i class="bi bi-chat-dots me-1"></i><?php echo count($comments); ?> comments</span>
                </p>

                <?php if (!empty($post['image'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
                        alt="<?php echo htmlspecialchars($post['title']); ?>" class="img-fluid post-image mb-4">
                <?php endif; ?>

                <div class="post-content mb-4">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>

                <a href="index.php" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Posts
                </a>
            </article>

            <?php if (count($related) > 0): ?>
                <div class="mt-5">
                    <div class="section-title">
                        <h2>More in <?php echo htmlspecialchars($post['category_name']); ?></h2>
                    </div>
                    <div class="row g-3">
                        <?php foreach ($related as $item): ?>
                            <div class="col-md-4">
                                <a href="post.php?id=<?php echo $item['id']; ?>" class="related-card">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="">
                                    <?php endif; ?>
                                    <span><?php echo htmlspecialchars($item['title']); ?></span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-5">
                <div class="section-title">
                    <h2>Comments (<?php echo count($comments); ?>)</h2>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card form-card mb-4">
                    <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Leave a comment</div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>
                                </div>
                            </div>
                            <textarea name="comment" class="form-control mb-3" rows="3" placeholder="Your Comment"
                                required></textarea>
                            <button type="submit" name="add_comment" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i> Post Comment
                            </button>
                        </form>
                    </div>
                </div>

                <?php foreach ($comments as $comment): ?>
                    <div class="comment-card p-3 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="comment-avatar me-3">
                                <?php echo strtoupper(substr($comment['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <strong><?php echo htmlspecialchars($comment['name']); ?></strong><br>
                                <small class="text-muted"><?php echo date('F j, Y', strtotime($comment['created_at'])); ?></small>
                            </div>
                        </div>
                        <p class="mb-0"><?php echo htmlspecialchars($comment['comment']); ?></p>
                    </div>
                <?php endforeach; ?>

                <?php if (count($comments) == 0): ?>
                    <p class="text-muted">No comments yet. Be the first to comment.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
