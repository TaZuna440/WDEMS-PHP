<?php

require_once "../../config/session.php";

checkLogin();

if ($_SESSION['role'] !== "admin") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$message = '';
$messageType = '';
$mode = isset($_GET['mode']) && $_GET['mode'] === 'reset' ? 'reset' : 'create';

if (isset($_GET['success'])) {
    if ($_GET['success'] === 'staff_created') {
        $message = 'Staff account created successfully.';
        $messageType = 'success';
    } elseif ($_GET['success'] === 'staff_password_reset') {
        $message = 'Staff password reset successfully.';
        $messageType = 'success';
    }
} elseif (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty_fields':
            $message = 'Please fill in all fields.';
            break;
        case 'invalid_username':
            $message = 'Username must be 3-50 characters long and contain only letters, numbers, or underscores.';
            break;
        case 'weak_password':
            $message = 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character.';
            break;
        case 'password_mismatch':
            $message = 'Passwords do not match.';
            break;
        case 'invalid_contact':
            $message = 'Contact number must be 10 to 15 digits only.';
            break;
        case 'duplicate_username':
            $message = 'That username already exists. Please choose another one.';
            break;
        case 'staff_not_found':
            $message = 'No staff account found with that username.';
            break;
        case 'insert_failed':
            $message = 'Unable to create the staff account right now. Please try again.';
            break;
        case 'update_failed':
            $message = 'Unable to reset the staff password right now. Please try again.';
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
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>

<body>
<div class="bg-shape one"></div>
<div class="bg-shape two"></div>

<main>
    <section class="card" aria-label="Admin staff management form">
        <div class="mode-switch" role="tablist" aria-label="Staff management options">
            <a class="mode-btn <?= $mode === 'create' ? 'active' : '' ?>" href="../../public/dashboard/admin.php?mode=create">Create Staff</a>
            <a class="mode-btn <?= $mode === 'reset' ? 'active' : '' ?>" href="../../public/dashboard/admin.php?mode=reset">Reset Password</a>
        </div>

        <h2><?= $mode === 'reset' ? 'Reset Staff Password' : 'Create Staff' ?></h2>

        <?php if ($message !== ''): ?>
            <div class="message <?= htmlspecialchars($messageType); ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($mode === 'reset'): ?>
            <form action="../../auth/reset_staff_password.php" method="POST">
                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input type="text" id="staff_username" name="staff_username" placeholder="Staff Username" required>
                </div>

                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="reset_password" name="reset_password" placeholder="New Password" required>
                </div>

                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="reset_confirm_password" name="reset_confirm_password" placeholder="Confirm Password" required>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="show_reset_passwords" onclick="toggleResetPasswordVisibility()">
                    <label for="show_reset_passwords">Show passwords</label>
                </div>

                <span class="helper-text">Use a strong password with uppercase, lowercase, number, and special character.</span>

                <button class="btn-login" type="submit">Reset Staff Password</button>
            </form>
        <?php else: ?>
            <form action="../../auth/create_staff.php" method="POST">
                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input type="text" id="username" name="username" placeholder="Staff Username" required>
                </div>

                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="password" name="password" placeholder="Staff Password" required>
                </div>

                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                </div>

                <div class="field">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.5v-2a4 4 0 0 0-4-4h-5"></path>
                        <path d="M16 8.5a4 4 0 0 0-4-4"></path>
                        <path d="M2 16.5v-2a4 4 0 0 1 4-4h5"></path>
                        <path d="M8 8.5a4 4 0 0 1 4-4"></path>
                        <path d="M12 18.5v-3"></path>
                        <path d="M12 15.5h.01"></path>
                    </svg>
                    <input type="tel" id="contact" name="contact" required maxlength="15" minlength="10" inputmode="numeric" pattern="[0-9]{10,15}" placeholder="Contact Number" title="Enter 10 to 15 digits only">
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="show_passwords" onclick="togglePasswordVisibility()">
                    <label for="show_passwords">Show passwords</label>
                </div>

                <span class="helper-text">Use a strong password with uppercase, lowercase, number, and special character.</span>

                <button class="btn-login" type="submit">Create Staff</button>
            </form>
        <?php endif; ?>

        <button class="btn-logout" type="button" onclick="location.href='../../auth/logout.php'">Logout</button>
    </section>
</main>

<script>
function togglePasswordVisibility() {
    const show = document.getElementById('show_passwords').checked;
    document.getElementById('password').type = show ? 'text' : 'password';
    document.getElementById('confirm_password').type = show ? 'text' : 'password';
}

function toggleResetPasswordVisibility() {
    const show = document.getElementById('show_reset_passwords').checked;
    document.getElementById('reset_password').type = show ? 'text' : 'password';
    document.getElementById('reset_confirm_password').type = show ? 'text' : 'password';
}
</script>

</body>
</html>
