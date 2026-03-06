<?php
session_start();

require 'db.php'; // ✅ Make sure this is correct

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ✅ Use PDO
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // ✅ Role-based redirect
            switch ($user['role']) {
                case 'admin':
                    header("Location: index.php");
                    break;
                case 'receptionist':
                   header("Location: receptionist/receptionist_dashboard.php");
                    break;
                case 'dentist':
                    header("Location: dentist/dentist_dashboard.php");
                    break;
                case 'patient':
                   // Fetch patient ID using the username (which is patient_number)
                    $stmt = $pdo->prepare("SELECT id FROM patients WHERE patient_number = ?");
                    $stmt->execute([$user['username']]);
                    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($patient) {
                        header("Location: profile-view.php?id=" . urlencode($patient['id']));
                    } else {
                        $error = "Patient record not found.";
                    }
                    break;
                default:
                    header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Invalid username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management</title>
    <link rel="stylesheet" href="./style/login.css">
</head>
<body>

<div class="page-wrapper">

    <!-- Left brand panel -->
    <div class="brand-panel">
        <div class="brand-logo">
            <div class="logo-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="1.6" stroke-linecap="round">
                    <path d="M12 21C12 21 3 14.5 3 8.5a5 5 0 0 1 9-3 5 5 0 0 1 9 3c0 6-9 12.5-9 12.5z"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">MediCore</div>
                <div class="brand-tagline">Clinic Management</div>
            </div>
        </div>

        <div class="brand-headline">
            Care delivered<br>with <em>precision</em><br>& clarity.
        </div>

        <ul class="brand-features">
            <li><span class="feat-dot"></span>Patient Records &amp; History</li>
            <li><span class="feat-dot"></span>Appointments &amp; Scheduling</li>
            <li><span class="feat-dot"></span>Billing &amp; Insurance Claims</li>
            <li><span class="feat-dot"></span>Staff &amp; Resource Management</li>
        </ul>
    </div>

    <!-- Right form panel -->
    <div class="form-panel">
        <div class="form-header">
            <h2>Welcome back</h2>
            <p>Sign in to your clinic portal</p>
            <div class="divider"></div>
        </div>

        <form method="POST" action="login.php">

            <div class="field">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
            </div>

            <a href="#" class="forgot">Forgot password?</a>

            <button type="submit" class="btn-login">Sign In</button>

            <?php if (isset($error)): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

        </form>

        <p class="form-footer">&copy; 2025 T.F.E &middot; Secure Portal &middot; v.0</p>
    </div>

</div>

</body>
</html>
