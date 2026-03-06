<?php
include 'db.php';
include 'header.php';

// Validate prescription ID
if (!isset($_GET['id']) || !isset($_GET['patient_id'])) {
    die("Missing parameters.");
}

$prescription_id = (int) $_GET['id'];
$patient_id = (int) $_GET['patient_id'];

// Delete the prescription using a prepared statement
$stmt = $pdo->prepare("DELETE FROM prescriptions WHERE id = ?");
$stmt->execute([$prescription_id]);

// Redirect back to patient profile
header("Location: profile-view.php?id=" . $patient_id);
exit;
?>
