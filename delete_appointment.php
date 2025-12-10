<?php
include 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM appointments WHERE appointment_id = ?');
    $stmt->execute([$id]);
}
header('Location: appointments.php');
exit;
?>
