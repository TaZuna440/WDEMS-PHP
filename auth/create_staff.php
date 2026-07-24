<?php
require_once "../config/connect.php";
require_once "../config/session.php";
require_once "validate.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php");
    exit();
}

checkLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');
$contact = trim($_POST['contact'] ?? '');

if ($username === '' || $password === '' || $confirmPassword === '' || $contact === '') {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=empty_fields");
    exit();
}

if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=invalid_username");
    exit();
}

if ($password !== $confirmPassword) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=password_mismatch");
    exit();
}

if (!isStrongPassword($password)) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=weak_password");
    exit();
}

$contact = preg_replace('/\D/', '', $contact);

if (!preg_match('/^\d{10,15}$/', $contact)) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=invalid_contact");
    exit();
}

$adminId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($adminId <= 0) {
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=invalid_admin");
    exit();
}

$stmt = $conn->prepare("SELECT staff_id FROM staff_info WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=duplicate_username");
    exit();
}

$stmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$insertStmt = $conn->prepare("INSERT INTO staff_info (admin_id, username, password_hash, contact) VALUES (?, ?, ?, ?)");
$insertStmt->bind_param("isss", $adminId, $username, $hashedPassword, $contact);

if ($insertStmt->execute()) {
    $insertStmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?success=staff_created");
    exit();
}

if ($insertStmt->errno === 1062) {
    $insertStmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=duplicate_username");
    exit();
}

$insertStmt->close();
header("Location: " . BASE_URL . "/public/dashboard/admin.php?error=insert_failed");
exit();
?>
