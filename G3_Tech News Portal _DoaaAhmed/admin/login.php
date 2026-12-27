<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit();
    }

    $message = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Tech News Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
:root {
    --navy: #22362f;
    --navy-2: #2b463d;
    --blue: #35705c;
    --blue-dark: #2a5b4a;
    --cyan: #d4a64a;
    --ink: #27302d;
    --muted: #66706b;
    --line: #e1e5e0;
    --page-bg: #f4f5f1;
    --radius: 1.1rem;
    --shadow-sm: 0 1px 3px rgba(34, 54, 47, .08);
    --shadow-md: 0 2px 8px rgba(34, 54, 47, .10);
}

html { scroll-behavior: smooth; }

body {
    background: var(--page-bg);
    color: var(--ink);
    font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
    font-size: .97rem;
    -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4, h5, h6 { letter-spacing: -0.02em; }

a { color: var(--blue); }

.site-nav {
    background: var(--navy);
    border-bottom: 3px solid var(--cyan);
    
}

.site-nav .navbar-brand { font-size: 1.2rem; letter-spacing: -.01em; }

.brand-mark {
    width: 36px;
    height: 36px;
    border-radius: .7rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--blue);
    color: #fff;
    font-size: 1.05rem;
    
}

.site-nav .nav-link {
    font-weight: 600;
    font-size: .92rem;
    border-radius: .6rem;
    margin: 0 .15rem;
    padding: .5rem .95rem !important;
    color: #d3ded8;
}

.site-nav .nav-link:hover, .site-nav .nav-link:focus, .site-nav .nav-link.active {
    background: rgba(212, 166, 74, .16);
    color: #fff;
}

.site-nav .dropdown-menu {
    border: 0;
    border-radius: .9rem;
    padding: .5rem;
    box-shadow: var(--shadow-md);
}

