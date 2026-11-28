<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('ngo');

$stmt = $conn->prepare(
    "SELECT a.*,
       (SELECT COUNT(*) FROM volunteer_assignments va
        WHERE va.activity_id = a.id AND va.status IN ('joined','completed')) AS volunteer_count
     FROM activities a
     WHERE a.created_by = ?
     ORDER BY a.activity_date DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$activities = $stmt->fetchAll();

$total = count($activities);
$ongoing = 0;
$completed = 0;
foreach ($activities as $a) {
    if ($a['status'] === 'ongoing') $ongoing++;
    if ($a['status'] === 'completed') $completed++;
}

function actBadge(string $s): string {
    $map = [
        'upcoming'  => ['Upcoming',  'status-pending'],
        'ongoing'   => ['Ongoing',   'status-success'],
        'completed' => ['Completed', 'status-success'],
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
<title>Relief Activities | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-ngo.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Relief Activity Management</strong></div>
<div>
<span class="status status-success">Verified NGO</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<div class="section-heading">
<div><h2>Relief Activities</h2><p>Create activities and invite volunteers.</p></div>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#activityModal">+ Create Activity</button>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Activity created successfully!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Activities</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $ongoing ?></h3><p>Ongoing</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $completed ?></h3><p>Completed</p></div></div>
</div>

<div class="table-card mt-4">
<h5>Activity List</h5>

<?php if (empty($activities)): ?>
<div class="text-center py-5">
<i class="bi bi-activity display-4 text-muted"></i>
<p class="mt-3 mb-3">You haven't created any activities yet.</p>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#activityModal">Create Your First Activity</button>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Activity</th><th>Location</th><th>Date</th><th>Volunteers</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($activities as $a): ?>
<tr>
<td><?= e($a['title']) ?></td>
<td><?= e($a['location']) ?></td>
<td><?= date('d M Y', strtotime($a['activity_date'])) ?></td>
<td><?= (int)$a['volunteer_count'] ?> / <?= (int)$a['required_volunteers'] ?></td>
<td><?= actBadge($a['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
</main>
</div>

<!-- Create Activity Modal -->
<div class="modal fade" id="activityModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="php/create-activity.php">
<div class="modal-header">
<h5>Create Relief Activity</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Activity Name</label>
<input type="text" name="title" class="form-control" placeholder="e.g. Food Distribution" required maxlength="150">
</div>
<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3" placeholder="What will volunteers do?"></textarea>
</div>
<div class="mb-3">
<label class="form-label">Location</label>
<input type="text" name="location" class="form-control" placeholder="e.g. Sylhet Sadar" required maxlength="150">
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Activity Date</label>
<input type="date" name="activity_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Required Volunteers</label>
<input type="number" name="required_volunteers" class="form-control" min="1" placeholder="e.g. 20" required>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-green">Create Activity</button>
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