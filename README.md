<div align="center">

<img src="assets/banner.png" alt="Tech News Portal banner" width="100%">

<h1>Tech News Portal</h1>

<p><em>A dynamic news website built with PHP, MySQL and Bootstrap 5.</em></p>

<p>
  <a href="https://technewsportal.gt.tc"><img src="https://img.shields.io/badge/live%20demo-technewsportal.gt.tc-35705c?style=for-the-badge" alt="Live demo"></a>
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8">
  <img src="https://img.shields.io/badge/MySQL-PDO-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL with PDO">
  <img src="https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5.3.3">
</p>

</div>

---

## Table of Contents

- [Overview](#overview)
- [Purpose and Objectives](#purpose-and-objectives)
- [Main Features](#main-features)
- [Technologies Used](#technologies-used)
- [Repository Layout](#repository-layout)
- [Database Setup](#database-setup)
- [Installation and Local Setup](#installation-and-local-setup)
- [Live Demo](#live-demo)
- [Screenshots](#screenshots)
- [Known Limitations](#known-limitations)
- [Author](#author)

---

## Overview

**Tech News Portal** is a complete, database-driven news website. Every story, category and
comment on the site is stored in MySQL and displayed by PHP, so nothing on the page is
hard-coded: an administrator writes a story once in the dashboard and it appears on the
public website immediately.

The project has two sides:

| Public website | Admin dashboard |
| --- | --- |
| A home page with a featured top story and the latest published news, category filtering, search, article pages, related stories and reader comments. | A password-protected control panel to create and edit categories, publish or draft posts with images, and moderate comments. |

The interface is built with Bootstrap 5 and is fully responsive, so the same pages work on a
laptop, a tablet and a phone. The visual identity uses a dark green and gold palette
(`#22362f`, `#35705c`, `#d4a64a`), applied consistently to the website, the admin dashboard
and the login screen.

## Purpose and Objectives

The project was built as the graded Grade 3 programming project of the Web Programming
course, and its goal was to practise the full path from a database to a browser:

- Design a small relational database (four related tables) and connect to it from PHP.
- Read and write data with **PDO prepared statements** instead of plain SQL concatenation.
- Separate the application into reusable pieces (configuration, header, navigation, footer).
- Build a real admin area: sessions, a hashed login, protected pages and full CRUD.
- Handle a file upload (post images) safely enough for a school project.
- Present the same data in two different ways: a public website and a management dashboard.

## Main Features

### Public website

- **Home page** with a featured *Top Story*, the latest published stories and live counters
  (published stories, topics, comments).
- **Category filter** — every category in the navigation and on each card filters the home page.
- **Search** across story titles and content, with a clear results header and a way back.
- **Article page** with the full text, publication date, estimated reading time, comment count
  and a list of related stories from the same category.
- **Comments** — readers can add a comment with their name, email and message; the form is
  validated on the server (all fields required, valid email address).
- **Empty states** for searches that return nothing.
- **Responsive design** built on Bootstrap 5, with a sticky navigation bar and a mobile menu.

### Admin dashboard

- **Login** with a username and a password stored as a bcrypt hash (`password_hash()` /
  `password_verify()`), and a PHP session that keeps the administrator signed in.
- **Protected pages** — every admin page includes a shared `auth.php` that redirects visitors
  who are not signed in back to the login screen.
- **Dashboard** with counters for categories, posts and comments, the five latest posts, the
  latest comments and a shortcut bar.
- **Categories** — add, edit and delete. Duplicate names are rejected, the name length is
  validated, and a category that still contains posts cannot be deleted.
- **Posts** — add, edit and delete, with title, content, category, status
  (*published* / *draft*) and an optional image upload (JPG, PNG, GIF or WEBP). Deleting a
  post also removes its image file.
- **Comments** — a single table to review every comment and delete the inappropriate ones.
- **Feedback messages** — success and error alerts after every action, plus confirmation
  prompts before deleting anything.

## Technologies Used

| Layer | Technology |
| --- | --- |
| Server language | PHP 8 (no framework, no Composer dependencies) |
| Database | MySQL / MariaDB, accessed through **PDO** with prepared statements |
| Front end | HTML5, CSS3, **Bootstrap 5.3.3**, **Bootstrap Icons 1.11.3** (both from jsDelivr CDN) |
| Interactivity | Bootstrap's JavaScript bundle (navigation, dropdowns, dismissible alerts) |
| Local environment | XAMPP (Apache + MySQL + PHP) |
| Hosting | InfinityFree shared hosting (Apache + PHP + MySQL) |

## Repository Layout

The application itself lives in **`G3_Tech News Portal _DoaaAhmed/`**, exactly as it was
submitted for assessment. Everything outside that folder is presentation and deployment
material and does not change the project:

```text
News-Portal/
├── G3_Tech News Portal _DoaaAhmed/     The submitted project (unchanged)
│   ├── index.php                       Home page: top story, latest posts, search, filter
│   ├── post.php                        Single article: full text, related posts, comments
│   ├── database.sql                    Tables, sample data and the administrator account
│   ├── Project_Report.pdf              Full project report and documentation
│   ├── config/
│   │   └── database.php                Database connection settings
│   ├── includes/
│   │   ├── header.php                  Page head, styles, opening body tag
│   │   ├── nav.php                     Navigation bar, categories menu, search form
│   │   └── footer.php                  Footer, category links, JavaScript bundle
│   ├── admin/
│   │   ├── login.php · logout.php      Sign in and sign out
│   │   ├── index.php                   Dashboard: counters, latest posts and comments
│   │   ├── includes/                   auth.php · header.php · sidebar.php · footer.php
│   │   ├── categories/                 create.php · edit.php · delete.php
│   │   ├── posts/                      create.php · edit.php · delete.php
│   │   └── comments/                   index.php · delete.php
│   ├── uploads/                        Story images
│   └── Evidence/                       Screenshots collected while building the project
│
├── assets/                             Banner and logo used in this README
├── screenshots/                        Screenshots of the running website
├── deploy/                             Notes and files for putting the site online
│   ├── database.example.php            Template for the production connection settings
│   ├── database.hosted.sql             The same database without CREATE DATABASE / USE
│   └── htaccess                        Directory-listing protection for Apache
└── README.md
```

## Database Setup

The database is called `tech_news_portal` and contains four related tables:

| Table | Purpose | Key columns |
| --- | --- | --- |
| `categories` | Topics such as AI, Cybersecurity, Gadgets and Programming | `id`, `name` (unique), `description` |
| `posts` | The stories | `id`, `title`, `content`, `image`, `category_id` → `categories.id`, `status` |
| `comments` | Reader comments | `id`, `post_id` → `posts.id`, `name`, `email`, `comment` |
| `users` | The administrator account | `id`, `username` (unique), `password` (bcrypt hash) |

Relationships:

- One category has many posts (`posts.category_id`), and a category with posts cannot be
  deleted (`ON DELETE RESTRICT`).
- One post has many comments (`comments.post_id`), and deleting a post deletes its comments
  (`ON DELETE CASCADE`).

`database.sql` creates the tables, inserts four categories, eight sample stories (seven
published and one draft), three sample comments and one administrator account.

## Installation and Local Setup

### Requirements

- PHP 8.0 or newer with the `pdo_mysql` extension
- MySQL 5.7+ or MariaDB 10.4+
- Apache (XAMPP, WAMP, MAMP or Laragon all work)

### Steps

1. **Get the project** and copy the application folder into your web root (`htdocs` in XAMPP):

   ```bash
   git clone https://github.com/doaa-ahmed-dev/News-Portal.git
   cp -r "News-Portal/G3_Tech News Portal _DoaaAhmed" /path/to/htdocs/news-portal
   ```

2. **Check the connection settings** in `config/database.php` inside the project folder and
   change the four values if your MySQL server is not the default XAMPP one:

   ```php
   $host = "localhost";
   $dbname = "tech_news_portal";
   $username = "root";
   $password = "";
   ```

3. **Create the database.** Open phpMyAdmin (`http://localhost/phpmyadmin`), go to the
   **Import** tab and import `database.sql` from the project folder. It creates the database,
   the four tables and the sample data.

4. **Run the website.** Start Apache and MySQL, then open:

   ```text
   http://localhost/news-portal/
   ```

5. **Open the dashboard.** Go to `http://localhost/news-portal/admin/login.php`.

   The sample database ships with a single administrator whose username is `admin` and whose
   password is stored only as a bcrypt hash. To set your own password, generate a new hash and
   replace the value in the `users` table:

   ```php
   echo password_hash('your-new-password', PASSWORD_DEFAULT);
   ```

### Putting it online

Shared hosts such as InfinityFree do not allow `CREATE DATABASE`. Create the database and the
database user from the hosting control panel first, then import **`deploy/database.hosted.sql`**
(identical to `database.sql`, but without the `CREATE DATABASE` and `USE` statements). After
that, set the host, database name, username and password given by the host in
`config/database.php` (see `deploy/database.example.php`), upload the contents of the project
folder to `htdocs`. The `uploads/` folder must be writable by PHP so that post images can be
saved.

`deploy/htaccess` turns off directory listing on Apache hosts that allow it. InfinityFree
rejects the `Options` directive and answers every page with HTTP 500 when that file is
present, so it is **not** used on the live site.

## Live Demo

The website is deployed on InfinityFree:

The website is deployed and running on InfinityFree:

**<https://technewsportal.gt.tc>**

- Public website: <https://technewsportal.gt.tc>
- Admin dashboard: <https://technewsportal.gt.tc/admin/login.php>

## Screenshots

All screenshots below were taken from the running website.

<table>
  <tr>
    <td width="50%"><img src="screenshots/01-home.png" alt="Home page"><br><sub><b>Home page</b> — top story, counters and the latest news</sub></td>
    <td width="50%"><img src="screenshots/02-post.png" alt="Article page"><br><sub><b>Article page</b> — full story, related posts and comments</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="screenshots/03-search.png" alt="Search results"><br><sub><b>Search</b> — results for a keyword</sub></td>
    <td width="50%"><img src="screenshots/04-category.png" alt="Category filter"><br><sub><b>Category filter</b> — one topic at a time</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="screenshots/05-admin-login.png" alt="Admin login"><br><sub><b>Admin login</b> — the protected entrance to the dashboard</sub></td>
    <td width="50%"><img src="screenshots/06-admin-dashboard.png" alt="Admin dashboard"><br><sub><b>Dashboard</b> — counters, latest posts and comments</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="screenshots/07-admin-posts.png" alt="Posts management"><br><sub><b>Posts</b> — add, edit and delete stories with images</sub></td>
    <td width="50%"><img src="screenshots/08-admin-categories.png" alt="Categories management"><br><sub><b>Categories</b> — create and maintain the topics</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="screenshots/09-admin-comments.png" alt="Comments management"><br><sub><b>Comments</b> — review and moderate reader comments</sub></td>
    <td width="50%"><img src="screenshots/10-mobile.png" alt="Mobile view"><br><sub><b>Mobile view</b> — the same site on a phone</sub></td>
  </tr>
</table>

## Known Limitations

These are deliberate limits of a school project, listed honestly so that nothing here is
mistaken for a finished commercial product:

- There is a single administrator account; there are no reader accounts or roles.
- The public list shows every published story on one page — there is no pagination yet.
- Forms do not carry CSRF tokens, and deletes use links with a JavaScript confirmation.
- The database connection error message is printed on screen, which is convenient while
  learning but should be replaced with a generic message in production.
- Uploaded images are checked by file extension only.
- Bootstrap and Bootstrap Icons are loaded from a CDN, so the styling needs an internet
  connection.

## Author

**Doaa Ahmed Atia Azab**

Grade 3 Programming Project — WE School for Applied Technology, El Beheira.

- GitHub: [@doaa-ahmed-dev](https://github.com/doaa-ahmed-dev)
- Project report: [`G3_Tech News Portal _DoaaAhmed/Project_Report.pdf`](G3_Tech%20News%20Portal%20_DoaaAhmed/Project_Report.pdf)

---

<div align="center">
<sub>Built with PHP, MySQL and Bootstrap 5.</sub>
</div>
