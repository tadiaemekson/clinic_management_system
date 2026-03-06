<?php
include 'db.php';
include 'header.php';

function paginate($totalRows, $page, $perPage = 10) {
    $totalPages = ceil($totalRows / $perPage);
    $offset = ($page - 1) * $perPage;
    return [$offset, $perPage, $totalPages];
}

$patient_id = $_GET['patient_id'] ?? null;
if (!$patient_id || !filter_var($patient_id, FILTER_VALIDATE_INT)) {
    die("Invalid patient ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['treatment_date'];
    $details = $_POST['treatment_details'];
    $dentist = $_POST['dentist'];
    $materials = $_POST['materials'];

    $stmt = $pdo->prepare("INSERT INTO treatments (patient_id, treatment_date, treatment_details, dentist, materials_used) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $date, $details, $dentist, $materials]);

    header("Location: view_treatments.php?patient_id=$patient_id");
    exit;
}
?>

<h2>📝 Record Treatment</h2>
<form method="POST">
    <label>Date:</label><br>
    <input type="date" name="treatment_date" required><br><br>

    <label>Dentist:</label><br>
    <input type="text" name="dentist" required><br><br>

    <label>Materials Used:</label><br>
    <textarea name="materials" rows="3"></textarea><br><br>

    <label>Treatment Details:</label><br>
    <textarea name="treatment_details" rows="4" required></textarea><br><br>

    <button type="submit">💾 Save Treatment</button>
</form>
<a href="view_treatments.php?patient_id=<?= $patient_id ?>"><button>🔙 Back to Treatments</button></a>
