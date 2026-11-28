<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('volunteer');

$stmt = $conn->prepare(
    "SELECT va.*, a.title, a.location, a.activity_date, a.status AS activity_status,
            u.full_name AS creator_name
     FROM volunteer_assignments va
     JOIN activities a ON va.activity_id = a.id
     JOIN users u ON a.created_by = u.id
     WHERE va.volunteer_id = ?
     ORDER BY a.activity_date DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$joined = $stmt->fetchAll();

$total = count($joined);
$completed_count = 0;
$total_hours = 0;
foreach ($joined as $j) {
    if ($j['status'] === 'completed') {
        $completed_count++;
        $total_hours += (float)$j['hours_contributed'];
    }
}

function myActBadge(string $s): string {
    $map = [
        'joined'    => ['Upcoming',  'status-pending'],
        'completed' => ['Completed', 'status-success'],
        'cancelled' => ['Cancelled', 'status-danger'],
        'no_show'   => ['No Show',   'status-danger'],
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
<title>My Activities | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-volunteer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>My Activities</strong></div>
<div>
<span class="status status-success">Volunteer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Joined Activities</h2>
<p>Track your assigned and completed relief work.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ <?= $_GET['success'] === 'completed' ? 'Activity marked as completed!' : 'Successfully joined the activity!' ?></div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Joined Activities</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $completed_count ?></h3><p>Completed</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= number_format($total_hours, 0) ?>+</h3><p>Volunteer Hours</p></div></div>
</div>

<div class="table-card">
<h5>Activity History</h5>

<?php if (empty($joined)): ?>
<div class="text-center py-5">
<i class="bi bi-list-check display-4 text-muted"></i>
<p class="mt-3 mb-0">You haven't joined any activities yet.</p>
<a href="volunteer-activities.php" class="btn btn-green mt-3">Browse Activities</a>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Activity</th><th>Organization</th><th>Date</th><th>Location</th><th>Status</th><th>Hours</th><th>Action</th></tr>
</thead>
<tbody>
<?php foreach ($joined as $j): ?>
<tr>
<td><?= e($j['title']) ?></td>
<td><?= e($j['creator_name']) ?></td>
<td><?= date('d M Y', strtotime($j['activity_date'])) ?></td>
<td><?= e($j['location']) ?></td>
<td><?= myActBadge($j['status']) ?></td>
<td><?= number_format((float)$j['hours_contributed'], 0) ?>h</td>
<td>
<?php if ($j['status'] === 'joined' && $j['activity_date'] <= date('Y-m-d')): ?>
<button class="btn btn-sm btn-green" data-bs-toggle="modal" data-bs-target="#completeModal<?= $j['id'] ?>">
Mark Complete
</button>
<?php else: ?>
<span class="text-muted small">—</span>
<?php endif; ?>
</td>
</tr>

<?php if ($j['status'] === 'joined' && $j['activity_date'] <= date('Y-m-d')): ?>
<!-- Complete Modal -->
<div class="modal fade" id="completeModal<?= $j['id'] ?>">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="php/complete-activity.php">
<input type="hidden" name="assignment_id" value="<?= (int)$j['id'] ?>">
<div class="modal-header">
<h5>Mark Complete: <?= e($j['title']) ?></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<label class="form-label">Hours Contributed</label>
<input type="number" name="hours" class="form-control" min="0" max="24" step="0.5" value="4" required>
<small class="text-muted">How many hours did you volunteer?</small>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-green">Confirm</button>
</div>
</form>
</div>
</div>
</div>
<?php endif; ?>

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