<?php
include 'db.php';
include 'header.php';

$prescription_id = $_GET['id'] ?? null;
if (!$prescription_id || !filter_var($prescription_id, FILTER_VALIDATE_INT)) {
    die("Invalid prescription ID.");
}

$prescription = $pdo->prepare("SELECT * FROM prescriptions WHERE id = ?");
$prescription->execute([$prescription_id]);
$prescription = $prescription->fetch(PDO::FETCH_ASSOC);

if (!$prescription) {
    die("Prescription not found.");
}

$patient_id = $prescription['patient_id'];

$appointments_stmt = $pdo->prepare("SELECT a.visit_number, a.dentist, a.appointment_date, a.clinic, c.name AS clinic_name FROM appointments a LEFT JOIN clinics c ON a.clinic = c.id WHERE a.patient_id = ?");
$appointments_stmt->execute([$patient_id]);
$appointments = $appointments_stmt->fetchAll(PDO::FETCH_ASSOC);

$signature_files = array_filter(glob("uploads/sig_*"), 'is_file');

$inventory_stmt = $pdo->query("SELECT generic_name, brand_name FROM inventory");
$inventory = $inventory_stmt->fetchAll(PDO::FETCH_ASSOC);

$items_stmt = $pdo->prepare("SELECT * FROM prescription_items WHERE prescription_id = ?");
$items_stmt->execute([$prescription_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $laboratory = $_POST['laboratory'] ?? null;
    $visit_number = $_POST['visit_number'];
    $dentist = $_POST['dentist'];
    $appointment_date = $_POST['appointment_date'];
    $clinic = $_POST['clinic'];

    $signature_path = $_POST['existing_signature'] ?? $prescription['signature_path'];
    if (!empty($_FILES['signature']['tmp_name'])) {
        $sig_name = uniqid("sig_") . "_" . basename($_FILES["signature"]["name"]);
        $target_file = "uploads/" . $sig_name;
        if (move_uploaded_file($_FILES["signature"]["tmp_name"], $target_file)) {
            $signature_path = $target_file;
        }
    }

    try {
        $pdo->beginTransaction();
        $update_stmt = $pdo->prepare("UPDATE prescriptions SET visit_number = ?, dentist = ?, appointment_date = ?, clinic = ?, signature_path = ?, laboratory = ? WHERE id = ?");
        $update_stmt->execute([$visit_number, $dentist, $appointment_date, $clinic, $signature_path, $laboratory, $prescription_id]);

        $pdo->prepare("DELETE FROM prescription_items WHERE prescription_id = ?")->execute([$prescription_id]);

        $medicationsInput = $_POST['medication'] ?? [];
        $dosagesInput = $_POST['dosage'] ?? [];
        $stmtItem = $pdo->prepare("INSERT INTO prescription_items (prescription_id, medication, dosage, instructions) VALUES (?, ?, ?, '')");

        for ($i = 0; $i < count($medicationsInput); $i++) {
            $med = $medicationsInput[$i];
            $dos = $dosagesInput[$i];
            if (!empty($med) && !empty($dos)) {
                $stmtItem->execute([$prescription_id, $med, $dos]);
            }
        }

        $pdo->commit();
        header("Location: profile-view.php?id=$patient_id");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error updating prescription: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prescription</title>
    <style>
        .medication-group { margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 10px; }
        .signature-preview { margin-top: 10px; }
        img.preview { max-height: 100px; display: block; }
    </style>
</head>
<body>
<h2>📝 Edit Prescription</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Visit ID:</label>
    <select name="visit_number" id="visit_number" onchange="fillAppointmentDetails()" required>
        <option value="">-- Select Visit --</option>
        <?php foreach ($appointments as $appt): ?>
            <option value="<?= htmlspecialchars($appt['visit_number']) ?>" <?= $appt['visit_number'] == $prescription['visit_number'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($appt['visit_number']) ?> - <?= htmlspecialchars($appt['appointment_date']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Dentist:</label>
    <input type="text" name="dentist" id="dentist" value="<?= htmlspecialchars($prescription['dentist']) ?>" readonly required><br><br>

    <label>Appointment Date:</label>
    <input type="date" name="appointment_date" id="appointment_date" value="<?= htmlspecialchars($prescription['appointment_date']) ?>" readonly required><br><br>

    <label>Clinic:</label>
    <input type="text" name="clinic" id="clinic" value="<?= htmlspecialchars($prescription['clinic']) ?>" readonly required><br><br>

    <div id="medications"></div>
    <button type="button" id="add_btn" onclick="addMedication()">+ Add Medication</button><br><br>

    <label>Laboratory Notes / Requests:</label><br>
    <textarea name="laboratory" rows="6" style="width:100%;"><?= htmlspecialchars($prescription['laboratory']) ?></textarea>
    <br><br>

    <label>Select Existing Signature:</label>
    <select name="existing_signature" onchange="showSelectedSignature(this)">
        <option value="">-- None --</option>
        <?php foreach ($signature_files as $file): ?>
            <option value="<?= $file ?>" <?= $file == $prescription['signature_path'] ? 'selected' : '' ?>><?= basename($file) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Or Upload New Signature:</label>
    <input type="file" name="signature" accept="image/*" onchange="previewSignature(event)">
    <div class="signature-preview">
        <img id="signature_img" class="preview" src="<?= $prescription['signature_path'] ?>" style="<?= $prescription['signature_path'] ? '' : 'display:none;' ?>" />
    </div><br>

    <button type="submit">Update</button>
    <a href="profile-view.php?id=<?= $patient_id ?>"><button type="button">Cancel</button></a>
</form>

<script>
const appointments = <?= json_encode($appointments) ?>;
const medicationsData = <?= json_encode($inventory) ?>;
const existingItems = <?= json_encode($items) ?>;

function fillAppointmentDetails() {
    const selected = document.getElementById("visit_number").value;
    const found = appointments.find(item => item.visit_number === selected);
    if (found) {
        document.getElementById("dentist").value = found.dentist;
        document.getElementById("appointment_date").value = found.appointment_date;
        document.getElementById("clinic").value = found.clinic_name;
    }
}

function addMedication(med = '', dose = '') {
    const container = document.getElementById('medications');
    const group = document.createElement('div');
    group.className = 'medication-group';

    group.innerHTML = `
        <label>Medication:</label>
        <input list="medications_list" name="medication[]" value="${med}" required style="width: 100%">
        <datalist id="medications_list">
            ${medicationsData.map(item => `<option value="${item.generic_name} (${item.brand_name})">`).join('')}
        </datalist><br>
        <label>Dosage:</label>
        <input type="text" name="dosage[]" value="${dose}" required><br>
        <button type="button" onclick="removeMedication(this)">– Remove</button>
        <hr>
    `;
    container.appendChild(group);
}

function removeMedication(btn) {
    btn.parentElement.remove();
}

function previewSignature(event) {
    const img = document.getElementById("signature_img");
    const file = event.target.files[0];
    if (file) {
        img.src = URL.createObjectURL(file);
        img.style.display = 'block';
    }
}

function showSelectedSignature(select) {
    const img = document.getElementById("signature_img");
    img.src = select.value;
    img.style.display = select.value ? 'block' : 'none';
}

window.onload = () => {
    existingItems.forEach(item => addMedication(item.medication, item.dosage));
};
</script>
</body>
</html>
