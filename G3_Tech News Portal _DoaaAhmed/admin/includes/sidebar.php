<aside class="col-md-2 admin-side p-3">
    <div class="side-label">Menu</div>
    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a href="<?php echo $path; ?>index.php"
                class="nav-link <?php if ($pageTitle == 'Dashboard') echo 'active'; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path; ?>categories/create.php"
                class="nav-link <?php if ($pageTitle == 'Categories' || $pageTitle == 'Edit Category') echo 'active'; ?>">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path; ?>posts/create.php"
                class="nav-link <?php if ($pageTitle == 'Posts' || $pageTitle == 'Edit Post') echo 'active'; ?>">
                <i class="bi bi-file-earmark-text me-2"></i> Posts
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path; ?>comments/index.php"
                class="nav-link <?php if ($pageTitle == 'Comments') echo 'active'; ?>">
                <i class="bi bi-chat-dots me-2"></i> Comments
            </a>
        </li>
    </ul>
</aside>
