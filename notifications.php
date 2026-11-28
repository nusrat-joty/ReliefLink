<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('help_seeker');

$stmt = $conn->prepare(
    "SELECT * FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

function notifIcon(string $type): string {
    $icons = [
        'success' => 'bi-check-circle-fill text-success',
        'info'    => 'bi-info-circle text-primary',
        'warning' => 'bi-exclamation-triangle text-warning',
        'error'   => 'bi-x-circle-fill text-danger',
    ];
    return $icons[$type] ?? 'bi-bell text-secondary';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Notifications | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-helpseeker.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Notifications</strong></div>
<div>
<span class="status status-success">Help Seeker</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Recent Notifications</h2>
<p>Updates about your help requests and available assistance.</p>

<?php if (empty($notifications)): ?>
<div class="custom-card text-center py-5">
<i class="bi bi-bell-slash display-4 text-muted"></i>
<p class="mt-3 mb-0">You don't have any notifications yet.</p>
</div>
<?php else: ?>
<?php foreach ($notifications as $n): ?>
<div class="custom-card mb-3">
<div class="d-flex gap-3 align-items-start">
<div class="icon-box">
<i class="bi <?= notifIcon($n['type']) ?>"></i>
</div>
<div class="flex-grow-1">
<div class="d-flex justify-content-between align-items-start">
<h5 class="mb-1"><?= e($n['title']) ?></h5>
<small class="text-muted"><?= date('d M Y', strtotime($n['created_at'])) ?></small>
</div>
<p class="mb-0"><?= e($n['message']) ?></p>
</div>
</div>
</div>
<?php endforeach; ?>
<?php endif; ?>

</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>