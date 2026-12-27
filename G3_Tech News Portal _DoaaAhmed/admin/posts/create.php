<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

$message = '';
$message_type = '';

if (isset($_GET['updated'])) {
    $message = "Post updated successfully!";
    $message_type = "success";
}
if (isset($_GET['deleted'])) {
    $message = "Post deleted successfully!";
    $message_type = "success";
}

if (isset($_POST['add_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    if (empty($title) || empty($content) || empty($category_id)) {
        $message = "Title, content and category are required!";
        $message_type = "danger";
    } else {
        $image = '';
        $upload_ok = true;

        if (!empty($_FILES['image']['name'])) {
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($extension, $allowed)) {
                $message = "Only JPG, PNG, GIF or WEBP images are allowed!";
                $message_type = "danger";
                $upload_ok = false;
            } else {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], '../../uploads/' . $fileName);
                $image = $fileName;
            }
        }

        if ($upload_ok) {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $image, $category_id, $status]);

            $message = "Post added successfully!";
            $message_type = "success";
        }
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT posts.*, categories.name AS category_name
                     FROM posts
                     JOIN categories ON posts.category_id = categories.id
                     ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Posts";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-4"><i class="bi bi-file-earmark-text me-2"></i> Posts Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Add New Post</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Post Title *</label>
                    <input type="text" class="form-control" name="title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content *</label>
                    <textarea class="form-control" name="content" rows="5" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <option value="">Choose Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" name="image">
                </div>

                <button type="submit" name="add_post" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Post
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">All Posts</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?php echo $post['id']; ?></td>
                            <td>
                                <?php if (!empty($post['image'])): ?>
                                    <img src="../../uploads/<?php echo htmlspecialchars($post['image']); ?>" class="thumb-sm"
                                        alt="Post image">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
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
                            <td>
                                <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <a href="delete.php?del_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this post?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($posts) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center">No posts found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
