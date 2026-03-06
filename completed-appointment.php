<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id']) || !isset($_GET['patient_id'])) {
    die("Invalid request.");
}

$id = $_GET['id'];
$patient_id = $_GET['patient_id'];

// Fetch appointment data
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->execute([$id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    die("Appointment not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
    // Mark appointment as done only if not already done
    if ($appointment['status'] !== 'done') {
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'done' WHERE id = ?");
        $stmt->execute([$id]);
        // Refresh data after update
        $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ?");
        $stmt->execute([$id]);
        $appointment = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Completed Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: auto;
        }
        h2 {
            text-align: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .info {
            margin-top: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            line-height: 1.6;
        }
        .info strong {
            display: inline-block;
            width: 130px;
        }
        form.buttons {
            margin-top: 30px;
            text-align: center;
        }
        form.buttons button, form.buttons a button {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            font-size: 1rem;
            border-radius: 4px;
            border: 1px solid #ccc;
            background-color: #eee;
            transition: background-color 0.3s ease;
        }
        form.buttons button:hover, form.buttons a button:hover {
            background-color: #ddd;
        }
        form.buttons button:disabled {
            cursor: not-allowed;
            background-color: #bbb;
            color: #666;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>🦷 Completed Appointment View</h2>

<div class="info">
    <p><strong>Clinic:</strong> <?= htmlspecialchars($appointment['clinic']) ?></p>
    <p><strong>Dentist:</strong> <?= htmlspecialchars($appointment['dentist']) ?></p>
    <p><strong>Date:</strong> <?= date('F j, Y', strtotime($appointment['appointment_date'])) ?></p>
    <p><strong>Time Slot:</strong> <?= htmlspecialchars($appointment['time_slot']) ?></p>
    <p><strong>Reason:</strong> <?= htmlspecialchars($appointment['reason']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars(ucfirst($appointment['status'])) ?></p>
</div>

<form method="POST" class="buttons">
    <a href="profile-view.php?id=<?= urlencode($patient_id) ?>">
        <button type="button">🏠 Back to Profile</button>
    </a>
</form>

</body>
</html>
