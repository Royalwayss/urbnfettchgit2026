<?php
/**
 * header.php (admin)
 * Expects $activePage to be set by the including page: 'dashboard' | 'contact' | 'career'
 */
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - URBNFETTCH</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background-color: #f4f6f9;
        font-family: "Inter", Arial, sans-serif;
    }
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 230px;
        background-color: #1f2937;
        padding-top: 20px;
    }
    .admin-sidebar .brand {
        color: #ffffff;
        font-weight: 700;
        font-size: 18px;
        padding: 16px 24px 24px 24px;
        display: block;
    }
    .admin-sidebar .brand-logo-box {
        background-color: #ffffff;
        border-radius: 6px;
        padding: 10px 14px;
        display: inline-block;
    }
    .admin-sidebar a.nav-link {
        color: #cbd5e1;
        padding: 12px 24px;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .admin-sidebar a.nav-link i {
        font-size: 17px;
    }
    .admin-sidebar a.nav-link:hover {
        background-color: #273347;
        color: #ffffff;
    }
    .admin-sidebar a.nav-link.active {
        background-color: #f5821f;
        color: #ffffff;
    }
    .admin-content {
        margin-left: 230px;
        padding: 28px 32px;
    }
    .admin-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .admin-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        padding: 24px;
    }
    .stat-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        padding: 24px;
        border-left: 4px solid #f5821f;
    }
    .stat-card h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #232323;
    }
    .stat-card p {
        margin: 0;
        color: #717580;
        font-size: 14px;
    }
    .btn-view {
        font-size: 13px;
        font-weight: 600;
        padding: 5px 14px;
        border: none;
        border-radius: 4px;
        color: #ffffff;
    }
    .btn-view.unseen {
        background-color: #dc3545;
    }
    .btn-view.seen {
        background-color: #2ebb79;
    }
    table.admin-table th {
        font-size: 13px;
        text-transform: uppercase;
        color: #717580;
        border-bottom: 2px solid #eaeaeb;
    }
    table.admin-table td {
        vertical-align: middle;
        font-size: 14.5px;
    }
    @media (max-width: 991px) {
        .admin-sidebar {
            width: 70px;
        }
        .admin-sidebar .brand,
        .admin-sidebar a.nav-link span {
            display: none;
        }
        .admin-content {
            margin-left: 70px;
        }
    }
</style>
</head>
<body>

<div class="admin-sidebar">
    <a href="index.php" class="brand">
        <span class="brand-logo-box">
            <img src="../assets/images/urban/logo.png" alt="URBNFETTCH" style="height:32px; width:auto; display:block;">
        </span>
    </a>
    <nav class="nav flex-column">
        <a href="index.php" class="nav-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
        <a href="contact.php" class="nav-link <?php echo $activePage === 'contact' ? 'active' : ''; ?>">
            <i class="bi bi-envelope"></i> <span>Contact</span>
        </a>
        <a href="career.php" class="nav-link <?php echo $activePage === 'career' ? 'active' : ''; ?>">
            <i class="bi bi-briefcase"></i> <span>Career</span>
        </a>
        <a href="settings.php" class="nav-link <?php echo $activePage === 'settings' ? 'active' : ''; ?>">
            <i class="bi bi-gear"></i> <span>Settings</span>
        </a>
        <a href="logout.php" class="nav-link">
            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
        </a>
    </nav>
</div>

<div class="admin-content">
