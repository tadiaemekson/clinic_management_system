<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Delete patient and related data (appointments, prescriptions, treatments)
    $pdo->prepare("DELETE FROM appointments WHERE patient_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM treatments WHERE patient_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM prescriptions WHERE patient_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM patients WHERE id = ?")->execute([$id]);

    // Redirect back to search or home
    header("Location: search.php?deleted=1");
    exit;
}
?>
