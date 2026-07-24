<?php

require_once "../../config/session.php";

// Block this page unless the user is logged in
checkLogin();

// Block this page unless the logged-in user is staff
if ($_SESSION['role'] !== "staff") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$message = '';
$messageType = '';

if (isset($_GET['success']) && $_GET['success'] === 'password_reset') {
    $message = 'Password updated successfully.';
    $messageType = 'success';
} elseif (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty_fields':
            $message = 'Please fill in all password fields.';
            break;
        case 'password_mismatch':
            $message = 'New passwords do not match.';
            break;
        case 'weak_password':
            $message = 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character.';
            break;
        case 'current_password_invalid':
            $message = 'Your current password is incorrect.';
            break;
        case 'account_not_found':
            $message = 'Your staff account could not be found.';
            break;
        case 'update_failed':
            $message = 'Unable to update the password right now. Please try again.';
            break;
        default:
            $message = 'Something went wrong. Please try again.';
    }
    $messageType = 'error';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>

<body>
<div class="bg-shape one"></div>
<div class="bg-shape two"></div>

<main>
    <section class="card-staff" aria-label="Staff dashboard">
        <h1>STAFF DASHBOARD</h1>
        <p>WELCOME, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></p>
        <p>ROLE: <strong>Staff</strong></p>

        <?php if ($message !== ''): ?>
            <div class="message <?= htmlspecialchars($messageType); ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="../../auth/reset_password.php" method="POST">
            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <input type="password" id="current_password" name="current_password" placeholder="Current Password" required>
            </div>

            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
            </div>

            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" id="show_passwords" onclick="togglePasswordVisibility()">
                <label for="show_passwords">Show passwords</label>
            </div>

            <span class="helper-text">Use a strong password with uppercase, lowercase, number, and special character.</span>

            <button class="btn-login" type="submit">Reset Password</button>
            <button class="btn-logout" type="button" onclick="location.href='../../auth/logout.php'">LOGOUT</button>
        </form>
    </section>
</main>

<script>
function togglePasswordVisibility() {
    const show = document.getElementById('show_passwords').checked;
    document.getElementById('current_password').type = show ? 'text' : 'password';
    document.getElementById('new_password').type = show ? 'text' : 'password';
    document.getElementById('confirm_password').type = show ? 'text' : 'password';
}
</script>

</body>
</html>
