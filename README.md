# Ebook Shelf

Ebook Shelf is a local digital library for browsing, previewing, and opening books. The catalog is a set of HTML pages. Accounts and contact messages are handled by PHP and MySQL.

## Features

- Browse books by category, or search by title and author.
- Open a preview or a download from the original source.
- Sign up and log in. Passwords are hashed, and queries use prepared statements.
- Send a contact message. It is stored in the `contacts` table.
- See the signed-in name and log out from any page.

## Layout

- `index.html`, `books.html`, `about.html`, `contact.html`, `login.html`, `signup.html`, `preview.html` — pages
- `style.css` — theme
- `js/site.js` — menu, notices, and the signed-in name
- `php/` — login, signup, logout, contact, and session scripts only
- `db_conn.php` — database connection. Leave this file at the project root.
- `images/` — logo and covers
- `Database_eBookShelf.sql` — creates the database and tables without deleting existing rows

## Requirements

This project needs Apache, PHP, and MySQL. Opening the HTML files directly will not run the account or contact forms. Use XAMPP, WAMP, or MAMP.

## Setup

1. Install [XAMPP](https://www.apachefriends.org/index.html).
2. Keep this folder at `C:\xampp\htdocs\EBookShelf`.
3. Start **Apache** and **MySQL** in the XAMPP Control Panel.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `Database_eBookShelf.sql`. It creates `ebook_shelf` if needed, then the `users` and `contacts` tables. Importing it again does not drop existing accounts.
6. Visit `http://localhost/EBookShelf/index.html`.

`db_conn.php` connects as `root` with an empty password to the database `ebook_shelf` on `localhost`. That matches a default XAMPP install. Change that file only if your MySQL user or database name is different, and keep the variable names the same.
