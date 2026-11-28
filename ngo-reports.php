<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('ngo');

$uid = (int)$_SESSION['user_id'];

// ============================================
// REAL STATS FROM DATABASE
// ============================================

// 1. Total Collected (fund_transactions where type='added')
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(amount), 0) FROM fund_transactions
     WHERE user_id = ? AND type = 'added'"
);
$stmt->execute([$uid]);
$total_collected = (float)$stmt->fetchColumn();

// 2. Total Used (fund_transactions where type='used')
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(amount), 0) FROM fund_transactions
     WHERE user_id = ? AND type = 'used'"
);
$stmt->execute([$uid]);
$total_used = (float)$stmt->fetchColumn();

// 3. Resources Distributed
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(quantity), 0) FROM resources
     WHERE provider_id = ? AND status = 'distributed'"
);
$stmt->execute([$uid]);
$resources_distributed = (float)$stmt->fetchColumn();

// 4. People Assisted (accepted + in_progress + completed)
$stmt = $conn->prepare(
    "SELECT COALESCE(SUM(people_affected), 0) FROM help_requests
     WHERE assigned_to = ? AND status IN ('accepted', 'in_progress', 'completed')"
);
$stmt->execute([$uid]);
$people_assisted = (int)$stmt->fetchColumn();

// 5. Total Volunteers (approved under this NGO)
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM users
     WHERE role = 'volunteer' AND ngo_id = ? AND ngo_approved = 1 AND status = 'active'"
);
$stmt->execute([$uid]);
$total_volunteers = (int)$stmt->fetchColumn();

// 6. Campaigns count
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM campaigns WHERE ngo_id = ?"
);
$stmt->execute([$uid]);
$total_campaigns = (int)$stmt->fetchColumn();

// 7. Active Campaigns
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM campaigns WHERE ngo_id = ? AND status = 'active'"
);
$stmt->execute([$uid]);
$active_campaigns = (int)$stmt->fetchColumn();

// 8. Total Resources count
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM resources WHERE provider_id = ?"
);
$stmt->execute([$uid]);
$total_resources = (int)$stmt->fetchColumn();

// 9. Total Help Requests (assigned to this NGO)
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM help_requests WHERE assigned_to = ?"
);
$stmt->execute([$uid]);
$total_requests = (int)$stmt->fetchColumn();

// 10. Total Donations received (campaign donations)
$stmt = $conn->prepare(
    "SELECT COUNT(*), COALESCE(SUM(d.amount), 0)
     FROM donations d
     JOIN campaigns c ON d.campaign_id = c.id
     WHERE c.ngo_id = ?"
);
$stmt->execute([$uid]);
$donation_row = $stmt->fetch();
$total_donations = (int)$donation_row['COUNT(*)'];
$donation_amount = (float)$donation_row['COALESCE(SUM(d.amount), 0)'];

// Recent fund transactions (last 5)
$stmt = $conn->prepare(
    "SELECT * FROM fund_transactions
     WHERE user_id = ?
     ORDER BY transaction_date DESC, id DESC LIMIT 5"
);
$stmt->execute([$uid]);
$recent_transactions = $stmt->fetchAll();

// Recent donations
$stmt = $conn->prepare(
    "SELECT d.*, c.title AS campaign_title, u.full_name AS donor_user
     FROM donations d
     JOIN campaigns c ON d.campaign_id = c.id
     LEFT JOIN users u ON d.donor_id = u.id
     WHERE c.ngo_id = ?
     ORDER BY d.created_at DESC LIMIT 5"
);
$stmt->execute([$uid]);
$recent_donations = $stmt->fetchAll();

