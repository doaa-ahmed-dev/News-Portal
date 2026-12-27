<?php
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$menuCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <span class="brand-mark me-2"><i class="bi bi-cpu-fill"></i></span> Tech News Portal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php if ($pageTitle == 'Home') echo 'active'; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
                    <ul class="dropdown-menu">
                        <?php foreach ($menuCategories as $menuCategory): ?>
                            <li>
                                <a class="dropdown-item" href="index.php?category=<?php echo $menuCategory['id']; ?>">
                                    <?php echo htmlspecialchars($menuCategory['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/index.php">Admin</a>
                </li>
            </ul>

            <form class="d-flex search-form" action="index.php" method="GET">
                <input class="form-control" type="search" name="search" placeholder="Search news...">
                <button class="btn btn-search" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</nav>
