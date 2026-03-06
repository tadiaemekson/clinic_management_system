<?php
session_start();
require '../db.php';
include '../header.php';

// --- Access Control ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dentist') {
    header('Location: login.php');
    exit;
}

// --- Fetch Dentist Info ---
$stmt = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$dentist_name = $user ? $user['first_name'] . ' ' . $user['last_name'] : 'Unknown Dentist';
$dentist_id = $_SESSION['user_id'];

// --- Fetch Clinics ---
$clinic_stmt = $pdo->query("SELECT id, name FROM clinics ORDER BY name ASC");
$clinics = $clinic_stmt->fetchAll(PDO::FETCH_ASSOC);

function getClinicName($clinics, $id) {
    foreach ($clinics as $c) {
        if ($c['id'] == $id) return $c['name'];
    }
    return "Unknown Clinic";
}

// --- Delete Schedule ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM dentist_schedule WHERE id = ? AND dentist_id = ?");
    $stmt->execute([$_GET['delete'], $dentist_id]);
    echo "<p style='color:green;'>Schedule deleted successfully.</p>";
}

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mark appointment completed
    if (isset($_POST['complete_appointment_id'])) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'Completed' WHERE id = ? AND dentist = ?");
        $stmt->execute([$_POST['complete_appointment_id'], $dentist_name]);
        echo "<p style='color:green;'>Appointment marked as completed.</p>";
    } else {
        $date = $_POST['appointment_date'] ?? null;
        $clinic_id = $_POST['clinic'] ?? null;
        $time_slots = $_POST['time_slot'] ?? [];
        $custom_slot = trim($_POST['custom_time_slot'] ?? '');

        if ($custom_slot !== '') {
            $time_slots[] = $custom_slot;
        }

        // Basic validation
        if (!$date || !$clinic_id || count($time_slots) === 0) {
            echo "<p style='color:red;'>Please fill in all required fields.</p>";
        } elseif (!ctype_digit($clinic_id)) {
            echo "<p style='color:red;'>Invalid clinic selected.</p>";
        } else {
            $valid_clinic = $pdo->prepare("SELECT id FROM clinics WHERE id = ?");
            $valid_clinic->execute([$clinic_id]);
            if ($valid_clinic->rowCount() === 0) {
                echo "<p style='color:red;'>Selected clinic does not exist.</p>";
            } else {
                $insertedCount = 0;

                foreach ($time_slots as $slot) {
                    // Conflict checks
                    $stmt1 = $pdo->prepare("SELECT * FROM dentist_schedule WHERE appointment_date = ? AND time_slot = ? AND dentist_id = ?");
                    $stmt1->execute([$date, $slot, $dentist_id]);

                    $stmt2 = $pdo->prepare("SELECT * FROM dentist_schedule WHERE appointment_date = ? AND time_slot = ? AND clinic = ?");
                    $stmt2->execute([$date, $slot, $clinic_id]);

                    if ($stmt1->rowCount() > 0) {
                        echo "<p style='color:red;'>Conflict: You already have '$slot' scheduled.</p>";
                        continue;
                    } elseif ($stmt2->rowCount() > 0) {
                        echo "<p style='color:red;'>Conflict: '$slot' already taken in this clinic.</p>";
                        continue;
                    }

                    // Insert
                    $insert = $pdo->prepare("INSERT INTO dentist_schedule (dentist_id, appointment_date, time_slot, clinic, doctor_assigned) VALUES (?, ?, ?, ?, ?)");
                    $insert->execute([$dentist_id, $date, $slot, $clinic_id, $dentist_name]);
                    $insertedCount++;
                }

                if ($insertedCount > 0) {
                    echo "<p style='color:green;'>$insertedCount schedule(s) added successfully.</p>";
                }
            }
        }
    }
}

// --- Edit Schedule ---
$edit_schedule = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM dentist_schedule WHERE id = ? AND dentist_id = ?");
    $stmt->execute([$_GET['edit'], $dentist_id]);
    $edit_schedule = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Fetch Schedules ---
