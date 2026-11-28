<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('ngo');

$stmt = $conn->prepare(
    "SELECT * FROM campaigns WHERE ngo_id = ? ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$campaigns = $stmt->fetchAll();

$total = count($campaigns);
$total_collected = 0;
$active = 0;
foreach ($campaigns as $c) {
    $total_collected += (float)$c['collected_amount'];
    if ($c['status'] === 'active') $active++;
}

function fmtBDT(float $a): string { return '৳ ' . number_format($a, 0); }
function campaignBadge(string $s): string {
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
<title>NGO Campaigns | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-ngo.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Fundraising Campaigns</strong></div>
<div>
<span class="status status-success">Verified NGO</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<div class="section-heading">
<div><h2>My Campaigns</h2><p>Manage your public fundraising campaigns.</p></div>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#campaignModal">+ Create Campaign</button>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Campaign action successful!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Campaigns</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= fmtBDT($total_collected) ?></h3><p>Total Collected</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $active ?></h3><p>Active Campaigns</p></div></div>
</div>

<?php if (empty($campaigns)): ?>
<div class="custom-card text-center py-5">
<i class="bi bi-megaphone display-4 text-muted"></i>
<p class="mt-3 mb-3">You haven't created any campaigns yet.</p>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#campaignModal">Create Your First Campaign</button>
</div>
<?php else: ?>
<div class="row g-4">
<?php foreach ($campaigns as $c):
    $pct = $c['target_amount'] > 0 ? round(((float)$c['collected_amount'] / (float)$c['target_amount']) * 100) : 0;
    $pct = min($pct, 100);
?>
<div class="col-md-6">
<div class="custom-card">
<div class="d-flex justify-content-between align-items-start mb-2">
<h5 class="mb-0"><?= e($c['title']) ?></h5>
<?= campaignBadge($c['status']) ?>
</div>
<p class="text-muted small mb-2"><?= e($c['location'] ?: 'Location not specified') ?></p>
<p class="mb-2"><?= e($c['description']) ?></p>

<p class="mb-1"><strong>Target:</strong> <?= fmtBDT((float)$c['target_amount']) ?></p>
<p class="mb-1"><strong>Collected:</strong> <?= fmtBDT((float)$c['collected_amount']) ?> (<?= $pct ?>%)</p>

<div class="progress mt-2 mb-3" style="height: 10px;">
<div class="progress-bar" style="width: <?= $pct ?>%"></div>
</div>

<?php if ($c['end_date']): ?>
<p class="small text-muted mb-0"><i class="bi bi-calendar"></i> Ends: <?= date('d M Y', strtotime($c['end_date'])) ?></p>
<?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</main>
</div>

<!-- Create Campaign Modal -->
<div class="modal fade" id="campaignModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="php/create-campaign.php">
<div class="modal-header">
<h5>Create Fundraising Campaign</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Campaign Title</label>
<input type="text" name="title" class="form-control" placeholder="e.g. Emergency Flood Relief" required maxlength="150">
</div>
<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3" placeholder="Describe the campaign..." required></textarea>
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Target Amount (BDT)</label>
<input type="number" name="target_amount" class="form-control" min="100" step="1" placeholder="e.g. 200000" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">End Date (optional)</label>
<input type="date" name="end_date" class="form-control" min="<?= date('Y-m-d') ?>">
</div>
</div>
<div class="mb-3">
<label class="form-label">Location (optional)</label>
<input type="text" name="location" class="form-control" placeholder="e.g. Sylhet, Bangladesh" maxlength="150">
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-green">Create Campaign</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>