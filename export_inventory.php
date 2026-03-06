<?php
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=inventory_export.csv');

$output = fopen('php://output', 'w');

// Write CSV column headers
fputcsv($output, ['Generic Name', 'Brand Name', 'Dosage Strength', 'Dosage Form', 'Pharmacologic Category', 'Packaging', 'Available Stocks']);

// Fetch and write rows
$stmt = $pdo->query("SELECT * FROM inventory ORDER BY id ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['generic_name'],
        $row['brand_name'],
        $row['dosage_strength'],
        $row['dosage_form'],
        $row['pharmacologic_category'],
        $row['packaging'],
        $row['available_stocks'],
    ]);
}

fclose($output);
exit;
?>