$stmt = $pdo->prepare("SELECT * FROM dentist_schedule WHERE dentist_id = ? ORDER BY appointment_date DESC");
$stmt->execute([$dentist_id]);
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Fetch Appointments ---
$stmt = $pdo->prepare("
    SELECT a.*, p.name AS patient_name, c.name AS clinic_name, p.id AS patient_id
    FROM appointments a
    LEFT JOIN patients p ON a.patient_id = p.id
    LEFT JOIN clinics c ON a.clinic = c.id
    WHERE a.dentist = ?
    ORDER BY a.appointment_date DESC, a.time_slot ASC
");
$stmt->execute([$dentist_name]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dentist Dashboard</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background-color: #f5f5f5; }
        form { margin-top: 20px; }
        .clickable-row { cursor: pointer; }
        .clickable-row:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Welcome Dr. <?= htmlspecialchars($dentist_name) ?></h2>

    <h3><?= $edit_schedule ? "Edit Schedule" : "Add Schedule" ?></h3>
    <form method="POST">
        <input type="hidden" name="schedule_id" value="<?= $edit_schedule['id'] ?? '' ?>">

        <label>Date:</label>
        <input type="date" name="appointment_date" value="<?= $edit_schedule['appointment_date'] ?? '' ?>" required><br>

        <label>Time Slot:</label><br>
        <?php
        $timeSlots = [
            "08:00 AM - 09:00 AM", "09:00 AM - 10:00 AM", "10:00 AM - 11:00 AM",
            "11:00 AM - 12:00 PM", "12:00 PM - 01:00 PM", "01:00 PM - 02:00 PM",
            "02:00 PM - 03:00 PM", "03:00 PM - 04:00 PM", "04:00 PM - 05:00 PM",
            "05:00 PM - 06:00 PM", "06:00 PM - 07:00 PM", "07:00 PM - 08:00 PM"
        ];

        $selectedSlots = $edit_schedule ? explode(',', $edit_schedule['time_slot']) : [];

        foreach ($timeSlots as $slot): ?>
            <label><input type="checkbox" name="time_slot[]" value="<?= $slot ?>" <?= in_array($slot, $selectedSlots) ? 'checked' : '' ?>> <?= $slot ?></label><br>
        <?php endforeach; ?>
        <br><label>Clinic:</label>
        <select name="clinic" required>
            <option value="">-- Select Clinic --</option>
            <?php foreach ($clinics as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($edit_schedule && $edit_schedule['clinic'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit"><?= $edit_schedule ? 'Update Schedule' : 'Add Schedule' ?></button>
        <?php if ($edit_schedule): ?>
            <a href="dentist_dashboard.php">Cancel</a>
        <?php endif; ?>
    </form>

    <h3>Your Schedules</h3>
    <table>
        <thead><tr><th>Date</th><th>Time Slot</th><th>Clinic</th><th>Actions</th></tr></thead>
        <tbody>
            <?php if (!$schedules): ?>
                <tr><td colspan="4">No schedules found.</td></tr>
            <?php else: foreach ($schedules as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['appointment_date']) ?></td>
                    <td><?= htmlspecialchars($s['time_slot']) ?></td>
                    <td><?= htmlspecialchars(getClinicName($clinics, $s['clinic'])) ?></td>
                    <td>
                        <a href="?edit=<?= $s['id'] ?>">Edit</a> |
                        <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this schedule?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>

    <h3>Your Appointments</h3>
    <table>
        <thead><tr>
            <th>Date</th><th>Time Slot</th><th>Clinic</th><th>Patient</th><th>Reason</th><th>Status</th><th>Mark Completed</th>
        </tr></thead>
        <tbody>
        <?php if (!$appointments): ?>
            <tr><td colspan="7">No appointments found.</td></tr>
        <?php else: foreach ($appointments as $appt): ?>
            <tr class="clickable-row" data-href="../profile-view.php?id=<?= $appt['patient_id'] ?>">
                <td><?= htmlspecialchars($appt['appointment_date']) ?></td>
                <td><?= htmlspecialchars($appt['time_slot']) ?></td>
                <td><?= htmlspecialchars($appt['clinic_name']) ?></td>
                <td><?= htmlspecialchars($appt['patient_name']) ?></td>
                <td><?= htmlspecialchars($appt['reason']) ?></td>
                <td><?= htmlspecialchars($appt['status']) ?></td>
                <td>
                    <?php if ($appt['status'] !== 'Completed'): ?>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="complete_appointment_id" value="<?= $appt['id'] ?>">
                            <button type="submit" onclick="event.stopPropagation();">Mark Completed</button>
                        </form>
                    <?php else: ?>
                        Completed
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>

<script>
document.querySelectorAll('.clickable-row').forEach(row => {
    row.addEventListener('click', () => {
        window.location.href = row.getAttribute('data-href');
    });
});
</script>

</body>
</html>
