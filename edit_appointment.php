<?php
include 'db.php';
include 'header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo '<div class="alert alert-danger">Invalid ID</div>'; include 'footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_appointment'])) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = trim($_POST['appointment_date'] ?? null);
    if ($patient_name === '' || $doctor_id <= 0) {
        $error = 'Patient name and doctor are required.';
    } else {
        $stmt = $pdo->prepare('UPDATE appointments SET patient_name = ?, doctor_id = ?, appointment_date = ? WHERE appointment_id = ?');
        $stmt->execute([$patient_name, $doctor_id, $appointment_date ?: null, $id]);
        header('Location: appointments.php');
        exit;
    }
}

$stmt = $pdo->prepare('SELECT * FROM appointments WHERE appointment_id = ?');
$stmt->execute([$id]);
$appt = $stmt->fetch();
if (!$appt) { echo '<div class="alert alert-danger">Appointment not found.</div>'; include 'footer.php'; exit; }
$doctors = $pdo->query('SELECT * FROM doctors')->fetchAll();
?>

<h3>Edit Appointment</h3>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Patient Name</label>
    <input name="patient_name" class="form-control" value="<?php echo htmlspecialchars($appt['patient_name']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Doctor</label>
    <select name="doctor_id" class="form-select" required>
      <?php foreach ($doctors as $d): ?>
        <option value="<?php echo $d['doctor_id']; ?>" <?php echo $d['doctor_id'] == $appt['doctor_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Date & Time (optional)</label>
    <input name="appointment_date" class="form-control" value="<?php echo htmlspecialchars($appt['appointment_date']); ?>">
  </div>
  <button name="update_appointment" class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="appointments.php">Back</a>
</form>

<?php include 'footer.php'; ?>
