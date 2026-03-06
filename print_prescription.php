<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Invalid request.");
}

// Fetch main prescription and patient info
$prescription = $pdo->prepare("
    SELECT p.*, pt.name AS patient_name,
           COALESCE(c.name, p.clinic) AS clinic_name
    FROM prescriptions p 
    JOIN patients pt ON p.patient_id = pt.id 
    LEFT JOIN clinics c ON c.id = p.clinic
    WHERE p.id = ?
");

$prescription->execute([$id]);
$data = $prescription->fetch();

if (!$data) {
    die("Prescription not found.");
}

// Fetch prescription items (medications and dosages)
$items_stmt = $pdo->prepare("SELECT medication, dosage FROM prescription_items WHERE prescription_id = ?");
$items_stmt->execute([$id]);
$items = $items_stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Prescription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
        }
        .signature img {
            max-width: 200px;
            max-height: 100px;
        }
    </style>
</head>
<body onload="window.print()">

<h1>Prescription for <?= htmlspecialchars($data['patient_name']) ?></h1>
<p><strong>Clinic:</strong> <?= htmlspecialchars($data['clinic_name']) ?></p>
<p><strong>Dentist:</strong> <?= htmlspecialchars($data['dentist']) ?></p>
<p><strong>Appointment Date:</strong> <?= htmlspecialchars($data['appointment_date']) ?></p>

<div style="display: flex; justify-content: space-between; align-items: flex-end; width: 80%">
    <div>
        <h2>Medications</h2>
        <ul>
        <?php foreach ($items as $item): ?>
            <li><?= htmlspecialchars($item['medication']) ?> - <?= htmlspecialchars($item['dosage']) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
    <div style="font-size: 60px; font-family: serif; margin-left: 20px;">℞</div>
</div>

<?php if (!empty($data['laboratory'])): ?>
    <div>
        <h3>Laboratory Notes / Requests</h3>
        <p><?= nl2br(htmlspecialchars($data['laboratory'])) ?></p>
    </div>
<?php endif; ?>

<?php if (!empty($data['signature_path']) && file_exists($data['signature_path'])): ?>
    <div class="signature">
        <p><strong>Signature:</strong></p>
        <img src="<?= htmlspecialchars($data['signature_path']) ?>" alt="Signature">
    </div>
<?php endif; ?>
<p><?= htmlspecialchars(preg_replace('/\s*\([^)]*\)/', '', $data['dentist'])) ?></p>
Physician

</body>
</html>