.site-nav .dropdown-item { border-radius: .55rem; font-weight: 500; padding: .5rem .8rem; }
.site-nav .dropdown-item:hover { background: #e8efe9; color: var(--navy); }

.search-form { background: rgba(255, 255, 255, .1); border-radius: 50rem; padding: 3px; border: 1px solid rgba(255, 255, 255, .15); }
.search-form .form-control { border-radius: 50rem 0 0 50rem; border: 0; background: transparent; color: #fff; box-shadow: none; padding-left: 1rem; }
.search-form .form-control::placeholder { color: #a9b8b0; }

.site-nav .btn-search {
    border-radius: 50rem;
    background: var(--cyan);
    border-color: var(--cyan);
    color: var(--navy);
    padding: .35rem .9rem;
}

.site-nav .btn-search:hover { background: #e2bb68; border-color: #e2bb68; color: var(--navy); }

.hero {
    position: relative;
    overflow: hidden;
    color: #fff;
    border-radius: 1.75rem;
    background: var(--navy);
    
}

.hero > * { position: relative; }

.hero-title { font-size: clamp(2rem, 4.2vw, 3.2rem); line-height: 1.12; }

.hero-badge {
    background: rgba(212, 166, 74, .16);
    color: #ecd9a8;
    border: 1px solid rgba(212, 166, 74, .45);
    font-weight: 700;
    letter-spacing: .06em;
    padding: .5rem 1.1rem;
    text-transform: uppercase;
    font-size: .72rem;
}

.text-gradient { color: var(--cyan); }

.hero .lead { color: #dde6e0; font-size: 1.1rem; max-width: 34rem; }

.btn-hero { background: #fff; color: var(--navy); border: 0; padding: .7rem 1.3rem; border-radius: .8rem; }
.btn-hero:hover { background: var(--cyan); color: var(--navy); }
.btn-hero-outline { color: #fff; border: 1px solid rgba(255, 255, 255, .45); padding: .7rem 1.3rem; border-radius: .8rem; }
.btn-hero-outline:hover { background: rgba(255, 255, 255, .12); color: #fff; }

.hero-stat {
    display: flex;
    align-items: center;
    gap: .9rem;
    background: rgba(255, 255, 255, .09);
    border: 1px solid rgba(255, 255, 255, .16);
    border-radius: 1rem;
    padding: .9rem 1.1rem;
    height: 100%;
}

.hero-stat i {
    width: 44px;
    height: 44px;
    border-radius: .8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(212, 166, 74, .18);
    color: var(--cyan);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.hero-stat strong { display: block; font-size: 1.5rem; line-height: 1.1; font-weight: 800; }
.hero-stat span { font-size: .82rem; color: #d3ded8; font-weight: 500; }

@media (max-width: 991px) {
    .hero-stat { flex-direction: column; text-align: center; gap: .4rem; padding: .8rem .4rem; }
}

.section-title { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.4rem; }
.section-title h2 { margin: 0; font-weight: 800; font-size: 1.6rem; color: var(--navy); }
.section-title::before {
    content: "";
    width: .4rem;
    height: 1.9rem;
    border-radius: 1rem;
    background: var(--cyan);
}

.filter-note {
    display: flex;
    align-items: center;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: .9rem;
    padding: .85rem 1.1rem;
    color: var(--muted);
}

.featured-card { border: 0; border-radius: 1.4rem; overflow: hidden; background: #fff; box-shadow: var(--shadow-md); }
.featured-thumb { height: 100%; min-height: 300px; position: relative; }
.featured-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.featured-title { font-weight: 800; font-size: 1.7rem; line-height: 1.25; color: var(--navy); margin-bottom: 1rem; }

.news-card {
    border: 0;
    border-radius: var(--radius);
    overflow: hidden;
    background: #fff;
    box-shadow: var(--shadow-sm);
    transition: box-shadow .2s ease;
}

.news-card:hover { box-shadow: var(--shadow-md); }

.news-thumb { height: 200px; overflow: hidden; position: relative; }
.news-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }

.news-thumb-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--navy);
    color: rgba(255, 255, 255, .6);
    font-size: 3rem;
}

.news-card .card-body { padding: 1.3rem 1.35rem 1.2rem; }

.badge-cat {
    background: #e3ece6;
    color: #2a5b4a;
    text-decoration: none;
    font-weight: 700;
    font-size: .74rem;
    letter-spacing: .02em;
    padding: .45rem .85rem;
    transition: background .2s, color .2s;
}

.badge-cat:hover { background: var(--navy); color: #fff; }

.card-meta { color: var(--muted); font-weight: 500; }

.news-card .card-title {
    font-weight: 800;
    font-size: 1.1rem;
    line-height: 1.35;
    color: var(--navy);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.news-card .card-text {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.65;
}

.card-foot { border-top: 1px solid var(--line); padding-top: .9rem; }

.read-more { color: var(--blue); font-weight: 700; text-decoration: none; }
.read-more i { transition: transform .2s ease; display: inline-block; }
.read-more:hover { color: var(--navy); }
.read-more:hover i { transform: translateX(4px); }

.empty-state { background: #fff; border-radius: var(--radius); padding: 3rem 1rem; box-shadow: var(--shadow-sm); }
.empty-state > i { font-size: 3rem; color: var(--blue); }

.post-breadcrumb { font-size: .86rem; font-weight: 600; }
.post-breadcrumb a { text-decoration: none; }

.post-header { background: #fff; border-radius: 1.5rem; box-shadow: var(--shadow-md); }
.post-title { font-weight: 800; font-size: clamp(1.8rem, 3.4vw, 2.5rem); line-height: 1.2; color: var(--navy); }
.post-meta { display: flex; flex-wrap: wrap; gap: .4rem 1.3rem; font-size: .9rem; }

.post-image { border-radius: 1.1rem; max-height: 440px; width: 100%; object-fit: cover; box-shadow: var(--shadow-sm); }
.post-content { font-size: 1.08rem; line-height: 1.95; color: #38413d; }

.related-card {
    display: block;
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    text-decoration: none;
    box-shadow: var(--shadow-sm);
    height: 100%;
    transition: transform .2s, box-shadow .2s;
}

.related-card:hover { box-shadow: var(--shadow-md); }
.related-card img { width: 100%; height: 110px; object-fit: cover; display: block; }
.related-card span { display: block; padding: .8rem .9rem 1rem; font-weight: 700; font-size: .92rem; line-height: 1.35; color: var(--navy); }

.comment-card { border: 0; background: #fff; border-radius: 1rem; box-shadow: var(--shadow-sm); }

.comment-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--blue);
    color: #fff;
    font-weight: 800;
    flex-shrink: 0;
}

.form-card { border: 0; border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; }
.form-card .card-header { background: var(--navy); color: #fff; font-weight: 700; padding: .9rem 1.3rem; }

.form-control, .form-select {
    border-radius: .7rem;
    border: 1px solid #d3d9d4;
    padding: .65rem .9rem;
    background-color: #fbfcfa;
}

.form-control:focus, .form-select:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 .22rem rgba(53, 112, 92, .15);
    background-color: #fff;
}

.form-label { font-weight: 600; font-size: .88rem; color: #38413d; }

.site-footer {
    background: var(--navy);
    border-top: 3px solid var(--cyan);
    color: #cbd5e1;
}

.footer-brand { color: #fff; font-weight: 800; }
.footer-brand i { color: var(--cyan); }

.footer-title {
    color: #fff;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    font-size: .8rem;
    margin-bottom: .8rem;
}

.footer-links { list-style: none; padding: 0; margin: 0; }
.footer-links li { margin-bottom: .4rem; }
.footer-links a { color: #94a3b8; text-decoration: none; transition: color .2s, padding-left .2s; }
.footer-links a:hover { color: var(--cyan); padding-left: .35rem; }

.footer-bottom { background: rgba(0, 0, 0, .25); font-size: .9rem; color: #94a3b8; }
.footer-bottom strong { color: #e2e8f0; }

.admin-body { background: var(--page-bg); }

.admin-tag {
    font-size: .65rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
    background: rgba(212, 166, 74, .18);
    color: #ecd9a8;
    border: 1px solid rgba(212, 166, 74, .4);
    padding: .2rem .55rem;
    border-radius: 50rem;
}

.user-chip {
    align-items: center;
    gap: .5rem;
    color: #e5ede8;
    font-weight: 600;
    font-size: .88rem;
    background: rgba(255, 255, 255, .08);
    border-radius: 50rem;
    padding: .25rem .8rem .25rem .3rem;
}

.user-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--cyan);
    color: var(--navy);
    font-weight: 800;
    font-size: .8rem;
}

.admin-side { min-height: calc(100vh - 66px); background: var(--navy); padding-top: 1.4rem !important; }

.side-label {
    color: #9fb0a7;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin: 0 0 .7rem .6rem;
}

.admin-side .nav-link {
    color: #d3ded8;
    border-radius: .75rem;
    font-weight: 600;
    font-size: .92rem;
    padding: .7rem .9rem;
    transition: background .2s, color .2s;
}

.admin-side .nav-link:hover { background: rgba(212, 166, 74, .14); color: #fff; }

.admin-side .nav-link.active {
    background: var(--blue);
    color: #fff;
    
}

.page-heading { font-weight: 800; color: var(--navy); }

.stat-card { border: 0; border-radius: var(--radius); background: #fff; overflow: hidden; }
.stat-card .card-body { padding: 1.4rem; }
.stat-label { color: var(--muted); font-weight: 700; text-transform: uppercase; font-size: .74rem; letter-spacing: .08em; }

.stat-icon {
    width: 58px;
    height: 58px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: #fff;
}

.stat-blue { background: var(--blue); }
.stat-green { background: #2f7d5b; }
.stat-amber { background: #b7791f; }

.quick-actions { display: flex; flex-wrap: wrap; gap: .6rem; }

.mini-comment { display: flex; gap: .8rem; padding: .75rem 0; border-bottom: 1px solid var(--line); }
.mini-comment:last-child { border-bottom: 0; padding-bottom: 0; }
.mini-comment .comment-avatar { width: 36px; height: 36px; font-size: .85rem; }

main .card { border: 0; border-radius: var(--radius); box-shadow: var(--shadow-sm); }
main .card-header { border-radius: var(--radius) var(--radius) 0 0 !important; border-bottom: 1px solid var(--line); padding: 1rem 1.3rem; color: var(--navy); }
main .card-body { padding: 1.3rem; }

main .table { --bs-table-striped-bg: #f6f8f5; margin-bottom: 0; }
main .table thead th {
    background: #e9eee9;
    color: #4c5853;
    border: 0;
    font-size: .74rem;
    text-transform: uppercase;
    letter-spacing: .07em;
    white-space: nowrap;
    padding: .8rem .8rem;
}

main .table td { padding: .8rem; border-color: var(--line); vertical-align: middle; }

main .badge { padding: .45rem .8rem; border-radius: 50rem; font-weight: 700; }

.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
    background: var(--navy);
}

.login-shell {
    display: flex;
    width: 100%;
    max-width: 880px;
    background: #fff;
    border-radius: 1.6rem;
    overflow: hidden;
    box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .25);
}

.login-side {
    flex: 1 1 45%;
    align-items: center;
    padding: 3rem 2.4rem;
    color: #fff;
    background: var(--navy);
}

.login-logo {
    width: 64px;
    height: 64px;
    border-radius: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.9rem;
    color: #fff;
    background: rgba(255, 255, 255, .16);
    border: 1px solid rgba(255, 255, 255, .25);
}

.login-side p { color: #dde6e0; }
.login-points { list-style: none; padding: 0; margin: 0; }
.login-points li { margin-bottom: .7rem; font-weight: 600; font-size: .93rem; }
.login-points i { color: var(--cyan); margin-right: .5rem; }

.login-form-side { flex: 1 1 55%; padding: 3rem 2.6rem; }
.login-form-side .input-group-text { background: #f1f5fb; border-radius: .7rem 0 0 .7rem; border-color: #d3d9d4; color: var(--muted); }
.login-form-side .input-group .form-control { border-radius: 0 .7rem .7rem 0; }

.thumb-sm { width: 64px; height: 40px; object-fit: cover; border-radius: .45rem; }

.btn { border-radius: .7rem; font-weight: 700; }
.btn-info { background: var(--cyan); border-color: var(--cyan); color: var(--navy); }
.btn-info:hover { background: #e2bb68; border-color: #e2bb68; color: var(--navy); }
.btn-primary { background: var(--blue); border-color: var(--blue); }
.btn-primary:hover { background: var(--blue-dark); border-color: var(--blue-dark); }
.btn-outline-primary { color: var(--blue); border-color: #b7cdc2; }
.btn-outline-primary:hover { background: var(--blue); border-color: var(--blue); }

main .table td:last-child, main .table td:nth-last-child(2) { white-space: nowrap; }
    </style>
</head>
<body class="login-page">
    <div class="login-shell">
        <div class="login-side d-none d-md-flex">
            <div>
                <div class="login-logo"><i class="bi bi-cpu-fill"></i></div>
                <h2 class="fw-bold mt-4 mb-3">Tech News Portal</h2>
                <p class="mb-4">Control panel for managing categories, posts and reader comments.</p>
                <ul class="login-points">
                    <li><i class="bi bi-check2-circle"></i> Publish and edit stories</li>
                    <li><i class="bi bi-check2-circle"></i> Organize topics into categories</li>
                    <li><i class="bi bi-check2-circle"></i> Review reader comments</li>
                </ul>
            </div>
        </div>
        <div class="login-form-side">
            <h4 class="fw-bold mb-1">Welcome back</h4>
            <p class="text-muted mb-4">Sign in to open the admin dashboard.</p>

            <?php if ($message): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i> <?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <a href="../index.php" class="d-block text-center mt-4 small"><i class="bi bi-arrow-left"></i> Back to website</a>
        </div>
    </div>
</body>
</html>
