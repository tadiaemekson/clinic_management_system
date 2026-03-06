<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if (!isset($_SESSION['role'])) {
        header("Location: login.php");
        exit;
    }

    switch ($_SESSION['role']) {
        case 'receptionist':
            header("Location: receptionist/receptionist_dashboard.php");
            break;
        case 'dentist':
            header("Location: dentist/dentist_dashboard.php");
            break;
        case 'patient':
            if (!isset($_SESSION['username'])) {
                header("Location: login.php");
                exit;
            }
            $stmt = $pdo->prepare("SELECT id FROM patients WHERE patient_number = ?");
            $stmt->execute([$_SESSION['username']]);
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($patient) {
                header("Location: profile-view.php?id=" . urlencode($patient['id']));
            } else {
                header("Location: error.php?msg=Patient+record+not+found");
            }
            break;
        default:
            header("Location: login.php");
            break;
    }
    exit;
}

include 'db.php';
include 'header.php';

function paginate($totalRows, $page, $perPage = 10) {
    $totalPages = ceil($totalRows / $perPage);
    $offset = ($page - 1) * $perPage;
    return [$offset, $perPage, $totalPages];
}

// --- Appointments ---
$appointmentsPage = isset($_GET['appointments_page']) ? max(1, (int)$_GET['appointments_page']) : 1;
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status != 'done'")->fetchColumn();
list($offset, $limit, $appointmentsTotalPages) = paginate($totalAppointments, $appointmentsPage);
$stmt = $pdo->prepare("
    SELECT a.visit_number, a.appointment_date, a.time_slot, p.id AS patient_id, p.name
    FROM appointments a JOIN patients p ON a.patient_id = p.id
    WHERE a.status != 'done' ORDER BY a.appointment_date DESC LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$appointments = $stmt->fetchAll();

// --- Treatments ---
$treatmentsPage = isset($_GET['treatments_page']) ? max(1, (int)$_GET['treatments_page']) : 1;
$totalTreatments = $pdo->query("SELECT COUNT(*) FROM treatments WHERE status = 'pending'")->fetchColumn();
list($offset2, $limit2, $treatmentsTotalPages) = paginate($totalTreatments, $treatmentsPage);
$stmt2 = $pdo->prepare("
    SELECT patient_id, appointment_date, visit_id, clinic FROM treatments
    WHERE status = 'pending' ORDER BY appointment_date DESC LIMIT :limit OFFSET :offset
");
$stmt2->bindValue(':limit', $limit2, PDO::PARAM_INT);
$stmt2->bindValue(':offset', $offset2, PDO::PARAM_INT);
$stmt2->execute();
$treatment_appointments = $stmt2->fetchAll();

// --- Dentist Performance ---
$dentistPage = isset($_GET['dentist_page']) ? (int)$_GET['dentist_page'] : 1;
$perPageDentist = 10;
$totalDentists = $pdo->query("SELECT COUNT(DISTINCT dentist) FROM appointments")->fetchColumn();
$totalPages3 = ceil($totalDentists / $perPageDentist);
$offset3 = ($dentistPage - 1) * $perPageDentist;
$dentistPerformanceStmt = $pdo->prepare("
    SELECT dentist, COUNT(*) AS appointments_handled FROM appointments
    GROUP BY dentist ORDER BY appointments_handled DESC LIMIT :limit OFFSET :offset
");
$dentistPerformanceStmt->bindValue(':limit', $perPageDentist, PDO::PARAM_INT);
$dentistPerformanceStmt->bindValue(':offset', $offset3, PDO::PARAM_INT);
$dentistPerformanceStmt->execute();
$dentistPerformance = $dentistPerformanceStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Inventory ---
$inventoryPage = isset($_GET['inventory_page']) ? (int)$_GET['inventory_page'] : 1;
$totalInventory = $pdo->query("SELECT COUNT(*) FROM inventory")->fetchColumn();
list($offset4, $limit4, $totalPages4) = paginate($totalInventory, $inventoryPage);
$inventoryStmt = $pdo->prepare("
    SELECT generic_name, brand_name, dosage_strength, dosage_form, pharmacologic_category, packaging, available_stocks
    FROM inventory ORDER BY brand_name ASC LIMIT :limit OFFSET :offset
");
$inventoryStmt->bindValue(':limit', $limit4, PDO::PARAM_INT);
$inventoryStmt->bindValue(':offset', $offset4, PDO::PARAM_INT);
$inventoryStmt->execute();
$inventoryStocks = $inventoryStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Daily (Last 7 Days) ---
$dailyPage = isset($_GET['daily_page']) ? (int)$_GET['daily_page'] : 1;
$totalDaily = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();
list($dailyOffset, $dailyLimit, $dailyTotalPages) = paginate($totalDaily, $dailyPage);
$dailyStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$dailyStmt->bindValue(':limit', $dailyLimit, PDO::PARAM_INT);
$dailyStmt->bindValue(':offset', $dailyOffset, PDO::PARAM_INT);
$dailyStmt->execute();
$dailyAppointments = $dailyStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Monthly (Last 1 Month) ---
$monthlyPage = isset($_GET['monthly_page']) ? (int)$_GET['monthly_page'] : 1;
$totalMonthly = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)")->fetchColumn();
list($monthlyOffset, $monthlyLimit, $monthlyTotalPages) = paginate($totalMonthly, $monthlyPage);
$monthlyStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$monthlyStmt->bindValue(':limit', $monthlyLimit, PDO::PARAM_INT);
$monthlyStmt->bindValue(':offset', $monthlyOffset, PDO::PARAM_INT);
$monthlyStmt->execute();
$monthlyAppointments = $monthlyStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Quarterly (Last 3 Months) ---
$quarterlyPage = isset($_GET['quarterly_page']) ? (int)$_GET['quarterly_page'] : 1;
$totalQuarterly = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)")->fetchColumn();
list($quarterlyOffset, $quarterlyLimit, $quarterlyTotalPages) = paginate($totalQuarterly, $quarterlyPage);
$quarterlyStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$quarterlyStmt->bindValue(':limit', $quarterlyLimit, PDO::PARAM_INT);
$quarterlyStmt->bindValue(':offset', $quarterlyOffset, PDO::PARAM_INT);
$quarterlyStmt->execute();
$quarterlyAppointments = $quarterlyStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Half-Yearly (Last 6 Months) ---
$halfYearPage = isset($_GET['halfyear_page']) ? (int)$_GET['halfyear_page'] : 1;
$totalHalfYear = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)")->fetchColumn();
list($halfYearOffset, $halfYearLimit, $halfYearTotalPages) = paginate($totalHalfYear, $halfYearPage);
$halfYearStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$halfYearStmt->bindValue(':limit', $halfYearLimit, PDO::PARAM_INT);
$halfYearStmt->bindValue(':offset', $halfYearOffset, PDO::PARAM_INT);
$halfYearStmt->execute();
$halfYearAppointments = $halfYearStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Yearly (Last 1 Year) ---
$yearlyPage = isset($_GET['yearly_page']) ? (int)$_GET['yearly_page'] : 1;
$totalYearly = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)")->fetchColumn();
list($yearlyOffset, $yearlyLimit, $yearlyTotalPages) = paginate($totalYearly, $yearlyPage);
$yearlyStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$yearlyStmt->bindValue(':limit', $yearlyLimit, PDO::PARAM_INT);
$yearlyStmt->bindValue(':offset', $yearlyOffset, PDO::PARAM_INT);
$yearlyStmt->execute();
$yearlyAppointments = $yearlyStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Five-Year (Last 5 Years) ---
$fiveYearPage = isset($_GET['fiveyear_page']) ? (int)$_GET['fiveyear_page'] : 1;
$totalFiveYear = $pdo->query("SELECT COUNT(DISTINCT DATE(appointment_date)) FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 5 YEAR)")->fetchColumn();
list($fiveYearOffset, $fiveYearLimit, $fiveYearTotalPages) = paginate($totalFiveYear, $fiveYearPage);
$fiveYearStmt = $pdo->prepare("SELECT DATE(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 5 YEAR) GROUP BY day ORDER BY day DESC LIMIT :limit OFFSET :offset");
$fiveYearStmt->bindValue(':limit', $fiveYearLimit, PDO::PARAM_INT);
$fiveYearStmt->bindValue(':offset', $fiveYearOffset, PDO::PARAM_INT);
$fiveYearStmt->execute();
$fiveYearAppointments = $fiveYearStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — PUP Dental Management</title>
    <link rel="stylesheet" href="./style/index.css">
    <script>
        function goToProfile(id) {
            window.location.href = 'profile-view.php?id=' + id;
        }
    </script>
