<?php
// ============================================================
// This checks if a password is "strong enough" based on
// the Login Module Guidelines (Section 4 - Password Guidelines).
//
// IMPORTANT: Admin accounts are EXEMPT from this rule, so a
// password like "admin123" is allowed for admins.
// Staff accounts MUST pass this check whenever a staff password
// is created or changed.
//
// This file isn't used during login itself (login only checks if
// the password is correct). Use this function in whatever page you
// build later for creating/editing staff accounts.
// ============================================================

function isStrongPassword($password)
{
    // Must be at least 8 characters long
    if (strlen($password) < 8) {
        return false;
    }

    // Must have at least one uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }

    // Must have at least one lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }

    // Must have at least one number
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }

    // Must have at least one special character
    if (!preg_match('/[\W_]/', $password)) {
        return false;
    }

    return true;
}
?>
