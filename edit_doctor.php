<?php
include 'db.php';
include 'header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo '<div class="alert alert-danger">Invalid ID</div>'; include 'footer.php'; exit; }

// update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_doctor'])) {
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    if ($name === '' || $specialization === '') {
        $error = 'Both fields are required.';
    } else {
        $stmt = $pdo->prepare('UPDATE doctors SET name = ?, specialization = ? WHERE doctor_id = ?');
        $stmt->execute([$name, $specialization, $id]);
        header('Location: doctors.php');
        exit;
    }
}

$stmt = $pdo->prepare('SELECT * FROM doctors WHERE doctor_id = ?');
$stmt->execute([$id]);
$doctor = $stmt->fetch();
if (!$doctor) { echo '<div class="alert alert-danger">Doctor not found.</div>'; include 'footer.php'; exit; }
?>

<h3>Edit Doctor</h3>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="<?php echo htmlspecialchars($doctor['name']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Specialization</label>
    <input name="specialization" class="form-control" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
  </div>
  <button name="update_doctor" class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="doctors.php">Back</a>
</form>

<?php include 'footer.php'; ?>