</head>
<body>

<!-- ===== STICKY HEADER ===== -->
<header class="site-header">
    <div class="header-inner">
        <div class="header-brand">
            <div class="header-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/>
                </svg>
            </div>
            <div>
                <div class="header-title">PUP Dental Management</div>
                <div class="header-subtitle">Polytechnic University of the Philippines</div>
            </div>
        </div>

        <nav class="top-nav">
            <a href="register.php">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/></svg>
                <span>Register Patient</span>
            </a>
            <a href="search.php">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                <span>Search Patient</span>
            </a>
            <a href="inventory.php">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3h18v4H3zM3 10h18v11H3z"/></svg>
                <span>Inventory</span>
            </a>
        </nav>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <div class="page-title-bar">
        <h1>Dashboard</h1>
        <p class="subtitle">Overview of appointments, treatments, and clinic analytics</p>
        <div class="title-accent"></div>
    </div>


    <!-- ===== ONGOING APPOINTMENTS ===== -->
    <div class="section-block" id="appointments">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <span class="section-title">Ongoing Appointments</span>
            </div>
            <span class="section-badge"><?= count($appointments) ?> Active</span>
        </div>

        <?php if (count($appointments) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Visit #</th>
                        <th>Patient ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $row): ?>
                        <tr onclick="goToProfile(<?= htmlspecialchars($row['patient_id']) ?>)">
                            <td><?= htmlspecialchars($row['visit_number']) ?></td>
                            <td><?= htmlspecialchars($row['patient_id']) ?></td>
                            <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($row['time_slot']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <?php for ($i = 1; $i <= $appointmentsTotalPages; $i++): ?>
                <a href="?appointments_page=<?= $i ?>" <?= $i == $appointmentsPage ? 'class="active"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
        </div>
        <?php else: ?>
            <div class="empty-state">No ongoing appointments at this time.</div>
        <?php endif; ?>
    </div>


    <!-- ===== ONGOING TREATMENTS ===== -->
    <div class="section-block" id="treatments">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-icon teal">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/></svg>
                </div>
                <span class="section-title">Ongoing Treatments</span>
            </div>
            <span class="section-badge teal"><?= count($treatment_appointments) ?> Active</span>
        </div>

        <?php if (count($treatment_appointments) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>Appointment Date</th>
                        <th>Visit ID</th>
                        <th>Clinic</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($treatment_appointments as $row): ?>
                        <tr onclick="goToProfile(<?= htmlspecialchars($row['patient_id']) ?>)">
                            <td><?= htmlspecialchars($row['patient_id']) ?></td>
                            <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($row['visit_id']) ?></td>
                            <td><?= htmlspecialchars($row['clinic']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <?php for ($i = 1; $i <= $treatmentsTotalPages; $i++): ?>
                <a href="?treatments_page=<?= $i ?>&appointments_page=<?= $appointmentsPage ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
        <?php else: ?>
            <div class="empty-state">No ongoing treatments at this time.</div>
        <?php endif; ?>
    </div>


    <!-- ===== REPORTING & ANALYTICS ===== -->
    <div class="reporting-section" id="analytics">
        <div class="reporting-section-header">
            <div class="section-icon" style="background:var(--teal-accent)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <span class="reporting-section-title">Reporting &amp; Analytics</span>
        </div>

        <div class="analytics-grid">

            <!-- Daily -->
            <div class="analytics-card" id="daily">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Daily — Last 7 Days</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=daily_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($dailyAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $dailyTotalPages; $i++): ?>
                        <a href="?daily_page=<?= $i ?>#daily" <?= ($i == $dailyPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Monthly -->
            <div class="analytics-card" id="monthly">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Monthly — Last 1 Month</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=monthly_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($monthlyAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $monthlyTotalPages; $i++): ?>
                        <a href="?monthly_page=<?= $i ?>#monthly" <?= ($i == $monthlyPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Quarterly -->
            <div class="analytics-card" id="quarterly">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Quarterly — Last 3 Months</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=quarterly_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($quarterlyAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $quarterlyTotalPages; $i++): ?>
                        <a href="?quarterly_page=<?= $i ?>#quarterly" <?= ($i == $quarterlyPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Half-Yearly -->
            <div class="analytics-card" id="h-year">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Half-Yearly — Last 6 Months</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=halfyearly_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($halfYearAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $halfYearTotalPages; $i++): ?>
                        <a href="?halfyear_page=<?= $i ?>#h-year" <?= ($i == $halfYearPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Yearly -->
            <div class="analytics-card" id="yearly">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Yearly — Last 12 Months</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=yearly_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($yearlyAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $yearlyTotalPages; $i++): ?>
                        <a href="?yearly_page=<?= $i ?>#yearly" <?= ($i == $yearlyPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Five-Year -->
            <div class="analytics-card" id="five-year">
                <div class="analytics-card-header">
                    <span class="analytics-card-title">Five-Year — Last 5 Years</span>
                    <a class="analytics-card-link" href="reporting_dashboard.php?type=fiveyear_appointments">View Full ↗</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Appointments</th></tr></thead>
                        <tbody>
                            <?php foreach ($fiveYearAppointments as $row): ?>
                                <tr><td><?= htmlspecialchars($row['day']) ?></td><td><?= htmlspecialchars($row['total']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $fiveYearTotalPages; $i++): ?>
                        <a href="?fiveyear_page=<?= $i ?>#five-year" <?= ($i == $fiveYearPage) ? 'class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>

        </div><!-- /.analytics-grid -->
    </div><!-- /.reporting-section -->


    <!-- ===== DENTIST PERFORMANCE ===== -->
    <div class="section-block" id="dentist">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-icon gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <span class="section-title">Dentist Performance</span>
            </div>
            <a href="reporting_dashboard.php?type=dentist_performance" class="section-badge outline">Full Report ↗</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Dentist</th>
                        <th>Appointments Handled</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dentistPerformance as $row): ?>
                        <tr onclick="window.location.href='reporting_dashboard.php?type=dentist_performance'">
                            <td><?= htmlspecialchars($row['dentist']) ?></td>
                            <td><?= htmlspecialchars($row['appointments_handled']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages3; $i++): ?>
                <a href="?dentist_page=<?= $i ?>#dentist" <?= ($i == $dentistPage) ? 'class="active"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>


    <!-- ===== INVENTORY ===== -->
    <div class="section-block" id="inventory">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-icon success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3h18v4H3zM3 10h18v11H3z"/><line x1="8" y1="10" x2="8" y2="21"/><line x1="16" y1="10" x2="16" y2="21"/></svg>
                </div>
                <span class="section-title">Current Inventory</span>
            </div>
            <a href="inventory.php" class="section-badge outline">Manage ↗</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Generic Name</th>
                        <th>Brand Name</th>
                        <th>Dosage Strength</th>
                        <th>Dosage Form</th>
                        <th>Pharmacologic Category</th>
                        <th>Packaging</th>
                        <th>Available Stocks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventoryStocks as $row): ?>
                        <tr onclick="window.location.href='inventory.php'">
                            <td><?= htmlspecialchars($row['generic_name']) ?></td>
                            <td><?= htmlspecialchars($row['brand_name']) ?></td>
                            <td><?= htmlspecialchars($row['dosage_strength']) ?></td>
                            <td><?= htmlspecialchars($row['dosage_form']) ?></td>
                            <td><?= htmlspecialchars($row['pharmacologic_category']) ?></td>
                            <td><?= htmlspecialchars($row['packaging']) ?></td>
                            <td class="<?= $row['available_stocks'] < 10 ? 'stock-low' : 'stock-ok' ?>">
                                <?= htmlspecialchars($row['available_stocks']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages4; $i++): ?>
                <a href="?inventory_page=<?= $i ?>#inventory" <?= ($i == $inventoryPage) ? 'class="active"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
