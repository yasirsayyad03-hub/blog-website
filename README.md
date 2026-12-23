# BlogSpace — Full Stack Blog Website

A beginner-friendly blog platform built with HTML, CSS, vanilla JavaScript, PHP 8+, and MySQL. It is designed to run locally with Laragon at `C:\laragon\www\blog`.

## Features

- Registration, login, logout, and PHP `password_hash()` / `password_verify()` password handling.
- Session-based authentication with session ID regeneration on login.
- User dashboard with post counts and post management.
- Create, edit, publish, save as draft, and delete posts.
- Upload optional featured images (JPG, PNG, WEBP; up to 3 MB), preview them before upload, replace them while editing, and display them on feed cards and article pages. Uploaded images use generated filenames and are checked server-side.
- Public blog feed with category filters and keyword search.
- Comments for signed-in users; authors can remove their own comments.
- Admin dashboard to manage posts, user roles, categories, and comments.
- PDO database connection, native prepared statements, foreign keys, output escaping, and CSRF tokens on state-changing forms.
- Responsive layout for desktop, tablet, and mobile.

## Requirements

- Laragon (Apache or Nginx, PHP 8.1+, MySQL/MariaDB)
- PHP extensions: `pdo_mysql`, `mbstring`
- A modern browser

## Installation on Laragon

1. Copy the `blog` project folder into `C:\laragon\www\blog`.
2. Start Laragon and start **Apache** and **MySQL**.
3. Open phpMyAdmin or HeidiSQL from Laragon.
4. Import `database.sql`. This creates the `blog_website` database and the required tables and starter categories. If you already imported the older database before adding featured images, run `database-migration-images.sql` once in HeidiSQL instead.
5. Open `config.php`. The defaults are suitable for a standard Laragon installation (`127.0.0.1`, database `blog_website`, user `root`, blank password). Adjust them if your MySQL credentials differ. `BASE_URL` defaults to `/blog`.
6. Visit `http://localhost/blog/setup.php` once to create the initial administrator account.
7. Sign in at `http://localhost/blog/login.php` with the sample credentials below.
8. **Immediately delete `setup.php`** after the administrator account has been created.
9. For a clean start, optionally change the admin password after login by creating a new account, promoting it from the Admin → Manage users page, then removing or demoting the initial account.

## Sample administrator credentials

- Email: `admin@blog.local`
- Password: `Admin@12345`

The setup script hashes the password at creation time. Do not use these sample credentials on a public server. Remove `setup.php` after first use and use a unique password before deployment.

## Project structure

```text
blog/
├── admin/
│   ├── categories.php
│   ├── comments.php
│   ├── index.php
│   ├── posts.php
│   └── users.php
├── assets/
│   ├── app.js
│   └── style.css
├── uploads/
│   └── posts/  (uploaded featured images; PHP execution blocked)
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── config.php
├── database.sql
├── database-migration-images.sql
├── index.php
├── login.php
├── logout.php
├── register.php
├── dashboard.php
├── post.php
├── post-create.php
├── post-edit.php
├── post-delete.php
├── comment-delete.php
├── setup.php
├── .htaccess
└── README.md
```

## Main routes

| Route | Purpose |
|---|---|
| `/index.php` | Public feed, category filtering, search |
| `/register.php` | Create a user account |
| `/login.php` / `/logout.php` | Authentication |
| `/dashboard.php` | Signed-in user's posts and stats |
| `/post-create.php` | Create a draft or publish a post |
| `/post.php?id=1` | Read a published post and comments |
| `/admin/index.php` | Administrator overview |
| `/admin/posts.php` | Admin post moderation/deletion |
| `/admin/users.php` | Change user roles |
| `/admin/categories.php` | Add/remove categories |
| `/admin/comments.php` | Moderate comments |

## Notes and security

- All database access uses PDO prepared statements. User-provided values are not concatenated into SQL.
- Passwords are never stored in plain text.
- Dynamic output is escaped with `htmlspecialchars()`; comment line breaks are applied after escaping.
- POST actions use per-session CSRF tokens. Delete operations are POST-only.
- A user can edit/delete their own posts; admins can manage all posts and comments.
- Featured images are limited to JPG, PNG, and WEBP, capped at 3 MB and checked as actual image files. Replacing or deleting a post removes its previous uploaded image. Ensure `uploads/posts` is writable by the web server.
- Drafts are not shown in the public feed. A draft is visible to its author (and admins) through its direct post URL.
- This is a local learning project, not a production-hardened publishing service. Before public deployment add HTTPS, secure cookie settings, rate limiting, email verification/password reset, stronger content moderation, logging, and a formal admin password-change flow.

## Troubleshooting

- **Database connection failed:** verify MySQL is running and check the constants in `config.php`.
- **404 at `/blog`:** confirm the folder is exactly `C:\laragon\www\blog` and restart/reload Laragon.
- **PDO driver error:** enable `pdo_mysql` in the PHP version selected by Laragon.
- **mbstring error:** enable `mbstring` in Laragon's PHP extensions.
- **Wrong asset links:** update `BASE_URL` in `config.php` if the project is not served from `/blog`.

## License

Use and modify this project for learning and personal projects. Add a license file if you plan to redistribute it publicly.
