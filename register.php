<?php
require_once __DIR__ . '/php/db.php';

$error = !empty($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

// Fetch active NGOs for the dropdown
$stmt = $conn->query("SELECT id, full_name FROM users WHERE role='ngo' AND status='active' ORDER BY full_name");
$ngos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
<div class="form-container" style="max-width:650px">
<div class="text-center mb-4">
<a href="index.php" class="brand">
    <img src="assets/images/logo.png" alt="ReliefLink" class="brand-img">
</a>
<h2 class="mt-3">Create Your Account</h2>
<p class="text-muted-custom">Join ReliefLink and make a difference.</p>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form action="php/register.php" method="POST" class="needs-validation" novalidate>

<label class="form-label mb-3">Select Account Type</label>
<div class="row g-2 mb-4">
<div class="col-6 col-md-3">
<div class="custom-card role-option text-center p-3" id="role-help_seeker" onclick="selectRole('help_seeker')">
<i class="bi bi-heart fs-2 text-success"></i><p class="mb-0">Help Seeker</p>
</div></div>
<div class="col-6 col-md-3">
<div class="custom-card role-option text-center p-3" id="role-organizer" onclick="selectRole('organizer')">
<i class="bi bi-person-badge fs-2 text-success"></i><p class="mb-0">Organizer</p>
</div></div>
<div class="col-6 col-md-3">
<div class="custom-card role-option text-center p-3" id="role-volunteer" onclick="selectRole('volunteer')">
<i class="bi bi-people fs-2 text-success"></i><p class="mb-0">Volunteer</p>
</div></div>
<div class="col-6 col-md-3">
<div class="custom-card role-option text-center p-3" id="role-ngo" onclick="selectRole('ngo')">
<i class="bi bi-building fs-2 text-success"></i><p class="mb-0">NGO</p>
</div></div>
</div>

<input type="hidden" name="role" id="role" required>

<!-- NGO Selection (only for volunteer) -->
<div class="mb-3" id="ngoSelectWrapper" style="display:none;">
<label class="form-label">Select NGO You Belong To</label>
<select name="ngo_id" id="ngo_id" class="form-select">
<option value="">-- No NGO (Independent Volunteer) --</option>
<?php foreach ($ngos as $ngo): ?>
<option value="<?= (int)$ngo['id'] ?>"><?= htmlspecialchars($ngo['full_name']) ?></option>
<?php endforeach; ?>
</select>
<small class="text-muted">You will work under the selected NGO. Optional.</small>
</div>

<div class="mb-3">
<label class="form-label">Full Name / Organization Name</label>
<input type="text" class="form-control" name="full_name" required>
</div>
<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" class="form-control" name="email" required>
</div>
<div class="mb-3">
<label class="form-label">Phone Number</label>
<input type="tel" class="form-control" name="phone" required>
</div>
<div class="mb-3">
<label class="form-label">Address</label>
<input type="text" class="form-control" name="address" required>
</div>
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="password" minlength="8" required>
</div>
<div class="mb-3">
<label class="form-label">Confirm Password</label>
<input type="password" class="form-control" name="confirm_password" required>
</div>
<button class="btn btn-green w-100">Create Account</button>
</form>

<p class="text-center mt-4">Already have an account? <a href="login.php" class="text-success fw-bold">Login</a></p>
</div>
</div>

<script>
function selectRole(role) {
    document.getElementById('role').value = role;
    document.querySelectorAll('.role-option').forEach(el => el.classList.remove('border-success', 'bg-light'));
    document.getElementById('role-' + role)?.classList.add('border-success', 'bg-light');
    // Show NGO select only for volunteer
    document.getElementById('ngoSelectWrapper').style.display = (role === 'volunteer') ? 'block' : 'none';
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>