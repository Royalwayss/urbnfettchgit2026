<?php
require_once __DIR__ . '/include/auth.php';

$activePage = 'dashboard';

// ---- Contact counts ----
$contactTotal  = (int) $conn->query("SELECT COUNT(*) AS c FROM contact_messages")->fetch_assoc()['c'];
$contactSeen   = (int) $conn->query("SELECT COUNT(*) AS c FROM contact_messages WHERE is_seen = 1")->fetch_assoc()['c'];
$contactUnseen = (int) $conn->query("SELECT COUNT(*) AS c FROM contact_messages WHERE is_seen = 0")->fetch_assoc()['c'];

// ---- Career counts ----
$careerTotal  = (int) $conn->query("SELECT COUNT(*) AS c FROM career_applications")->fetch_assoc()['c'];
$careerSeen   = (int) $conn->query("SELECT COUNT(*) AS c FROM career_applications WHERE is_seen = 1")->fetch_assoc()['c'];
$careerUnseen = (int) $conn->query("SELECT COUNT(*) AS c FROM career_applications WHERE is_seen = 0")->fetch_assoc()['c'];

include __DIR__ . '/include/header.php';
?>

<div class="admin-topbar">
    <h2 class="m-0" style="font-size:22px; font-weight:700; color:#232323;">Dashboard</h2>
    <span class="text-muted small">Logged in as <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
</div>

<h5 class="mb-3" style="font-weight:700; color:#232323;">Contact Messages</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <h3><?php echo $contactTotal; ?></h3>
            <p>Total Messages</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#dc3545;">
            <h3><?php echo $contactUnseen; ?></h3>
            <p>Unseen</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#2ebb79;">
            <h3><?php echo $contactSeen; ?></h3>
            <p>Seen</p>
        </div>
    </div>
</div>

<h5 class="mb-3" style="font-weight:700; color:#232323;">Career Applications</h5>
<div class="row g-3">
    <div class="col-md-4">
        <div class="stat-card">
            <h3><?php echo $careerTotal; ?></h3>
            <p>Total Applications</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#dc3545;">
            <h3><?php echo $careerUnseen; ?></h3>
            <p>Unseen</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#2ebb79;">
            <h3><?php echo $careerSeen; ?></h3>
            <p>Seen</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/include/footer.php'; ?>
