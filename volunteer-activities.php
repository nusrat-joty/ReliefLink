<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('volunteer');

$uid = $_SESSION['user_id'];

// Load volunteer's NGO + approval status
$me = $conn->prepare("SELECT ngo_id, ngo_approved FROM users WHERE id = ?");
$me->execute([$uid]);
$meData = $me->fetch();
$my_ngo_id = $meData['ngo_id'];
$my_approved = (int)$meData['ngo_approved'];

// If volunteer has NGO but not approved → show waiting message
$show_waiting = ($my_ngo_id !== null && $my_approved === 0);

// If volunteer has NGO → show only that NGO's activities
// If no NGO → show all activities
if ($my_ngo_id !== null) {
    $stmt = $conn->prepare(
        "SELECT a.*, u.full_name AS creator_name,
           (SELECT COUNT(*) FROM volunteer_assignments va
            WHERE va.activity_id = a.id AND va.status IN ('joined','completed')) AS joined_count,
           (SELECT COUNT(*) FROM volunteer_assignments va2
            WHERE va2.activity_id = a.id AND va2.volunteer_id = ?) AS my_assignment
         FROM activities a
         JOIN users u ON a.created_by = u.id
         WHERE a.status = 'upcoming'
           AND a.activity_date >= CURDATE()
           AND a.created_by = ?
         ORDER BY a.activity_date ASC"
    );
    $stmt->execute([$uid, $my_ngo_id]);
} else {
    $stmt = $conn->prepare(
        "SELECT a.*, u.full_name AS creator_name,
           (SELECT COUNT(*) FROM volunteer_assignments va
            WHERE va.activity_id = a.id AND va.status IN ('joined','completed')) AS joined_count,
           (SELECT COUNT(*) FROM volunteer_assignments va2
            WHERE va2.activity_id = a.id AND va2.volunteer_id = ?) AS my_assignment
         FROM activities a
         JOIN users u ON a.created_by = u.id
         WHERE a.status = 'upcoming'
           AND a.activity_date >= CURDATE()
         ORDER BY a.activity_date ASC"
    );
    $stmt->execute([$uid]);
}
$activities = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Available Activities | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-volunteer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Available Relief Activities</strong></div>
<div>
<span class="status status-success">Volunteer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Find Volunteer Opportunities</h2>
<p>Choose a relief activity that matches your skills and interests.</p>

<?php if ($show_waiting): ?>
<div class="alert alert-warning">
<i class="bi bi-hourglass-split"></i>
<strong>Awaiting NGO Approval</strong>
<p class="mb-0 mt-2">You registered under an NGO. Once the NGO approves you, you'll be able to see and join their activities.</p>
</div>
<?php else: ?>

<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<?php if (empty($activities)): ?>
<div class="custom-card text-center py-5">
<i class="bi bi-calendar display-4 text-muted"></i>
<p class="mt-3 mb-0">No activities available right now.</p>
</div>
<?php else: ?>
<div class="row g-4">
<?php foreach ($activities as $a):
    $is_full = (int)$a['joined_count'] >= (int)$a['required_volunteers'];
    $already = (int)$a['my_assignment'] > 0;
?>
<div class="col-md-6">
<div class="custom-card">
<div class="d-flex justify-content-between align-items-start mb-2">
<h5 class="mb-0"><?= e($a['title']) ?></h5>
<?php if ($is_full): ?>
<span class="status status-danger">Full</span>
<?php else: ?>
<span class="status status-success">Open</span>
<?php endif; ?>
</div>
<?php if ($a['description']): ?>
<p class="text-muted small mb-2"><?= e($a['description']) ?></p>
<?php endif; ?>
<p class="mb-1"><i class="bi bi-geo-alt"></i> <?= e($a['location']) ?></p>
<p class="mb-1"><i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($a['activity_date'])) ?></p>
<p class="mb-2"><i class="bi bi-people"></i> Volunteers: <?= (int)$a['joined_count'] ?> / <?= (int)$a['required_volunteers'] ?></p>
<p class="small text-muted mb-3">Organized by: <?= e($a['creator_name']) ?></p>

<?php if ($already): ?>
<button class="btn btn-outline-success w-100" disabled>
<i class="bi bi-check-circle"></i> Already Joined
</button>
<?php elseif ($is_full): ?>
<button class="btn btn-secondary w-100" disabled>Activity Full</button>
<?php else: ?>
<form method="POST" action="php/join-activity.php">
<input type="hidden" name="activity_id" value="<?= (int)$a['id'] ?>">
<button type="submit" class="btn btn-green w-100">Join Activity</button>
</form>
<?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<?php endif; ?>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>