function fmtBDT(float $a): string { return '৳ ' . number_format($a, 0); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>NGO Reports | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-ngo.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>NGO Reports</strong></div>
<div>
<span class="status status-success">Verified NGO</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Reports & Analytics</h2>
<p>Real-time overview of your relief operations.</p>

<!-- ============================================
     4 MAIN STATS — REAL DATA
     ============================================ -->
<div class="row g-3 my-3">
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= fmtBDT($total_collected) ?></h3>
<p>Total Collected</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= number_format($resources_distributed, 0) ?></h3>
<p>Resources Distributed</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= $people_assisted ?></h3>
<p>People Assisted</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= $total_volunteers ?></h3>
<p>Approved Volunteers</p>
</div>
</div>
</div>

<!-- ============================================
     DETAILED BREAKDOWN
     ============================================ -->
<div class="row g-3 mb-4">
<div class="col-md-3">
<div class="custom-card text-center">
<i class="bi bi-megaphone display-5 text-success"></i>
<h4 class="mt-2"><?= $total_campaigns ?></h4>
<p class="text-muted mb-0">Total Campaigns</p>
<small class="text-success"><?= $active_campaigns ?> active</small>
</div>
</div>
<div class="col-md-3">
<div class="custom-card text-center">
<i class="bi bi-box-seam display-5 text-success"></i>
<h4 class="mt-2"><?= $total_resources ?></h4>
<p class="text-muted mb-0">Total Resources</p>
<small class="text-success"><?= $resources_distributed ?> distributed</small>
</div>
</div>
<div class="col-md-3">
<div class="custom-card text-center">
<i class="bi bi-inbox display-5 text-success"></i>
<h4 class="mt-2"><?= $total_requests ?></h4>
<p class="text-muted mb-0">Help Requests</p>
<small class="text-success"><?= $people_assisted ?> people helped</small>
</div>
</div>
<div class="col-md-3">
<div class="custom-card text-center">
<i class="bi bi-cash-stack display-5 text-success"></i>
<h4 class="mt-2"><?= fmtBDT($total_used) ?></h4>
<p class="text-muted mb-0">Funds Used</p>
<small class="text-success"><?= fmtBDT($total_collected - $total_used) ?> available</small>
</div>
</div>
</div>

<!-- ============================================
     RECENT TRANSACTIONS
     ============================================ -->
<div class="row g-4">
<div class="col-lg-6">
<div class="table-card">
<h5>Recent Fund Transactions</h5>

<?php if (empty($recent_transactions)): ?>
<div class="text-center py-4">
<p class="text-muted mb-0">No transactions yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Date</th><th>Source</th><th>Type</th><th>Amount</th></tr>
</thead>
<tbody>
<?php foreach ($recent_transactions as $t): ?>
<tr>
<td><?= date('d M', strtotime($t['transaction_date'])) ?></td>
<td><?= e($t['source']) ?></td>
<td>
<?php if ($t['type'] === 'added'): ?>
<span class="status status-success">Added</span>
<?php else: ?>
<span class="status status-danger">Used</span>
<?php endif; ?>
</td>
<td class="<?= $t['type'] === 'added' ? 'text-success' : 'text-danger' ?>">
<strong><?= $t['type'] === 'added' ? '+' : '−' ?><?= fmtBDT((float)$t['amount']) ?></strong>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>

<div class="col-lg-6">
<div class="table-card">
<h5>Recent Donations (<?= $total_donations ?>)</h5>

<?php if (empty($recent_donations)): ?>
<div class="text-center py-4">
<p class="text-muted mb-0">No donations received yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Donor</th><th>Campaign</th><th>Amount</th><th>Date</th></tr>
</thead>
<tbody>
<?php foreach ($recent_donations as $d): ?>
<tr>
<td><?= e($d['donor_user'] ?: $d['donor_name'] ?: 'Anonymous') ?></td>
<td><?= e($d['campaign_title']) ?></td>
<td class="text-success"><strong>+<?= fmtBDT((float)$d['amount']) ?></strong></td>
<td><?= date('d M', strtotime($d['created_at'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
</div>

<!-- ============================================
     DOWNLOAD REPORT (placeholder)
     ============================================ -->
<div class="custom-card mt-4">
<h5>Export Report</h5>
<p class="text-muted mb-3">Download a summary of your NGO's performance.</p>
<div class="d-flex gap-2 flex-wrap">
<button class="btn btn-green" onclick="window.print()">
<i class="bi bi-printer"></i> Print This Page
</button>
<a href="ngo-funds.php" class="btn btn-outline-green">
<i class="bi bi-wallet2"></i> View Full Fund Details
</a>
<a href="ngo-resources.php" class="btn btn-outline-green">
<i class="bi bi-box-seam"></i> View All Resources
</a>
</div>
<small class="text-muted d-block mt-2">
💡 <strong>Tip:</strong> "Print This Page" → Save as PDF for a full report.
</small>
</div>

</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>