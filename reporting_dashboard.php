<?php
include 'db.php';
include 'header.php';

$report_type = $_GET['type'] ?? 'daily_appointments';
$page        = max(1, intval($_GET['page'] ?? 1));
$perPage     = 10;
$offset      = ($page - 1) * $perPage;

function fetchReportData($pdo, $type) {
    switch ($type) {
        case 'daily_appointments':
            $monthFilter = $_GET['month_filter'] ?? '';
            $sql = "SELECT DATE(appointment_date) AS day, COUNT(*) AS total_appointments FROM appointments";
            if (!empty($monthFilter)) {
                $year  = (int)substr($monthFilter, 0, 4);
                $month = (int)substr($monthFilter, 5, 2);
                $sql  .= " WHERE YEAR(appointment_date) = $year AND MONTH(appointment_date) = $month";
            }
            $sql .= " GROUP BY day ORDER BY day DESC";
            return ['sql' => $sql];

        case 'monthly_appointments':
            return ['sql' => "SELECT DATE_FORMAT(appointment_date, '%Y-%m') AS month, COUNT(*) AS total_appointments FROM appointments GROUP BY month ORDER BY month DESC"];

        case 'quarterly_appointments':
            return ['sql' => "SELECT CONCAT(YEAR(appointment_date), ' Q', QUARTER(appointment_date)) AS quarter, COUNT(*) AS total_appointments FROM appointments GROUP BY quarter ORDER BY YEAR(appointment_date) DESC, QUARTER(appointment_date) ASC"];

        case 'halfyearly_appointments':
            return ['sql' => "SELECT CONCAT(YEAR(appointment_date), ' H', IF(MONTH(appointment_date) <= 6, 1, 2)) AS half_year, COUNT(*) AS total_appointments FROM appointments GROUP BY half_year ORDER BY YEAR(appointment_date) DESC, half_year ASC"];

        case 'yearly_appointments':
            return ['sql' => "SELECT YEAR(appointment_date) AS year, COUNT(*) AS total_appointments FROM appointments GROUP BY year ORDER BY year DESC"];

        case 'fiveyear_appointments':
            return ['sql' => "SELECT CONCAT(FLOOR(YEAR(appointment_date)/5)*5, '-', FLOOR(YEAR(appointment_date)/5)*5 + 4) AS five_year_period, COUNT(*) AS total_appointments FROM appointments GROUP BY five_year_period ORDER BY five_year_period DESC"];

        case 'patient_count':
            return ['sql' => "
                SELECT p.name,
                    COALESCE(a.appointment_count, 0) AS appointment_count,
                    COALESCE(t.treatment_count, 0) AS treatment_count,
                    COALESCE(pr.prescription_count, 0) AS prescription_count
                FROM patients p
                LEFT JOIN (SELECT patient_id, COUNT(*) AS appointment_count FROM appointments GROUP BY patient_id) a ON p.id = a.patient_id
                LEFT JOIN (SELECT patient_id, COUNT(*) AS treatment_count FROM treatments GROUP BY patient_id) t ON p.id = t.patient_id
                LEFT JOIN (SELECT patient_id, COUNT(*) AS prescription_count FROM prescriptions GROUP BY patient_id) pr ON p.id = pr.patient_id
                ORDER BY p.name ASC
            "];

        case 'dentist_performance':
            return ['sql' => "SELECT dentist, COUNT(*) AS appointments_handled FROM appointments GROUP BY dentist ORDER BY appointments_handled DESC"];

        case 'inventory':
            return ['sql' => "SELECT generic_name, brand_name, dosage_strength, pharmacologic_category, available_stocks FROM inventory ORDER BY available_stocks ASC"];

        default:
            return null;
    }
}

$reportLabels = [
    'daily_appointments'   => 'Daily Appointments',
    'monthly_appointments' => 'Monthly Appointments',
    'quarterly_appointments'  => 'Quarterly Appointments',
    'halfyearly_appointments' => 'Half-Yearly Appointments',
    'yearly_appointments'  => 'Yearly Appointments',
    'fiveyear_appointments'=> 'Five-Year Appointments',
    'patient_count'        => 'Patients',
    'dentist_performance'  => 'Dentist Performance',
    'inventory'            => 'Inventory',
];

$config = fetchReportData($pdo, $report_type);

if ($report_type === 'patient_count') {
    $totalRows  = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
    $totalPages = ceil($totalRows / $perPage);
    $data       = $pdo->query($config['sql'] . " LIMIT $perPage OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($config) {
    $totalRows  = $pdo->query("SELECT COUNT(*) FROM ({$config['sql']}) as subquery")->fetchColumn();
    $totalPages = ceil($totalRows / $perPage);
    $data       = $pdo->query($config['sql'] . " LIMIT $perPage OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $data = []; $totalPages = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporting & Analytics — PUP Dental</title>
    <link rel="stylesheet" href="./style/reporting_dashboard.css">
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
                <div class="header-subtitle">Reporting &amp; Analytics</div>
            </div>
        </div>
        <button class="header-back" onclick="window.location.href='index.php'">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Dashboard
        </button>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <div>
            <h1>Reporting &amp; Analytics</h1>
            <p class="subtitle"><?= htmlspecialchars($reportLabels[$report_type] ?? ucwords(str_replace('_', ' ', $report_type))) ?></p>
            <div class="title-accent"></div>
        </div>
        <div class="footer-actions" style="padding-top:0;">
            <button class="btn btn-gold" onclick="window.print()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </button>
        </div>
    </div>


    <!-- ===== CONTROLS ===== -->
    <div class="controls-card">

        <!-- Report Type Selector -->
        <div class="control-group">
            <label for="report-type">Report Type</label>
            <form method="GET" id="type-form">
                <div class="select-wrap">
                    <select name="type" id="report-type" onchange="document.getElementById('type-form').submit()">
                        <?php foreach ($reportLabels as $val => $label): ?>
                            <option value="<?= $val ?>" <?= $report_type === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <!-- Month Filter (daily only) -->
        <?php if ($report_type === 'daily_appointments'): ?>
        <form method="GET" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
            <input type="hidden" name="type" value="daily_appointments">
            <div class="control-group">
                <label for="month_filter">Filter by Month &amp; Year</label>
                <input type="month" id="month_filter" name="month_filter"
                       value="<?= htmlspecialchars($_GET['month_filter'] ?? '') ?>">
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                    Filter
                </button>
                <button type="button" class="btn btn-outline" onclick="window.location.href='?type=daily_appointments'">Clear</button>
            </div>
        </form>
        <?php endif; ?>

    </div>


    <!-- ===== REPORT TABLE ===== -->
    <?php if (!empty($data)): ?>
    <div class="report-card" id="report-table">
        <div class="report-card-header">
            <div class="report-card-header-left">
                <div class="report-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <span class="report-title"><?= htmlspecialchars($reportLabels[$report_type] ?? ucwords(str_replace('_', ' ', $report_type))) ?></span>
            </div>
            <span style="font-size:0.75rem; color:var(--text-mid);">
                Page <?= $page ?> of <?= $totalPages ?>
            </span>
        </div>

        <?php
        $columns = array_keys($data[0]);
        $totals  = array_fill_keys($columns, 0);
        foreach ($data as $row) {
            foreach ($row as $key => $value) {
                if (is_numeric($value)) $totals[$key] += $value;
            }
        }
        ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $col))) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <?php foreach ($row as $key => $value):
                                $cellClass = '';
                                if ($key === 'available_stocks') {
                                    $cellClass = (int)$value < 10 ? 'stock-low' : 'stock-ok';
                                }
                            ?>
                                <td <?= $cellClass ? "class=\"$cellClass\"" : '' ?>><?= htmlspecialchars($value) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Grand Total Row -->
                    <tr class="grand-total-row">
                        <?php foreach ($columns as $index => $key): ?>
                            <td>
                                <?php if ($index === 0): ?>
                                    Grand Total
                                <?php elseif (is_numeric($totals[$key]) && $totals[$key] != 0): ?>
                                    <?= htmlspecialchars($totals[$key]) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?type=<?= urlencode($report_type) ?>&page=<?= $i ?><?= isset($_GET['month_filter']) ? '&month_filter='.urlencode($_GET['month_filter']) : '' ?>#report-table"
                   class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

    </div>

    <?php else: ?>
    <div class="report-card">
        <div class="empty-state">No data available for this report.</div>
    </div>
    <?php endif; ?>

</div><!-- /.page-wrapper -->

</body>
</html>
