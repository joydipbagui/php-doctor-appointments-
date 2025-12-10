<?php
include 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM doctors WHERE doctor_id = ?');
    $stmt->execute([$id]);
}
header('Location: doctors.php');
exit;
?>
