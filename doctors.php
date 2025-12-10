<?php
include 'db.php';
include 'header.php';

// Create doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_doctor'])) {
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    if ($name === '' || $specialization === '') {
        $error = 'Both fields are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO doctors (name, specialization) VALUES (?, ?)');
        $stmt->execute([$name, $specialization]);
        header('Location: doctors.php');
        exit;
    }
}

$doctors = $pdo->query('SELECT * FROM doctors ORDER BY doctor_id DESC')->fetchAll();
?>

<div class="row">
  <div class="col-md-6">
    <h3>Doctor List</h3>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Specialization</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($doctors as $d): ?>
        <tr>
          <td><?php echo $d['doctor_id']; ?></td>
          <td><?php echo htmlspecialchars($d['name']); ?></td>
          <td><?php echo htmlspecialchars($d['specialization']); ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="edit_doctor.php?id=<?php echo $d['doctor_id']; ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete_doctor.php?id=<?php echo $d['doctor_id']; ?>" onclick="return confirm('Delete this doctor?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="col-md-6">
    <h3>Create Doctor</h3>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Specialization</label>
        <input name="specialization" class="form-control" required>
      </div>
      <button name="create_doctor" class="btn btn-success">Create</button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
