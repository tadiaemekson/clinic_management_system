<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id']) || !isset($_GET['patient_id'])) {
    die("Invalid request.");
}

$appointment_id = $_GET['id'];
$patient_id = $_GET['patient_id'];

// Delete the appointment
$stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ? AND patient_id = ?");
$stmt->execute([$appointment_id, $patient_id]);

// Redirect back to patient profile
header("Location: profile-view.php?id=$patient_id");
exit;
?>
