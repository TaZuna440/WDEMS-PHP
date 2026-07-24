<?php
require_once "../config/connect.php";
require_once "../config/session.php";
require_once "validate.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset");
    exit();
}

checkLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$username = trim($_POST['staff_username'] ?? '');
$password = trim($_POST['reset_password'] ?? '');
$confirmPassword = trim($_POST['reset_confirm_password'] ?? '');

if ($username === '' || $password === '' || $confirmPassword === '') {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=empty_fields");
    exit();
}

if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=invalid_username");
    exit();
}

if ($password !== $confirmPassword) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=password_mismatch");
    exit();
}

if (!isStrongPassword($password)) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=weak_password");
    exit();
}

$stmt = $conn->prepare("SELECT staff_id FROM staff_info WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows !== 1) {
    $stmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=staff_not_found");
    exit();
}

$stmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$updateStmt = $conn->prepare("UPDATE staff_info SET password_hash = ? WHERE username = ?");
$updateStmt->bind_param("ss", $hashedPassword, $username);

if ($updateStmt->execute()) {
    $updateStmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&success=staff_password_reset");
    exit();
}

$updateStmt->close();
header("Location: " . BASE_URL . "/public/dashboard/admin.php?mode=reset&error=update_failed");
exit();
?>
