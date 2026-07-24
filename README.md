# WDEMS Login Module - How to Set It Up

## 1. Folder structure (matches your project)

```
your-project-folder/
├── index.php               (the login page - now the site's home page)
├── config/
│   ├── connect.php     (database connection)
│   └── session.php     (login/logout helper functions)
├── auth/
│   ├── login_process.php  (checks the username/password)
│   ├── logout.php
│   └── validate.php       (password strength check, for staff accounts)
├── public/
│   └── dashboard/
│       ├── admin.php
│       └── staff.php
```

## Running it

**Option A - PHP's built-in server (simplest):**
```bash
php -S localhost:8000
```
Run this from inside the project folder. Leave `BASE_URL` in
`config/session.php` as an empty string `''` - the project folder itself is
the web root, so URLs don't need a folder name prefix.

**Option B - XAMPP/Apache:** put the project folder inside `htdocs`, then
open `config/session.php` and set `BASE_URL` to `/your-folder-name`
(e.g. `/wdems_php`), since you'd reach it at `localhost/wdems_php/...`.

The rest of this guide uses Option A's URLs.

## 2. Create the database

In phpMyAdmin, create a database called `wdems_php` and run the `admin_info`
and `staff_info` table SQL you already have.

## 3. Create a test account

Passwords in the database are stored as hashes, not plain text, so you can't
just type "admin123" into the `password_hash` column - you need the hash.

1. Open `http://localhost:8000/generate_test_hash.php?password=admin123`
   in your browser (adjust the folder name if yours is different).
2. Copy the long "Hash" value it prints out.
3. In phpMyAdmin, insert a row into `admin_info` with:
   - `username`: `admin`
   - `password_hash`: (paste the hash you copied)
4. Do the same for a staff account, but use a password that follows the
   guidelines, e.g. `Hrm@2026!` (admin accounts don't need to follow the
   password rules, staff accounts do).
5. Delete `generate_test_hash.php` once you're done - it's only for testing.

## 4. Test it

Go to `http://localhost:8000/` and log in with the
account you created - the login page is the home page, no extra click needed. Admin accounts land on the Admin Dashboard, staff
accounts land on the Staff Dashboard, and wrong logins show a friendly
error message.
