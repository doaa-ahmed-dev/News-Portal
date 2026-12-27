<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

$edit_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$edit_id]);
$category = $stmt->fetch();

if (!$category) {
    header("Location: create.php");
    exit();
}

$message = '';
$message_type = '';

if (isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (empty($name)) {
        $message = "Category name is required!";
        $message_type = "danger";
    } elseif (strlen($name) > 50) {
        $message = "The category name must be 50 characters or less!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $stmt->execute([$name, $edit_id]);

        if ($stmt->fetch()) {
            $message = "Another category already uses this name!";
            $message_type = "danger";
        } else {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $edit_id]);

            header("Location: create.php?updated=1");
            exit();
        }
    }
}

$pageTitle = "Edit Category";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Category</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Update Category Information</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control"
                        value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                        rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
                </div>
                <button type="submit" name="update_category" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Update
                </button>
                <a href="create.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
