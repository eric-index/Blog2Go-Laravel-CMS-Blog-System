# Blog2Go

Blog2Go is a Laravel CMS for publishing and managing a blog. It combines a modern Bootstrap-based administration area with a public-facing website.

## Features

- Create and manage posts, categories, tags, and comments.
- Manage users, roles, and permissions.
- Use the media library and file manager to organize uploads.
- Configure site settings, menus, and localization.
- Extend authentication with optional Google and Facebook sign-in.
- Manage notifications, backups, and application logs from the admin area.

## Requirements

- PHP 8.1 or later with the Laravel-required extensions, including `pdo_mysql`.
- Composer 2, MySQL or MariaDB, and a web server configured to serve the `public` directory.
- Node.js and npm if you need to build the frontend assets.

## Installation

1. Upload or clone the project to your hosting account and install PHP dependencies with `composer install`.
2. In cPanel or your hosting control panel, create a MySQL database and a database user. Grant that user access to the database.
3. Open phpMyAdmin, select the new database, and import `blog2go.sql`.
4. Open `.env` and edit the settings for your hosting environment. Set `APP_URL` to the complete public address of the site, including `https://` when SSL is enabled. Set `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to the host and credentials shown by your provider. On shared hosting, the database name and username often include an account prefix; use the full values shown in cPanel.
5. Generate an application key with `php artisan key:generate`. Keep `APP_DEBUG=false` on a public production site.
6. Build assets with `npm install && npm run build` when Node.js is available on the server, or build them locally and upload the generated files.
7. Set the web document root to the project's `public` directory. Ensure `storage`, `bootstrap/cache`, and `.env` have the permissions Laravel needs, then open the site at `APP_URL`.

The project includes a first-visit installation screen. Keep your database credentials private and do not commit `.env` to source control.

## License

See [LICENSE.md](LICENSE.md).
