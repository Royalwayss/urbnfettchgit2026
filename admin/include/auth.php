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
    // Use an absolute URL (via BASEURL from db.php), not a relative one -
    // a relative "login.php" would resolve wrongly when this is included
    // from admin/ajax/*.php (it would point at admin/ajax/login.php).
    header('Location: ' . BASEURL . 'admin/login.php');
    exit;
}
