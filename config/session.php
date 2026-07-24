<?php
// ============================================================
// This file manages the "session" - a simple way for PHP to
// remember that a user is logged in as they move between pages.
// ============================================================

// This is the folder path that goes in front of your redirect links.
//
// - Using PHP's built-in server (php -S localhost:8000 from the project
//   folder)? Leave this as an empty string ''. The project folder itself
//   IS the web root, so there's no extra folder name in the URL.
//
// - Using XAMPP/Apache with your project inside htdocs (e.g. htdocs/wdems_php)?
//   Set this to '/wdems_php' (or whatever your folder is named), since you'd
//   reach the site at localhost/wdems_php/...

if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}

// Start the session only if one hasn't already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Put this at the top of any page that should only be seen by logged-in users.
// If nobody is logged in, it sends them back to the login page.
function checkLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/index.php");
        exit();
    }
}

// Logs the user out by clearing all their session data,
// then sends them back to the login page.
function logout()
{
    session_unset();
    session_destroy();

    header("Location: " . BASE_URL . "/index.php");
    exit();
}
?>
