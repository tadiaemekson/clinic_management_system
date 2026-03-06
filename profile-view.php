<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
    die("Invalid request. Patient ID is missing or invalid.");
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    die("Patient not found.");
}

if (session_status() === PHP_SESSION_NONE) session_start();
$role = $_SESSION['role'] ?? '';

$homeLink = 'index.php';
if ($role === 'receptionist') $homeLink = 'receptionist/receptionist_dashboard.php';
elseif ($role === 'dentist')  $homeLink = 'dentist/dentist_dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile — PUP Dental</title>
    <link rel="stylesheet" href="./style/profile-view.css">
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
                <div class="header-subtitle">Patient Profile</div>
            </div>
        </div>
        <nav class="header-nav">
            <?php if ($role !== 'dentist' && $role !== 'patient'): ?>
                <a href="search.php">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                    Search
                </a>
            <?php endif; ?>
            <a href="<?= $homeLink ?>">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Home
            </a>
        </nav>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <div>
            <h1><?= htmlspecialchars($patient['name']) ?></h1>
            <p class="subtitle">Patient ID: <?= htmlspecialchars($patient['id']) ?></p>
            <div class="title-accent"></div>
        </div>
        <?php if ($role !== 'dentist' && $role !== 'patient'): ?>
        <div class="title-actions">
            <a href="update.php?id=<?= $id ?>" class="btn btn-gold">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </a>
            <a href="book_appointment.php?patient_id=<?= $id ?>" class="btn btn-primary">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                New Appointment
            </a>
        </div>
        <?php endif; ?>
    </div>


    <!-- ===== PATIENT INFO ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                </div>
                <span class="card-title">Patient Information</span>
            </div>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Student / Faculty Number</span>
                    <span class="info-value"><?= htmlspecialchars($patient['patient_number'] ?? 'N/A') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <span class="info-value highlight"><?= htmlspecialchars($patient['name']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Patient Type</span>
                    <span class="info-badge"><?= htmlspecialchars($patient['patient_type'] ?? '—') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">School / College</span>
                    <span class="info-value"><?= htmlspecialchars($patient['course'] ?? '—') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone</span>
                    <span class="info-value"><?= htmlspecialchars($patient['contact']) ?></span>
                </div>
            </div>
        </div>
    </div>


    <!-- ===== MEDICAL HISTORY BUTTON ===== -->
    <div style="margin-bottom: 20px;">
        <a href="medical_form.php?patient_id=<?= $id ?>" class="btn btn-accent">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
            Medical History Form
        </a>
    </div>


    <!-- ===== APPOINTMENTS ===== -->
    <?php if ($role !== 'dentist'): ?>
    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-icon gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <span class="card-title">Appointments</span>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Visit No.</th>
                        <th>Date &amp; Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <?php if ($role !== 'patient'): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM appointments WHERE patient_id = ? ORDER BY appointment_date ASC");
                $stmt->execute([$id]);
                $appointments = $stmt->fetchAll();

                if (count($appointments) > 0):
                    foreach ($appointments as $app):
                        $rawStatus = $app['status'] ?? 'on process';
                        $status    = strtolower(trim($rawStatus));
                        $displayStatus = ucfirst($status);

                        // Status badge class
                        $badgeClass = match($status) {
                            'completed'  => 'status-completed',
                            'pending'    => 'status-pending',
                            'cancelled'  => 'status-cancelled',
                            default      => 'status-onprocess',
                        };
                ?>
                    <tr>
                        <td><?= htmlspecialchars($app['visit_number']) ?></td>
                        <td><?= htmlspecialchars($app['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($app['reason']) ?></td>
                        <td><span class="status-badge <?= $badgeClass ?>"><?= $displayStatus ?></span></td>
                        <?php if ($role !== 'patient'): ?>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <?php if ($role === 'dentist' && $status !== 'completed'): ?>
                                <a href="mark_appointment_complete.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>"
                                   onclick="return confirm('Mark this appointment as completed?')" class="btn btn-success">
                                    ✅ Complete
                                </a>
                                <a href="edit_appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>" class="btn btn-outline">✏️ Edit</a>
                                <a href="delete_appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>"
                                   onclick="return confirm('Cancel this appointment?')" class="btn btn-danger">Cancel</a>

                            <?php elseif ($status === 'completed'): ?>
                                <a href="completed-appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>" class="btn-ghost">✅ Completed</a>
                                <?php if ($role === 'admin'): ?>
                                    <a href="delete_appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>"
                                       onclick="return confirm('Delete this completed appointment?')" class="btn btn-danger">🗑️ Delete</a>
                                <?php endif; ?>

                            <?php else: ?>
                                <a href="edit_appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>" class="btn btn-outline">✏️ Edit</a>
                                <a href="delete_appointment.php?id=<?= urlencode($app['id']) ?>&patient_id=<?= urlencode($id) ?>"
                                   onclick="return confirm('Cancel this appointment?')" class="btn btn-danger">Cancel</a>
                            <?php endif; ?>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="<?= $role !== 'patient' ? 5 : 4 ?>" class="empty-state">No appointments found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>


    <!-- ===== TREATMENTS ===== -->
    <?php if ($role !== 'receptionist'): ?>
    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-icon accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/></svg>
                </div>
                <span class="card-title">Treatments</span>
            </div>
            <?php if ($role !== 'patient'): ?>
            <div class="card-actions">
                <a href="add_treatment.php?patient_id=<?= $id ?>" class="btn btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Treatment
                </a>
            </div>
            <?php endif; ?>
        </div>

        <div class="card-body">
        <?php
        $stmt = $pdo->prepare("SELECT * FROM treatments WHERE patient_id = ?");
        $stmt->execute([$id]);
        $treats = $stmt->fetchAll();

        if (count($treats) > 0): ?>
            <ul class="treatment-list">
            <?php foreach ($treats as $t):
                $tStatus    = strtolower(trim($t['status'] ?? 'pending'));
                $isCompleted = $tStatus === 'completed';
                $visit_id   = htmlspecialchars($t['visit_id'] ?? 'N/A');
                $dentist    = htmlspecialchars($t['dentist'] ?? 'Unknown Dentist');
            ?>
                <li class="treatment-item">
                    <div class="treatment-info">
                        Visit ID: <strong><?= $visit_id ?></strong>
                        <span> &mdash; Dentist: <?= $dentist ?></span>
                    </div>
                    <div class="treatment-actions">
                        <?php if ($isCompleted): ?>
                            <?php if ($role === 'patient'): ?>
                                <span class="status-badge status-completed">Completed</span>
                            <?php else: ?>
                                <a href="view_treatment_history.php?id=<?= $t['id'] ?>&patient_id=<?= $id ?>" class="status-badge status-completed" style="text-decoration:none;">✅ Completed</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if ($role === 'patient'): ?>
                                <span class="status-badge status-onprocess">On Going</span>
                            <?php else: ?>
                                <a href="mark_treatment_complete.php?id=<?= $t['id'] ?>&patient_id=<?= $id ?>"
                                   onclick="return confirm('Mark this treatment as completed?')" class="btn btn-success">✅ Complete</a>
                                <a href="edit_treatment.php?id=<?= $t['id'] ?>&patient_id=<?= $id ?>" class="btn btn-outline">✏️ Edit</a>
                                <a href="delete_treatment.php?id=<?= $t['id'] ?>&patient_id=<?= $id ?>"
                                   onclick="return confirm('Are you sure you want to delete this treatment?')" class="btn btn-danger">🗑️ Delete</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="empty-state">No treatment records found.</div>
        <?php endif; ?>
        </div>
    </div>


    <!-- ===== PRESCRIPTIONS ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-icon success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <span class="card-title">Prescriptions</span>
            </div>
            <?php if ($role !== 'patient'): ?>
            <div class="card-actions">
                <a href="add_prescription.php?patient_id=<?= $id ?>" class="btn btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Prescription
                </a>
            </div>
            <?php endif; ?>
        </div>

        <?php
        $stmt = $pdo->prepare("
            SELECT p.id AS prescription_id, p.visit_number, p.status,
                GROUP_CONCAT(CONCAT(pi.medication, ' (', pi.dosage, ')') SEPARATOR '<br>') AS med_info
            FROM prescriptions p
            LEFT JOIN prescription_items pi ON pi.prescription_id = p.id
            WHERE p.patient_id = ?
            GROUP BY p.id, p.visit_number
            ORDER BY p.visit_number DESC
        ");
        $stmt->execute([$id]);
        $prescriptions = $stmt->fetchAll();
        ?>

        <?php if (count($prescriptions) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Visit Number</th>
                        <th>Medications &amp; Dosages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($prescriptions as $p):
                    $pStatus = strtolower(trim($p['status'] ?? 'active'));
                ?>
                    <tr>
                        <td><?= htmlspecialchars($p['visit_number']) ?></td>
                        <td><?= $p['med_info'] ?></td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <?php if ($role !== 'patient'): ?>
                                <?php if ($pStatus !== 'completed'): ?>
                                    <a href="print_prescription.php?id=<?= $p['prescription_id'] ?>" target="_blank" class="btn btn-outline">🖨️ Print</a>
                                    <a href="edit_prescription.php?id=<?= $p['prescription_id'] ?>&patient_id=<?= $id ?>" class="btn btn-outline">✏️ Edit</a>
                                    <a href="delete_prescription.php?id=<?= $p['prescription_id'] ?>&patient_id=<?= $id ?>"
                                       onclick="return confirm('Delete this prescription?')" class="btn btn-danger">🗑️ Delete</a>
                                    <a href="mark_prescription_complete.php?id=<?= $p['prescription_id'] ?>&patient_id=<?= $id ?>"
                                       onclick="return confirm('Do you want to complete the prescription?')" class="btn btn-success">✅ Complete</a>
                                <?php else: ?>
                                    <a href="print_prescription.php?id=<?= $p['prescription_id'] ?>" target="_blank" class="btn btn-accent">✅ Completed — Print</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if ($pStatus === 'completed'): ?>
                                    <a href="print_prescription.php?id=<?= $p['prescription_id'] ?>" target="_blank" class="btn btn-outline">🖨️ Print</a>
                                <?php endif; ?>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="empty-state">No prescriptions found.</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>


    <!-- ===== FOOTER ACTIONS ===== -->
    <div class="footer-actions">
        <?php if ($role !== 'patient'): ?>
            <?php if ($role !== 'dentist' && $role !== 'patient'): ?>
                <a href="search.php" class="btn btn-outline">← Back to Search</a>
            <?php endif; ?>
            <a href="<?= $homeLink ?>" class="btn btn-outline">🏠 Home</a>

            <?php if ($role !== 'dentist' && $role !== 'patient'): ?>
            <form id="deleteForm" method="POST" action="delete.php"
                  onsubmit="return confirm('Are you sure you want to delete <?= addslashes($patient['name']) ?>?');"
                  style="display:inline;">
                <input type="hidden" name="id" value="<?= htmlspecialchars($patient['id']) ?>">
                <button type="submit" class="btn btn-danger">🗑️ Delete Patient</button>
            </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
