<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';  // Make sure your PDO connection is included here

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$displayName = htmlspecialchars($username);

if ($role === 'patient') {
    // Fetch the patient's full name from patients table
    $stmt = $pdo->prepare("SELECT name FROM patients WHERE patient_number = ?");
    $stmt->execute([$username]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($patient && !empty($patient['name'])) {
        // Extract first word from the name
        $firstWord = strtok($patient['name'], " ");
        $displayName = htmlspecialchars($firstWord);
    }
}

$currentPage = $_SERVER['PHP_SELF']; // or use $_SERVER['REQUEST_URI']
$logoutUrl = (strpos($currentPage, 'receptionist/receptionist_dashboard.php') !== false || strpos($currentPage, 'dentist/dentist_dashboard.php') !== false) 
    ? '../logout.php' 
    : 'logout.php';
?>

<div style="background:#eee; padding:10px; text-align:right;">
    Welcome! <strong style="text-transform: uppercase;"><?= $displayName ?></strong> the
    <?php if ($role === 'admin'): ?>
    <a href="users.php"><?= htmlspecialchars($role) ?></a>
    <?php else: ?>
        <span style="font-weight: bold; text-transform: Capitalize;"><?= htmlspecialchars($role) ?></span>
    <?php endif; ?>
    | <a href="<?= $logoutUrl ?>" style="color:red; text-decoration:none;">Logout</a>
</div>
<hr>
