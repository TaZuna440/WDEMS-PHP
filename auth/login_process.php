<?php
// ============================================================
// This file runs when the user clicks "Login".
// It checks their username and password, then either lets them
// in (and sends them to the right dashboard) or sends them back
// to the login page with an error message.
// ============================================================

require_once "../config/connect.php";
require_once "../config/session.php";

// Only allow this file to run if the login form was actually submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Step 1: Make sure both fields were filled in
if ($username === '' || $password === '') {
    header("Location: " . BASE_URL . "/index.php?error=empty");
    exit();
}

// Step 2: Simple lockout after too many wrong attempts.
// We keep the counter in the session, but we store it by username instead
// of using one shared counter for the whole browser session.
// This makes it easy to upgrade later to a database table with fields like
// failed_attempts and locked_until.
$attemptsKey = 'login_attempts_' . $username;

if (!isset($_SESSION[$attemptsKey])) {
    $_SESSION[$attemptsKey] = 0;
}

if ($_SESSION[$attemptsKey] >= 5) {
    header("Location: " . BASE_URL . "/index.php?error=locked");
    exit();
}

$user = null;
$role = null;

// Step 3: Look for this username in the admin_info table first
$stmt = $conn->prepare("SELECT admin_id AS id, username, password_hash FROM admin_info WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $role = "admin";
}
$stmt->close();

// Step 4: If it wasn't an admin, look in the staff_info table instead
if (!$user) {
    $stmt = $conn->prepare("SELECT staff_id AS id, username, password_hash FROM staff_info WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $role = "staff";
    }
    $stmt->close();
}

// Step 5: Check the password.
// password_verify() checks the typed password against the saved hash.
// Note: password STRENGTH rules (uppercase, numbers, etc.) only apply when a
// password is first created for a staff account - not here during login.
if ($user && password_verify($password, $user['password_hash'])) {

    // Correct login - reset the failed attempt counter for this username
    $_SESSION[$attemptsKey] = 0;

    // Get a fresh session ID so old session data can't be reused (good security habit)
    session_regenerate_id(true);

    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $role;

    // Send the user to the dashboard that matches their role
    if ($role === "admin") {
        header("Location: " . BASE_URL . "/public/dashboard/admin.php");
    } else {
        header("Location: " . BASE_URL . "/public/dashboard/staff.php");
    }
    exit();

} else {
    // Wrong username or password.
    // On purpose, we don't say WHICH one was wrong - this matches the guidelines.
    $_SESSION[$attemptsKey]++;
    header("Location: " . BASE_URL . "/index.php?error=invalid");
    exit();
}
?>
