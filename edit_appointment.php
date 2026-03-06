<?php
session_start();
require 'db.php';
include 'header.php';

$clinic_stmt = $pdo->query("SELECT id, name FROM clinics ORDER BY name ASC");
$clinics = $clinic_stmt->fetchAll(PDO::FETCH_ASSOC);

$visit_number = $_GET['visit_number'] ?? null;
if (!$visit_number) {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("SELECT visit_number FROM appointments WHERE id = ?");
        $stmt->execute([$id]);
        $visit_number = $stmt->fetchColumn();
    }
}
if (!$visit_number) die("Visit number is required in the URL.");

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE visit_number = ?");
$stmt->execute([$visit_number]);
$appointment = $stmt->fetch();
if (!$appointment) die("Appointment not found.");

$patient_id = $appointment['patient_id'];

$reasons = [
    "Emergency / Dental Consultation & Treatment",
    "Non-Emergency / Dental Consultation & Treatment",
    "Issuance of Clearance"
];

$selectedClinic = $appointment['clinic'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_clinic'])) {
    $selectedClinic = $_POST['check_clinic'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_appointment'])) {
    $date      = $_POST['appointment_date'] ?? '';
    $time_slot = $_POST['time_slot'] ?? '';
    $clinic    = $_POST['clinic'] ?? '';
    $dentist   = $_POST['dentist'] ?? '';
    $reason    = $_POST['reason'] ?? '';

    if ($reason === 'Others' && !empty(trim($_POST['other_reason'] ?? ''))) {
        $reason = trim($_POST['other_reason']);
    }

    $stmt = $pdo->prepare("UPDATE appointments SET clinic = ?, dentist = ?, appointment_date = ?, time_slot = ?, reason = ? WHERE visit_number = ?");
    $stmt->execute([$clinic, $dentist, $date, $time_slot, $reason, $visit_number]);

    echo "<script>alert('Appointment updated successfully!'); window.location.href = 'profile-view.php?id={$patient_id}';</script>";
    exit;
}

$availability = [];
if ($selectedClinic) {
    $stmt = $pdo->prepare("SELECT appointment_date, time_slot, doctor_assigned FROM dentist_schedule WHERE clinic = ? ORDER BY appointment_date ASC, time_slot ASC");
    $stmt->execute([$selectedClinic]);
    $availability = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$clinic_name = '';
foreach ($clinics as $c) {
    if ($c['id'] == $selectedClinic) { $clinic_name = $c['name']; break; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment — PUP Dental</title>
    <link rel="stylesheet" href="./style/edit_appointment.css">
</head>
<body>

<!-- ===== STICKY HEADER ===== -->
<header class="site-header">
    <div class="header-inner">
        <div class="header-brand">
            <div class="header-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/>
                </svg>
            </div>
            <div>
                <div class="header-title">PUP Dental Management</div>
                <div class="header-subtitle">Edit Appointment</div>
            </div>
        </div>
        <a class="header-back" href="profile-view.php?id=<?= htmlspecialchars($patient_id) ?>">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Profile
        </a>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <div class="page-title-bar">
        <h1>Edit Appointment</h1>
        <p class="subtitle">Visit: <strong><?= htmlspecialchars($visit_number) ?></strong></p>
        <div class="title-accent"></div>
    </div>

    <!-- ===== CLINIC SELECTOR ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <span class="card-title">Select Clinic</span>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="clinic-select-row">
                    <div class="field-group">
                        <label for="check_clinic">Clinic</label>
                        <div class="select-wrap">
                            <select name="check_clinic" id="check_clinic" required onchange="this.form.submit()">
                                <option value="">-- Select Clinic --</option>
                                <?php foreach ($clinics as $clinic): ?>
                                    <option value="<?= htmlspecialchars($clinic['id']) ?>"
                                        <?= ($selectedClinic == $clinic['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($clinic['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <noscript>
                        <button type="submit" class="btn btn-primary">Check Availability</button>
                    </noscript>
                </div>
            </form>
        </div>
    </div>


    <!-- ===== SCHEDULE TABLE ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="card-title">
                Available Schedule —
                <span style="color:var(--teal-accent);font-size:0.9rem;">
                    <?= htmlspecialchars($clinic_name ?: 'Select a clinic above') ?>
                </span>
            </span>
        </div>

        <?php if (count($availability) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Dentist</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availability as $index => $slot):
                        $isCurrent = (
                            $slot['appointment_date'] === $appointment['appointment_date'] &&
                            $slot['time_slot']        === $appointment['time_slot']
                        );
                    ?>
                        <!-- Schedule Row -->
                        <tr class="schedule-row <?= $isCurrent ? 'current-slot' : '' ?>" data-index="<?= $index ?>">
                            <td>
                                <?php if ($isCurrent): ?>
                                    <span class="current-pill">Current</span>
                                <?php endif; ?>
                                <?= htmlspecialchars($slot['appointment_date']) ?>
                            </td>
                            <td><?= htmlspecialchars($slot['time_slot']) ?></td>
                            <td><?= htmlspecialchars($slot['doctor_assigned'] ?? 'N/A') ?></td>
                        </tr>

                        <!-- Inline Edit Form Row -->
                        <tr class="form-row" id="form-row-<?= $index ?>"
                            style="display:<?= $isCurrent ? 'table-row' : 'none' ?>">
                            <td colspan="3">
                                <div class="booking-form-inner">
                                    <form method="POST" class="booking-form">
                                        <input type="hidden" name="appointment_date" value="<?= htmlspecialchars($slot['appointment_date']) ?>">
                                        <input type="hidden" name="time_slot"        value="<?= htmlspecialchars($slot['time_slot']) ?>">
                                        <input type="hidden" name="clinic"           value="<?= htmlspecialchars($selectedClinic) ?>">
                                        <input type="hidden" name="dentist"          value="<?= htmlspecialchars($slot['doctor_assigned'] ?? '') ?>">

                                        <div class="field-group">
                                            <label for="reason-<?= $index ?>">Reason for Visit</label>
                                            <div class="select-wrap">
                                                <select name="reason" id="reason-<?= $index ?>" required
                                                        onchange="toggleOtherReason(this, <?= $index ?>)">
                                                    <option value="" disabled>-- Choose Reason --</option>
                                                    <?php foreach ($reasons as $r): ?>
                                                        <option value="<?= htmlspecialchars($r) ?>"
                                                            <?= ($appointment['reason'] === $r) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($r) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                    <option value="Others"
                                                        <?= (!in_array($appointment['reason'], $reasons)) ? 'selected' : '' ?>>
                                                        Others
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <input class="other-reason-input" type="text"
                                               name="other_reason" id="other_reason_<?= $index ?>"
                                               value="<?= (!in_array($appointment['reason'], $reasons)) ? htmlspecialchars($appointment['reason']) : '' ?>"
                                               placeholder="Please specify your reason…"
                                               style="display:<?= (!in_array($appointment['reason'], $reasons)) ? 'block' : 'none' ?>">

                                        <div class="booking-actions">
                                            <button type="submit" name="edit_appointment" class="btn btn-primary">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                                Save Changes
                                            </button>
                                            <button type="button" class="btn btn-outline cancel-btn">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>
            <div class="empty-state">No available schedule for <?= htmlspecialchars($clinic_name ?: 'this clinic') ?>.</div>
        <?php endif; ?>
    </div>

</div><!-- /.page-wrapper -->


<!-- ===== JAVASCRIPT (logic unchanged) ===== -->
<script>
document.querySelectorAll('tr.schedule-row').forEach(row => {
    row.addEventListener('click', () => {
        const index   = row.dataset.index;
        const formRow = document.getElementById('form-row-' + index);
        document.querySelectorAll('tr.form-row').forEach(fr => fr.style.display = 'none');
        formRow.style.display = formRow.style.display === 'table-row' ? 'none' : 'table-row';
    });
});

document.querySelectorAll('.cancel-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        e.preventDefault();
        btn.closest('tr.form-row').style.display = 'none';
    });
});

function toggleOtherReason(selectElem, index) {
    const otherInput = document.getElementById('other_reason_' + index);
    if (selectElem.value === 'Others') {
        otherInput.style.display = 'block';
        otherInput.required = true;
    } else {
        otherInput.style.display = 'none';
        otherInput.required = false;
        otherInput.value   = '';
    }
}
</script>

</body>
</html>
