<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id']) || !isset($_GET['patient_id'])) {
    die("Invalid request.");
}

$id = (int)$_GET['id'];
$patient_id = (int)$_GET['patient_id'];

// Update status to completed
$stmt = $pdo->prepare("UPDATE prescriptions SET status = 'completed' WHERE id = ? AND patient_id = ?");
$stmt->execute([$id, $patient_id]);

header("Location: profile-view.php?id=$patient_id");
exit;
?>
