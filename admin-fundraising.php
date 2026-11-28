<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

// Fund data
$stmt = $conn->query(
    "SELECT
       u.id, u.full_name, u.role,
       COALESCE(SUM(CASE WHEN ft.type='added' THEN ft.amount ELSE 0 END),0) AS total_added,
       COALESCE(SUM(CASE WHEN ft.type='used'  THEN ft.amount ELSE 0 END),0) AS total_used
     FROM users u
     LEFT JOIN fund_transactions ft ON ft.user_id = u.id
     WHERE u.role IN ('ngo','organizer')
     GROUP BY u.id, u.full_name, u.role
     HAVING total_added > 0 OR total_used > 0
     ORDER BY total_added DESC"
);
$funds = $stmt->fetchAll();

$platform_added = 0;
$platform_used = 0;
foreach ($funds as $f) {
    $platform_added += (float)$f['total_added'];
    $platform_used  += (float)$f['total_used'];
}

// Campaigns
$stmt2 = $conn->query(
    "SELECT c.*, u.full_name AS ngo_name
     FROM campaigns c
     JOIN users u ON c.ngo_id = u.id
     ORDER BY c.created_at DESC"
);
$campaigns = $stmt2->fetchAll();

$total_campaigns = count($campaigns);
$active_campaigns = 0;
$total_raised = 0;
foreach ($campaigns as $c) {
    if ($c['status'] === 'active') $active_campaigns++;
    $total_raised += (float)$c['collected_amount'];
}

function fmtBDT(float $a): string { return '৳ ' . number_format($a, 0); }
function campaignBadgeAdmin(string $s): string {
    $map = [
        'active'    => ['Active',    'status-success'],
        'completed' => ['Completed', 'status-success'],
        'draft'     => ['Draft',     'status-pending'],
        'cancelled' => ['Cancelled', 'status-danger'],
    ];
    [$l, $cl] = $map[$s] ?? [$s, 'status-pending'];
    return "<span class='status $cl'>$l</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Fundraising Monitoring | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Fundraising Monitoring</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Fundraising Overview</h2>
<p>Monitor campaigns and fund flow across the platform.</p>

<div class="row g-3 my-3">
<div class="col-md-3"><div class="stat-card"><h3><?= $total_campaigns ?></h3><p>Total Campaigns</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3><?= $active_campaigns ?></h3><p>Active Campaigns</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3><?= fmtBDT($total_raised) ?></h3><p>Campaign Funds Raised</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3><?= fmtBDT($platform_added) ?></h3><p>Total Funds Added</p></div></div>
</div>

<div class="table-card mb-4">
<h5>All Campaigns</h5>
<?php if (empty($campaigns)): ?>
<div class="text-center py-4"><p class="text-muted mb-0">No campaigns yet.</p></div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Campaign</th><th>NGO</th><th>Target</th><th>Collected</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($campaigns as $c):
    $pct = $c['target_amount'] > 0 ? round(((float)$c['collected_amount'] / (float)$c['target_amount']) * 100) : 0;
?>
<tr>
<td><?= e($c['title']) ?></td>
<td><?= e($c['ngo_name']) ?></td>
<td><?= fmtBDT((float)$c['target_amount']) ?></td>
<td><?= fmtBDT((float)$c['collected_amount']) ?> (<?= min($pct,100) ?>%)</td>
<td><?= campaignBadgeAdmin($c['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>

<div class="table-card">
<h5>Fund Summary by Organization</h5>
<?php if (empty($funds)): ?>
<div class="text-center py-4"><p class="text-muted mb-0">No fund transactions yet.</p></div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Organization</th><th>Role</th><th>Collected</th><th>Used</th><th>Available</th></tr>
</thead>
<tbody>
<?php foreach ($funds as $f):
    $avail = (float)$f['total_added'] - (float)$f['total_used'];
?>
<tr>
<td><?= e($f['full_name']) ?></td>
<td><span class="badge bg-secondary"><?= e(ucfirst($f['role'])) ?></span></td>
<td class="text-success"><?= fmtBDT((float)$f['total_added']) ?></td>
<td class="text-danger"><?= fmtBDT((float)$f['total_used']) ?></td>
<td><strong><?= fmtBDT($avail) ?></strong></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>