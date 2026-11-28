<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

// Platform stats
$stats = [];

$stats['total_users']  = (int)$conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['total_ngos']   = (int)$conn->query("SELECT COUNT(*) FROM users WHERE role='ngo' AND status='active'")->fetchColumn();
$stats['pending_ngos'] = (int)$conn->query("SELECT COUNT(*) FROM users WHERE role='ngo' AND status='pending'")->fetchColumn();
$stats['total_requests'] = (int)$conn->query("SELECT COUNT(*) FROM help_requests")->fetchColumn();
$stats['pending_requests'] = (int)$conn->query("SELECT COUNT(*) FROM help_requests WHERE status='pending'")->fetchColumn();
$stats['total_campaigns'] = (int)$conn->query("SELECT COUNT(*) FROM campaigns")->fetchColumn();
$stats['total_raised'] = (float)$conn->query("SELECT COALESCE(SUM(collected_amount),0) FROM campaigns")->fetchColumn();
$stats['total_volunteers'] = (int)$conn->query("SELECT COUNT(*) FROM users WHERE role='volunteer'")->fetchColumn();

// Recent registrations
$recent = $conn->query(
    "SELECT id, full_name, role, status, created_at FROM users
     ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

function roleName(string $r): string {
    return [
        'admin'=>'Admin','ngo'=>'NGO','organizer'=>'Organizer',
        'volunteer'=>'Volunteer','help_seeker'=>'Help Seeker'
    ][$r] ?? ucfirst($r);
}
function userStatusBadge(string $s): string {
    $m = ['active'=>['Active','status-success'],
          'pending'=>['Pending','status-pending'],
          'blocked'=>['Blocked','status-danger']];
    [$l,$c] = $m[$s] ?? [$s,'status-pending'];
    return "<span class='status $c'>$l</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>System Administration</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>System Overview</h2>
<p class="text-muted-custom">Live platform statistics.</p>

<div class="row g-3 my-3">
<div class="col-6 col-lg-3"><div class="stat-card"><h3><?= number_format($stats['total_users']) ?></h3><p>Total Users</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><h3><?= number_format($stats['total_ngos']) ?></h3><p>Active NGOs</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><h3><?= number_format($stats['total_requests']) ?></h3><p>Help Requests</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><h3><?= number_format($stats['total_campaigns']) ?></h3><p>Campaigns</p></div></div>
</div>

<div class="row g-4">
<div class="col-lg-7">
<div class="table-card">
<h5>Recent User Registrations</h5>
<?php if (empty($recent)): ?>
<p class="text-muted mt-3 mb-0">No users yet.</p>
<?php else: ?>
<table class="table mt-3">
<thead><tr><th>Name</th><th>Role</th><th>Date</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($recent as $u): ?>
<tr>
<td><?= e($u['full_name']) ?></td>
<td><?= roleName($u['role']) ?></td>
<td><?= date('d M', strtotime($u['created_at'])) ?></td>
<td><?= userStatusBadge($u['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
<div class="col-lg-5">
<div class="custom-card">
<h5>Quick Stats</h5>
<div class="border-bottom py-3">Pending NGO Approvals <span class="badge bg-warning text-dark float-end"><?= $stats['pending_ngos'] ?></span></div>
<div class="border-bottom py-3">Pending Help Requests <span class="badge bg-warning text-dark float-end"><?= $stats['pending_requests'] ?></span></div>
<div class="border-bottom py-3">Active Volunteers <span class="badge bg-success float-end"><?= $stats['total_volunteers'] ?></span></div>
<div class="py-3">Campaign Funds Raised <span class="badge bg-success float-end">৳<?= number_format($stats['total_raised'], 0) ?></span></div>
<a href="admin-ngos.php" class="btn btn-green w-100 mt-3">Review Pending NGOs</a>
</div>
</div>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>