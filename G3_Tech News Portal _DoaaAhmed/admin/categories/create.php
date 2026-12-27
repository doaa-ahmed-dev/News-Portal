<?php
require_once '../../config/database.php';
$path = "../";
include '../includes/auth.php';

$message = '';
$message_type = '';

if (isset($_GET['updated'])) {
    $message = "Category updated successfully!";
    $message_type = "success";
}
if (isset($_GET['deleted'])) {
    $message = "Category deleted successfully!";
    $message_type = "success";
}
if (isset($_GET['has_posts'])) {
    $message = "This category has posts, so it cannot be deleted. Delete or move its posts first.";
    $message_type = "danger";
}

if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (empty($name)) {
        $message = "Category name is required!";
        $message_type = "danger";
    } elseif (strlen($name) > 50) {
        $message = "The category name must be 50 characters or less!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$name]);

        if ($stmt->fetch()) {
            $message = "This category already exists!";
            $message_type = "danger";
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);

            $message = "Category added successfully!";
            $message_type = "success";
        }
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Categories";
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="col-md-10 p-4">

    <h3 class="page-heading mb-4"><i class="bi bi-tags me-2"></i> Categories Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Add New Category</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Category Name *</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="description">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" name="add_category" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle"></i> Add
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">All Categories</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $category['id']; ?></td>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo htmlspecialchars($category['description']); ?></td>
                            <td><?php echo $category['created_at']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <a href="delete.php?del_id=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this category?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($categories) == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
