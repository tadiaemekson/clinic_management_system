<?php
include 'db.php';

if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    $stmt = $pdo->prepare("UPDATE appointments SET status = 'complete' WHERE id = ?");
    $stmt->execute([$appointment_id]);

    // Optional redirect (pwede mong baguhin 'appointments.php' sa actual page mo)
    header("Location: appointments.php");
    exit;
} else {
    echo "Appointment ID missing.";
}
