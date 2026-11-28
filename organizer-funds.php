<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('organizer');

// Load transactions
$stmt = $conn->prepare(
    "SELECT * FROM fund_transactions
     WHERE user_id = ?
     ORDER BY transaction_date DESC, id DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$transactions = $stmt->fetchAll();

// Calculate totals
$total_added = 0;
$total_used = 0;
foreach ($transactions as $t) {
    if ($t['type'] === 'added') $total_added += (float)$t['amount'];
    if ($t['type'] === 'used')  $total_used  += (float)$t['amount'];
}
$available = $total_added - $total_used;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Organizer Funds | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-organizer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Fund Management</strong></div>
<div>
<span class="status status-success">Organizer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Fund Overview</h2>
<p>Manage and update your relief fund information.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Fund transaction recorded successfully!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= formatBDT($available) ?></h3><p>Available Funds</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= formatBDT($total_added) ?></h3><p>Total Managed Funds</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= formatBDT($total_used) ?></h3><p>Funds Used</p></div></div>
</div>

<div class="custom-card mb-4">
<h5>Record Fund Transaction</h5>
<form method="POST" action="php/add-fund-transaction.php" class="row g-3">
<div class="col-md-6">
<label class="form-label">Fund Source</label>
<input type="text" name="source" class="form-control" placeholder="e.g. Personal contribution, Donation" required maxlength="150">
</div>
<div class="col-md-6">
<label class="form-label">Amount (BDT)</label>
<input type="number" name="amount" class="form-control" min="1" step="0.01" placeholder="Enter amount" required>
</div>
<div class="col-md-6">
<label class="form-label">Transaction Type</label>
<select name="type" class="form-select" required>
<option value="added">Fund Added</option>
<option value="used">Fund Used</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Date</label>
<input type="date" name="transaction_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
</div>
<div class="col-md-6">
<label class="form-label">Category (optional)</label>
<select name="category" class="form-select">
<option value="">-- None --</option>
<option>Food Distribution</option>
<option>Medicine</option>
<option>Transportation</option>
<option>Shelter</option>
<option>Logistics</option>
<option>Other</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Description (optional)</label>
<input type="text" name="description" class="form-control" placeholder="Brief details">
</div>
<div class="col-12">
<button type="submit" class="btn btn-green">Save Fund Record</button>
</div>
</form>
</div>

<div class="table-card">
<h5>Fund History</h5>

<?php if (empty($transactions)): ?>
<div class="text-center py-5">
<i class="bi bi-wallet2 display-4 text-muted"></i>
<p class="mt-3 mb-0">No transactions recorded yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Date</th><th>Source</th><th>Category</th><th>Type</th><th>Amount</th><th>Description</th></tr>
</thead>
<tbody>
<?php foreach ($transactions as $t): ?>
<tr>
<td><?= date('d M Y', strtotime($t['transaction_date'])) ?></td>
<td><?= e($t['source']) ?></td>
<td><?= $t['category'] ? e($t['category']) : '<span class="text-muted">—</span>' ?></td>
<td>
<?php if ($t['type'] === 'added'): ?>
<span class="status status-success">Added</span>
<?php else: ?>
<span class="status status-danger">Used</span>
<?php endif; ?>
</td>
<td class="<?= $t['type'] === 'added' ? 'text-success' : 'text-danger' ?>">
<strong><?= $t['type'] === 'added' ? '+' : '−' ?><?= formatBDT((float)$t['amount']) ?></strong>
</td>
<td><?= $t['description'] ? e($t['description']) : '<span class="text-muted">—</span>' ?></td>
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