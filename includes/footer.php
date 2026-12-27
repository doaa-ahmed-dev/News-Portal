<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4">

            <div class="col-md-5">
                <h5 class="footer-brand mb-3"><i class="bi bi-cpu-fill"></i> Tech News Portal</h5>
                <p class="mb-0">
                    Technology and programming news explained in simple words.
                    The news is stored in a MySQL database and managed from an admin dashboard.
                </p>
            </div>

            <div class="col-md-3">
                <h6 class="footer-title">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="admin/index.php">Admin Dashboard</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="footer-title">Categories</h6>
                <ul class="footer-links">
                    <?php foreach ($menuCategories as $menuCategory): ?>
                        <li>
                            <a href="index.php?category=<?php echo $menuCategory['id']; ?>">
                                <?php echo htmlspecialchars($menuCategory['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom text-center py-3">
        <p class="mb-0">
            &copy; <?php echo date("Y"); ?> Tech News Portal - Grade 3 Programming Project
            by <strong>Doaa Ahmed Atia Azab</strong>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
