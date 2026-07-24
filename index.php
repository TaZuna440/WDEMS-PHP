<?php
require_once "config/connect.php";

// Turn the short error code from the URL into a friendly message.
// These messages match the "Error Messages" section of the Login Module Guidelines.
$errorMessage = "";

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty':
            $errorMessage = "Please enter both username and password.";
            break;
        case 'invalid':
            $errorMessage = "Invalid username or password.";
            break;
        case 'locked':
            $errorMessage = "Your account has been locked due to multiple failed login attempts.";
            break;
        default:
            $errorMessage = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WDEMS Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/styles.css">

</head>

<body>

<div class="bg-shape one"></div>
<div class="bg-shape two"></div>

<main>

    <div class="brand">
        <div class="logo-mark">
            <span class="bar-white"></span>
            <span class="bar-green-1"></span>
            <span class="bar-green-2"></span>
        </div>
        <div class="brand-text">
            <h1>Workflow-Driven</h1>
            <p>Event Management System</p>
        </div>
    </div>

    <div class="card">

        <h2>Sign In</h2>

        <?php if ($errorMessage !== ""): ?>
            <div class="error-box"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <form action="auth/login_process.php" method="POST">

            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"></path>
                </svg>
                <input
                    type="text"
                    name="username"
                    placeholder="AdminStaff ID"
                    autocomplete="username"
                    required>
            </div>

            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="11" width="14" height="9" rx="2"></rect>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                </svg>
                <input
                    type="password"
                    name="password"
                    placeholder="password"
                    autocomplete="current-password"
                    required>
            </div>

            <div class="help-box" id="helpBox">Please contact the system administrator for password assistance.</div>

            <button type="submit" class="btn-login">Log In</button>

        </form>

        <a href="#" class="forgot-link" onclick="event.preventDefault(); document.getElementById('helpBox').style.display = 'block';">Forgot password?</a>

    </div>

</main>

<footer>
    <nav class="footer-links">
        <a href="#">Contact</a>
        <a href="#">About</a>
        <a href="#">Assist</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms &amp; Conditions</a>
    </nav>
    <p class="footer-copy">2026 Workflow-Driven Event Management System. All rights reserved.</p>
</footer>

</body>
</html>
