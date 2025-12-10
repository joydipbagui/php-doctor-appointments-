<?php
include 'db.php';
include 'header.php';

// Create appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_appointment'])) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = trim($_POST['appointment_date'] ?? null);
    if ($patient_name === '' || $doctor_id <= 0) {
        $error = 'Patient name and doctor are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO appointments (patient_name, doctor_id, appointment_date) VALUES (?, ?, ?)');
        $stmt->execute([$patient_name, $doctor_id, $appointment_date ?: null]);
        header('Location: appointments.php');
        exit;
    }
}

// Fetch appointments
$appointments = $pdo->query('SELECT a.*, d.name AS doctor_name FROM appointments a JOIN doctors d ON a.doctor_id = d.doctor_id ORDER BY a.appointment_id DESC')->fetchAll();
$doctors = $pdo->query('SELECT * FROM doctors')->fetchAll();
?>

<div class="row">
  <div class="col-md-8">
    <h3>Appointments</h3>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
          <td><?php echo $a['appointment_id']; ?></td>
          <td><?php echo htmlspecialchars($a['patient_name']); ?></td>
          <td><?php echo htmlspecialchars($a['doctor_name']); ?></td>
          <td><?php echo $a['appointment_date']; ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="edit_appointment.php?id=<?php echo $a['appointment_id']; ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete_appointment.php?id=<?php echo $a['appointment_id']; ?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="col-md-4">
    <h3>Create Appointment</h3>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Patient Name</label>
        <input name="patient_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Doctor</label>
        <select name="doctor_id" class="form-select" required>
          <option value="">-- Select --</option>
          <?php foreach ($doctors as $d): ?>
            <option value="<?php echo $d['doctor_id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Date & Time (optional)</label>
        <input name="appointment_date" class="form-control" placeholder="YYYY-MM-DD HH:MM:SS">
      </div>
      <button name="create_appointment" class="btn btn-success">Create</button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
