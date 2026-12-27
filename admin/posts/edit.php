<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

$edit_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$edit_id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: create.php");
    exit();
}

$message = '';
$message_type = '';

if (isset($_POST['update_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    if (empty($title) || empty($content) || empty($category_id)) {
        $message = "Title, content and category are required!";
        $message_type = "danger";
    } else {
        $image = $post['image'];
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
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ?, category_id = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $content, $image, $category_id, $status, $edit_id]);

            header("Location: create.php?updated=1");
            exit();
        }
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Edit Post";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Post</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Update Post Information</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Post Title *</label>
                    <input type="text" class="form-control" name="title"
                        value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content *</label>
                    <textarea class="form-control" name="content" rows="8"
                        required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category_id" required>
                            <?php foreach ($categories as $category): ?>

                                <option value="<?php echo $category['id']; ?>"
                                    <?php if ($category['id'] == $post['category_id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="published" <?php if ($post['status'] == 'published') echo 'selected'; ?>>Published</option>
                            <option value="draft" <?php if ($post['status'] == 'draft') echo 'selected'; ?>>Draft</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <?php if (!empty($post['image'])): ?>
                        <img src="../../uploads/<?php echo htmlspecialchars($post['image']); ?>" width="150"
                            class="rounded mb-2" alt="Current image">
                    <?php else: ?>
                        <p class="text-muted">No image.</p>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="image">
                    <small class="text-muted">Leave empty to keep the current image.</small>
                </div>

                <button type="submit" name="update_post" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Update Post
                </button>
                <a href="create.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
