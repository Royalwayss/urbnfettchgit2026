<?php
/**
 * auth.php
 * Include at the very top of every protected admin page (before any output).
 * Starts the session, loads the DB connection, and bounces to login.php
 * if the visitor isn't logged in.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

if (empty($_SESSION['admin_id'])) {
    // Absolute URL (via BASEURL) so this still points to the right place
    // when included from admin/ajax/*.php, not just admin/*.php.
    // JS redirect instead of header('Location: ...') so it works even if
    // some other included file has already printed a stray character.
    echo '<script>window.location.href="' . BASEURL . 'admin/login.php";</script>';
    exit;
}