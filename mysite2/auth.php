<?php
session_start();

function require_login(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: log.php');
        exit;
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['role_id'] ?? '') !== $role) {
        http_response_code(403);
        echo '<h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη λειτουργία.</p>';
        exit;
    }
}
