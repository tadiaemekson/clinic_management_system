<?php
include 'db.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$_POST['patient_number']]);
    $userExists = $stmt->fetchColumn();

    if (!$userExists) {
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, role, first_name, last_name)
            VALUES (?, ?, 'patient', ?, ?)
        ");
        $stmt->execute([
            $_POST['patient_number'],
            $_POST['contact'],
            $_POST['first_name'],
            $_POST['last_name'],
        ]);
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE patient_number = ?");
    $stmt->execute([$_POST['patient_number']]);
    $exists = $stmt->fetchColumn();

    if ($exists) {
        echo "<script>alert('Student Number already exists. Please use a different student number.');</script>";
    } else {
        function generateRandomId($length = 11) {
            $min = pow(10, $length - 1);
            $max = pow(10, $length) - 1;
            return random_int($min, $max);
        }

        do {
            $randomId = generateRandomId();
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE id = ?");
            $stmt->execute([$randomId]);
            $idExists = $stmt->fetchColumn();
        } while ($idExists);

        $stmt = $pdo->prepare("
            INSERT INTO patients (id, patient_number, name, patient_type, course, contact)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $randomId,
            $_POST['patient_number'],
            trim($_POST['last_name']) . ', ' . trim($_POST['first_name']) . ' ' . trim($_POST['middle_name']),
            $_POST['patient_type'],
            $_POST['course'],
            $_POST['contact'],
        ]);

        $homeUrl = ($role === 'receptionist') ? 'receptionist/receptionist_dashboard.php' : 'index.php';
        echo "<script>
            alert('Patient profile has been created');
            window.location.href = '$homeUrl';
        </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Patient — PUP Dental</title>
    <link rel="stylesheet" href="./style/register.css">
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
                <div class="header-subtitle">Patient Registration</div>
            </div>
        </div>
        <a class="header-back" href="<?= ($role === 'receptionist') ? 'receptionist/receptionist_dashboard.php' : 'index.php' ?>">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Home
        </a>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1>Register New Patient</h1>
        <p class="subtitle">Fill in the patient's details to create their clinic profile.</p>
        <div class="title-accent"></div>
    </div>

    <!-- Registration Form Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    <line x1="19" y1="8" x2="19" y2="14"/>
                    <line x1="16" y1="11" x2="22" y2="11"/>
                </svg>
            </div>
            <span class="card-title">Patient Information</span>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="form-grid">

                    <!-- Section: ID & Contact -->
                    <div class="form-section-label">Identification</div>

                    <div class="field-group full-width">
                        <label for="patient_number">Student / Faculty Number</label>
                        <input
                            type="text"
                            id="patient_number"
                            name="patient_number"
                            required
                            placeholder="e.g. 2021-00123 or 2021-00123-Dependent"
                        >
                        <span class="field-hint">For dependents, append "-Dependent" after the faculty number.</span>
                    </div>

                    <!-- Section: Name -->
                    <div class="form-section-label">Full Name</div>

                    <div class="field-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required placeholder="e.g. Dela Cruz">
                    </div>

                    <div class="field-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required placeholder="e.g. Juan">
                    </div>

                    <div class="field-group full-width">
                        <label for="middle_name">Middle Name / Initial</label>
                        <input type="text" id="middle_name" name="middle_name" placeholder="e.g. Santos or S.">
                        <span class="field-hint">Optional — leave blank if not applicable.</span>
                    </div>

                    <!-- Section: Classification -->
                    <div class="form-section-label">Classification</div>

                    <div class="field-group">
                        <label for="patient_type">Patient Type</label>
                        <div class="select-wrap">
                            <select id="patient_type" name="patient_type" required>
                                <option value="">-- Select Patient Type --</option>
                                <option>External - Student</option>
                                <option>External - Dependents</option>
                                <option>Internal - Faculty</option>
                                <option>Internal - Administrative</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="course">School / College</label>
                        <div class="select-wrap">
                            <select id="course" name="course" required>
                                <option value="">-- Select School --</option>
                                <option>College of Architecture and Fine Arts</option>
                                <option>College of Engineering</option>
                                <option>College of Communications</option>
                                <option>MassCom Theater</option>
                                <option>Graduate School</option>
                                <option>Hasmin Hostel</option>
                                <option>College of Tourism</option>
                                <option>Hospitality and Transportation Management</option>
                            </select>
                        </div>
                    </div>

                    <!-- Section: Contact -->
                    <div class="form-section-label">Contact</div>

                    <div class="field-group full-width">
                        <label for="contact">Phone Number</label>
                        <input
                            type="text"
                            id="contact"
                            name="contact"
                            placeholder="09XX-XXX-XXXX"
                            required
                        >
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Register Patient
                        </button>
                        <a href="<?= ($role === 'receptionist') ? 'receptionist/receptionist_dashboard.php' : 'index.php' ?>" class="btn btn-outline">
                            Cancel
                        </a>
                    </div>

                </div><!-- /.form-grid -->
            </form>
        </div>
    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
