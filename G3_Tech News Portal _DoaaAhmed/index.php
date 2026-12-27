<?php
require_once 'config/database.php';

$category_id = $_GET['category'] ?? '';
$search = trim($_GET['search'] ?? '');

$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        WHERE posts.status = 'published'";
$params = [];

if ($category_id != '') {
    $sql .= " AND posts.category_id = ?";
    $params[] = $category_id;
}

if ($search != '') {
    $sql .= " AND (posts.title LIKE ? OR posts.content LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY posts.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_posts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

$featured = null;
if ($search == '' && $category_id == '' && count($posts) > 0) {
    $featured = $posts[0];
    $posts = array_slice($posts, 1);
}

$pageTitle = "Home";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="hero p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hero-badge badge rounded-pill mb-3">
                    <i class="bi bi-lightning-charge-fill me-1"></i> Fresh from the tech world
                </span>
                <h1 class="hero-title fw-bold mb-3">Technology news, <span class="text-gradient">explained simply.</span></h1>
                <p class="lead mb-4">Short, clear stories about AI, cybersecurity, gadgets and programming, written for students and curious readers.</p>
                <a href="#latest" class="btn btn-hero me-2"><i class="bi bi-arrow-down-circle me-1"></i> Read the latest</a>
                <a href="admin/index.php" class="btn btn-hero-outline"><i class="bi bi-speedometer2 me-1"></i> Admin dashboard</a>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-4 col-lg-12">
                        <div class="hero-stat">
                            <i class="bi bi-newspaper"></i>
                            <div><strong><?php echo $total_posts; ?></strong><span>Published stories</span></div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-12">
                        <div class="hero-stat">
                            <i class="bi bi-tags"></i>
                            <div><strong><?php echo $total_categories; ?></strong><span>Topics to explore</span></div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-12">
                        <div class="hero-stat">
                            <i class="bi bi-chat-dots"></i>
                            <div><strong><?php echo $total_comments; ?></strong><span>Reader comments</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5" id="latest">

    <?php if ($search != ''): ?>
        <div class="filter-note mb-4">
            <i class="bi bi-search me-2"></i>Search results for <strong><?php echo htmlspecialchars($search); ?></strong>
            <a href="index.php" class="ms-auto">Show all posts</a>
        </div>
    <?php elseif ($category_id != ''): ?>
        <?php
        $currentCategoryName = '';
        foreach ($menuCategories as $menuCategory) {
            if ($menuCategory['id'] == $category_id) {
                $currentCategoryName = $menuCategory['name'];
            }
        }
        ?>
        <div class="filter-note mb-4">
            <i class="bi bi-funnel me-2"></i>Category: <strong><?php echo htmlspecialchars($currentCategoryName); ?></strong>
            <a href="index.php" class="ms-auto">Show all posts</a>
        </div>
    <?php endif; ?>

    <?php if ($featured): ?>
        <div class="section-title">
            <h2>Top Story</h2>
        </div>
        <div class="card featured-card mb-5">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="featured-thumb">
                        <?php if (!empty($featured['image'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($featured['image']); ?>"
                                alt="<?php echo htmlspecialchars($featured['title']); ?>">
                        <?php else: ?>
                            <div class="news-thumb-empty h-100"><i class="bi bi-newspaper"></i></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <a href="index.php?category=<?php echo $featured['category_id']; ?>" class="badge badge-cat rounded-pill">
                                <?php echo htmlspecialchars($featured['category_name']); ?>
                            </a>
                            <small class="card-meta">
                                <i class="bi bi-calendar3 me-1"></i><?php echo date('M j, Y', strtotime($featured['created_at'])); ?>
                            </small>
                            <small class="card-meta">
                                <i class="bi bi-clock me-1"></i><?php echo max(1, ceil(str_word_count(strip_tags($featured['content'])) / 200)); ?> min read
                            </small>
                        </div>
                        <h3 class="featured-title"><?php echo htmlspecialchars($featured['title']); ?></h3>
                        <p class="text-muted mb-4">
                            <?php echo htmlspecialchars(substr(strip_tags($featured['content']), 0, 220)) . '...'; ?>
                        </p>
                        <a href="post.php?id=<?php echo $featured['id']; ?>" class="btn btn-primary mt-auto align-self-start">
                            Read the story <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (count($posts) > 0): ?>
        <div class="section-title">
            <h2><?php echo ($featured) ? 'More Stories' : 'Stories'; ?></h2>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card news-card h-100">

                    <?php if (!empty($post['image'])): ?>
                        <div class="news-thumb">
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
                                alt="<?php echo htmlspecialchars($post['title']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="news-thumb news-thumb-empty">
                            <i class="bi bi-newspaper"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="index.php?category=<?php echo $post['category_id']; ?>"
                                class="badge badge-cat rounded-pill">
                                <?php echo htmlspecialchars($post['category_name']); ?>
                            </a>
                            <small class="card-meta">
                                <i class="bi bi-calendar3 me-1"></i><?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                            </small>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                        <p class="card-text text-muted">
                            <?php
                            $content = strip_tags($post['content']);
                            echo htmlspecialchars(substr($content, 0, 120)) . '...';
                            ?>
                        </p>
                        <div class="card-foot d-flex justify-content-between align-items-center mt-auto">
                            <a href="post.php?id=<?php echo $post['id']; ?>" class="read-more">
                                Read more <i class="bi bi-arrow-right"></i>
                            </a>
                            <small class="card-meta">
                                <i class="bi bi-clock me-1"></i><?php echo max(1, ceil(str_word_count($content) / 200)); ?> min
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <?php if (count($posts) == 0 && !$featured): ?>
        <div class="empty-state text-center">
            <i class="bi bi-emoji-neutral"></i>
            <h5 class="mt-3">No posts found</h5>
            <p class="text-muted mb-3">Try a different word or choose another category.</p>
            <a href="index.php" class="btn btn-primary">Show all posts</a>
        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
