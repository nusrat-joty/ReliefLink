<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('volunteer');

$stmt = $conn->prepare("SELECT * FROM volunteer_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch() ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Volunteer Profile | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-volunteer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>My Volunteer Profile</strong></div>
<div>
<span class="status status-success">Volunteer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Volunteer Information</h2>
<p>Update your skills, availability and interests.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Profile saved successfully!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="custom-card">
<form method="POST" action="php/update-volunteer-profile.php">
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Full Name</label>
<input class="form-control" value="<?= e($_SESSION['full_name']) ?>" readonly>
</div>
<div class="col-md-6">
<label class="form-label">Email</label>
<input type="email" class="form-control" value="<?= e($_SESSION['email']) ?>" readonly>
</div>
<div class="col-md-6">
<label class="form-label">Education</label>
<input type="text" name="education" class="form-control" value="<?= e($profile['education'] ?? '') ?>" placeholder="e.g. BSc in CSE" maxlength="120">
</div>
<div class="col-md-6">
<label class="form-label">Availability</label>
<select name="availability" class="form-select">
<option <?= ($profile['availability'] ?? '') === 'Available' ? 'selected' : '' ?>>Available</option>
<option <?= ($profile['availability'] ?? '') === 'Busy' ? 'selected' : '' ?>>Busy</option>
</select>
</div>
<div class="col-12">
<label class="form-label">Skills</label>
<input type="text" name="skills" class="form-control" value="<?= e($profile['skills'] ?? '') ?>" placeholder="First Aid, Communication, Distribution" maxlength="255">
</div>
<div class="col-12">
<label class="form-label">Interests</label>
<textarea name="interests" class="form-control" rows="3" placeholder="What type of relief work interest you?"><?= e($profile['interests'] ?? '') ?></textarea>
</div>
<div class="col-12">
<label class="form-label">About Me</label>
<textarea name="bio" class="form-control" rows="3" placeholder="Short bio..."><?= e($profile['bio'] ?? '') ?></textarea>
</div>
<div class="col-12">
<button type="submit" class="btn btn-green">Update Profile</button>
</div>
</div>
</form>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>