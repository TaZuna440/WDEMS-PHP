<?php
require_once "../config/connect.php";
require_once "../config/session.php";
require_once "validate.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php");
    exit();
}

checkLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "staff") {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

$currentPassword = trim($_POST['current_password'] ?? '');
$newPassword = trim($_POST['new_password'] ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');

if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=empty_fields");
    exit();
}

if ($newPassword !== $confirmPassword) {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=password_mismatch");
    exit();
}

if (!isStrongPassword($newPassword)) {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=weak_password");
    exit();
}

$staffId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($staffId <= 0) {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=invalid_staff");
    exit();
}

$stmt = $conn->prepare("SELECT password_hash FROM staff_info WHERE staff_id = ?");
$stmt->bind_param("i", $staffId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=account_not_found");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

if (!password_verify($currentPassword, $user['password_hash'])) {
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=current_password_invalid");
    exit();
}

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$updateStmt = $conn->prepare("UPDATE staff_info SET password_hash = ? WHERE staff_id = ?");
$updateStmt->bind_param("si", $hashedPassword, $staffId);

if ($updateStmt->execute()) {
    $updateStmt->close();
    header("Location: " . BASE_URL . "/public/dashboard/staff.php?success=password_reset");
    exit();
}

$updateStmt->close();
header("Location: " . BASE_URL . "/public/dashboard/staff.php?error=update_failed");
exit();
?>
