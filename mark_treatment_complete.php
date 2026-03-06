<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
$patient_id = $_GET['patient_id'] ?? null;

if (!$id || !$patient_id) {
    die("Invalid request.");
}

// Mark treatment as completed
$stmt = $pdo->prepare("UPDATE treatments SET status = 'completed' WHERE id = ? AND patient_id = ?");
$stmt->execute([$id, $patient_id]);

// Redirect to patient profile view (or another appropriate page)
header("Location: profile-view.php?id=$patient_id");
exit;
?>
