<?php
session_start();
require '../db.php';
include '../header.php';

// Only allow receptionist access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist') {
    header('Location: login.php');
    exit;
}

function paginate($totalRows, $page, $perPage = 10) {
    $totalPages = ceil($totalRows / $perPage);
    $offset = ($page - 1) * $perPage;
    return [$offset, $perPage, $totalPages];
}

// --- Appointments Pagination ---
$appointmentsPage = isset($_GET['appointments_page']) ? max(1, (int)$_GET['appointments_page']) : 1;
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status != 'done'")->fetchColumn();
list($offset, $limit, $appointmentsTotalPages) = paginate($totalAppointments, $appointmentsPage);

$stmt = $pdo->prepare("
    SELECT a.visit_number, a.appointment_date, a.time_slot, p.id AS patient_id, p.name
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    WHERE a.status != 'done'
    ORDER BY a.appointment_date DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$appointments = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Receptionist Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        .card {
            border: 1px solid #ccc;
            padding: 20px;
            width: 300px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .card a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }
        .dashboard-container {
            display: flex;
            flex-direction: row;
            gap: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
        }
        tr:hover {
            background-color: #f5f5f5;
            cursor: pointer;
        }
        .no-appointments {
            color: red;
            margin-top: 20px;
        }
        .pagination {
            text-align: center;
            margin-top: 10px;
        }
        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            font-weight: bold;
            color: #007BFF;
        }
    </style>
    <script>
        function goToProfile(patientId) {
            window.location.href = '../profile-view.php?id=' + encodeURIComponent(patientId);
        }
    </script>
</head>
<body>

    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <h3>Receptionist Dashboard</h3>

    <div class="dashboard-container">
        <div class="card">
            <h4>Search Patient</h4>
            <p>Search and update patient information.</p>
            <a href="../search.php">Go to Search Patient</a>
        </div>
    </div>
    <div class="dashboard-container">
        <div class="card">
            <h4>Add Patient</h4>
            <p>Add patient and Its information.</p>
            <a href="../register.php">Go to Register patient</a>
        </div>
    </div>

    <h2>On Going Appointments</h2>
<?php if (count($appointments) > 0): ?>
<table>
    <thead>
        <tr>
            <th>Visit Number</th>
            <th>Patient ID</th>
            <th>Date</th>
            <th>Time</th>
            <th>Patient Name</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $row): ?>
            <tr onclick="goToProfile(<?= htmlspecialchars($row['patient_id']) ?>)">
                <td><?= htmlspecialchars($row['visit_number']) ?></td>
                <td><?= htmlspecialchars($row['patient_id']) ?></td>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td><?= htmlspecialchars($row['time_slot']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php for ($i = 1; $i <= $appointmentsTotalPages; $i++): ?>
        <a href="?appointments_page=<?= $i ?>" <?= $i == $appointmentsPage ? 'style="font-weight:bold;"' : '' ?>>
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>


<?php else: ?>
    <p class="no-appointments">No appointment received.</p>
<?php endif; ?>

</body>
</html>
