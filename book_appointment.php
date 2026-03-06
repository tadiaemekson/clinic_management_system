<?php
session_start();
require 'db.php';
include 'header.php';

$patient_id = $_GET['patient_id'] ?? null;
if (!$patient_id) die("Patient ID is required in the URL.");

$clinic_stmt = $pdo->query("SELECT id, name FROM clinics ORDER BY name ASC");
$clinics = $clinic_stmt->fetchAll(PDO::FETCH_ASSOC);

$selectedClinic = '';
$availability   = [];
$message        = '';

$reasons = [
    "Emergency / Dental Consultation & Treatment",
    "Non-Emergency / Dental Consultation & Treatment",
    "Issuance of Clearance",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['check_clinic'])) {
        $selectedClinic = $_POST['check_clinic'];

        $stmt = $pdo->prepare("
            SELECT ds.appointment_date, ds.time_slot, ds.doctor_assigned, ds.status, c.name AS clinic_name
            FROM dentist_schedule ds
            JOIN clinics c ON ds.clinic = c.id
            WHERE c.id = ?
            ORDER BY ds.appointment_date ASC, ds.time_slot ASC
        ");
        $stmt->execute([$selectedClinic]);
        $availability = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if (isset($_POST['book_appointment'])) {
        $date         = $_POST['appointment_date'] ?? '';
        $time_slot    = $_POST['time_slot'] ?? '';
        $clinic       = $_POST['clinic'] ?? '';
        $dentist      = $_POST['dentist'] ?? '';
        $reason       = $_POST['reason'] ?? '';
        $other_reason = trim($_POST['other_reason'] ?? '');

        if ($reason === 'Others' && $other_reason !== '') $reason = $other_reason;

        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND time_slot = ? AND clinic = ? AND patient_id = ?");
        $check_stmt->execute([$date, $time_slot, $clinic, $patient_id]);

        if ($check_stmt->fetchColumn() > 0) {
            $message = "The selected slot is already booked.";
        } else {
            $unique_id    = uniqid();
            $visit_number = "PUPCLINIC-" . str_replace('-', '', $date) . "-" . strtoupper($unique_id);

            $insert = $pdo->prepare("INSERT INTO appointments (visit_number, patient_id, clinic, dentist, appointment_date, time_slot, reason) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert->execute([$visit_number, $patient_id, $clinic, $dentist, $date, $time_slot, $reason]);

            $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND time_slot = ? AND clinic = ?");
            $count_stmt->execute([$date, $time_slot, $clinic]);
            $appointmentCount = $count_stmt->fetchColumn();

            if ($appointmentCount >= 10) {
                $update = $pdo->prepare("UPDATE dentist_schedule SET status = 'booked' WHERE appointment_date = ? AND time_slot = ? AND clinic = ?");
                $update->execute([$date, $time_slot, $clinic]);
            }

            echo "<script>alert('Appointment booked successfully! Your Visit Number: $visit_number'); window.location.href = 'profile-view.php?id={$patient_id}';</script>";
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment — PUP Dental</title>
    <link rel="stylesheet" href="./style/book_appointment.css">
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
                <div class="header-subtitle">Book Appointment</div>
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

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1>Book Appointment</h1>
        <p class="subtitle">Check clinic availability and select a time slot to book.</p>
        <div class="title-accent"></div>
    </div>

    <?php if ($message): ?>
        <div class="alert-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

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
                            <select name="check_clinic" id="check_clinic" required>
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
                    <button type="submit" class="btn btn-primary" style="align-self:flex-end; margin-bottom:0;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                        Check Availability
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- ===== AVAILABILITY RESULTS ===== -->
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedClinic): ?>
    <div class="card">
        <div class="card-header">
            <div class="card-icon gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="card-title">Available Schedules — click a row to book</span>
        </div>

        <?php if (count($availability) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Doctor Assigned</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availability as $index => $slot): ?>
                        <!-- Schedule Row -->
                        <tr class="schedule-row" data-index="<?= $index ?>">
                            <td><?= htmlspecialchars($slot['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($slot['time_slot']) ?></td>
                            <td><?= htmlspecialchars($slot['doctor_assigned'] ?? 'N/A') ?></td>
                        </tr>

                        <!-- Inline Booking Form Row -->
                        <tr class="form-row" id="form-row-<?= $index ?>">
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
                                                    <option value="" disabled selected>-- Choose Reason --</option>
                                                    <?php foreach ($reasons as $r): ?>
                                                        <option value="<?= htmlspecialchars($r) ?>"><?= htmlspecialchars($r) ?></option>
                                                    <?php endforeach; ?>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>

                                        <input class="other-reason-input" type="text"
                                               name="other_reason" id="other_reason_<?= $index ?>"
                                               placeholder="Please specify your reason…">

                                        <div class="booking-actions">
                                            <button type="submit" name="book_appointment" class="btn btn-primary">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                                                Book Appointment
                                            </button>
                                            <a href="https://www.google.com" target="_blank" rel="noopener noreferrer" class="btn btn-gold">
                                                🩺 Consent Form
                                            </a>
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
            <div class="empty-state">No schedules found for this clinic.</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div><!-- /.page-wrapper -->


<!-- ===== JAVASCRIPT (logic unchanged) ===== -->
<script>
document.querySelectorAll('tr.schedule-row').forEach(row => {
    row.addEventListener('click', () => {
        const index   = row.dataset.index;
        const formRow = document.getElementById('form-row-' + index);
        document.querySelectorAll('tr.form-row').forEach(fr => fr.style.display = 'none');
        formRow.style.display = (formRow.style.display === 'table-row') ? 'none' : 'table-row';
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
