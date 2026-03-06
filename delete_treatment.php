<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id'], $_GET['patient_id']) || 
    !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) || 
    !filter_var($_GET['patient_id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
    die("Invalid request.");
}

$treatment_id = (int)$_GET['id'];
$patient_id = (int)$_GET['patient_id'];

// Optional: confirm treatment exists
$stmt = $pdo->prepare("SELECT id FROM treatments WHERE id = ? AND patient_id = ?");
$stmt->execute([$treatment_id, $patient_id]);
if (!$stmt->fetch()) {
    die("Treatment not found.");
}

// Begin transaction to ensure both deletes happen atomically
$pdo->beginTransaction();

try {
    // Delete related tooth treatment records first
    $stmt = $pdo->prepare("DELETE FROM treatment_teeth WHERE treatment_id = ?");
    $stmt->execute([$treatment_id]);

    // Delete treatment record
    $stmt = $pdo->prepare("DELETE FROM treatments WHERE id = ? AND patient_id = ?");
    $stmt->execute([$treatment_id, $patient_id]);

    // Commit transaction
    $pdo->commit();

    // Redirect to patient profile view
    header("Location: profile-view.php?id=$patient_id");
    exit;

} catch (Exception $e) {
    // Rollback on error
    $pdo->rollBack();
    die("Failed to delete treatment: " . $e->getMessage());
}
