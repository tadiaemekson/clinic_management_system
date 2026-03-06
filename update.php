<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid patient ID.");

$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$pat = $stmt->fetch();
if (!$pat) die("Patient not found.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $combined_name = trim($_POST['last_name']) . ', ' . trim($_POST['first_name']) . ' ' . trim($_POST['middle_name']);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE patient_number = ? AND id != ?");
    $stmt->execute([$_POST['patient_number'], $id]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        echo "<script>alert('Student Number already exists. Please use a different student number.');</script>";
    } else {
        $stmt = $pdo->prepare("UPDATE patients SET patient_number = ?, name = ?, patient_type = ?, course = ?, contact = ? WHERE id = ?");
        $stmt->execute([$_POST['patient_number'], $combined_name, $_POST['patient_type'], $_POST['course'], $_POST['contact'], $id]);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$_POST['patient_number']]);
        $userExists = $stmt->fetchColumn();

        if ($userExists) {
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, password = ? WHERE username = ?");
            $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['contact'], $_POST['patient_number']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, first_name, last_name) VALUES (?, ?, 'patient', ?, ?)");
            $stmt->execute([$_POST['patient_number'], $_POST['contact'], $_POST['first_name'], $_POST['last_name']]);
        }

        echo "<script>alert('Patient profile has been updated'); window.location.href = 'profile-view.php?id=" . urlencode($id) . "';</script>";
        exit();
    }
}

$full_name          = explode(',', $pat['name']);
$last_name          = trim($full_name[0] ?? '');
$first_middle       = trim($full_name[1] ?? '');
$first_middle_parts = explode(' ', $first_middle, 2);
$first_name         = trim($first_middle_parts[0] ?? '');
$middle_name        = trim($first_middle_parts[1] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient — PUP Dental</title>
    <link rel="stylesheet" href="./style/update.css">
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
                <div class="header-subtitle">Update Patient</div>
            </div>
        </div>
        <button class="header-back" onclick="history.back()">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back
        </button>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1>Update Patient</h1>
        <p class="subtitle">Editing record for <strong><?= htmlspecialchars($pat['name']) ?></strong></p>
        <div class="title-accent"></div>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </div>
            <span class="card-title">Patient Information</span>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="form-grid">

                    <!-- Identification -->
                    <div class="form-section-label">Identification</div>

                    <div class="field-group full-width">
                        <label for="patient_number">Student / Faculty Number</label>
                        <input type="text" id="patient_number" name="patient_number"
                               value="<?= htmlspecialchars($pat['patient_number']) ?>" required>
                    </div>

                    <!-- Name -->
                    <div class="form-section-label">Full Name</div>

                    <div class="field-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name"
                               value="<?= htmlspecialchars($last_name) ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name"
                               value="<?= htmlspecialchars($first_name) ?>" required>
                    </div>

                    <div class="field-group full-width">
                        <label for="middle_name">Middle Name / Initial</label>
                        <input type="text" id="middle_name" name="middle_name"
                               value="<?= htmlspecialchars($middle_name) ?>">
                        <span class="field-hint">Optional — leave blank if not applicable.</span>
                    </div>

                    <!-- Classification -->
                    <div class="form-section-label">Classification</div>

                    <div class="field-group">
                        <label for="patient_type">Patient Type</label>
                        <div class="select-wrap">
                            <select id="patient_type" name="patient_type" required>
                                <option value="">-- Select Patient Type --</option>
                                <?php foreach (['External - Student','External - Dependents','Internal - Faculty','Internal - Administrative'] as $type): ?>
                                    <option <?= ($pat['patient_type'] === $type) ? 'selected' : '' ?>><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="course">School / College</label>
                        <div class="select-wrap">
                            <select id="course" name="course" required>
                                <option value="">-- Select School --</option>
                                <?php foreach ([
                                    'College of Architecture and Fine Arts',
                                    'College of Engineering',
                                    'College of Communications',
                                    'MassCom Theater',
                                    'Graduate School',
                                    'Hasmin Hostel',
                                    'College of Tourism',
                                    'Hospitality and Transportation Management'
                                ] as $school): ?>
                                    <option <?= ($pat['course'] === $school) ? 'selected' : '' ?>><?= htmlspecialchars($school) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="form-section-label">Contact</div>

                    <div class="field-group full-width">
                        <label for="contact">Phone Number</label>
                        <input type="text" id="contact" name="contact"
                               placeholder="09XX-XXX-XXXX"
                               value="<?= htmlspecialchars($pat['contact']) ?>" required>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save Changes
                        </button>
                        <button type="button" class="btn btn-outline" onclick="history.back()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                            Cancel
                        </button>
                    </div>

                </div><!-- /.form-grid -->
            </form>
        </div>
    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
