<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    if (($handle = fopen($file, 'r')) !== false) {
        // Skip header row
        fgetcsv($handle);

        $stmt = $pdo->prepare("INSERT INTO inventory (generic_name, brand_name, dosage_strength, dosage_form, pharmacologic_category, packaging, available_stocks) VALUES (?, ?, ?, ?, ?, ?, ?)");

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) < 7) continue; // skip incomplete rows

            $stmt->execute([
                $data[0], // Generic Name
                $data[1], // Brand Name
                $data[2], // Dosage Strength
                $data[3], // Dosage Form
                $data[4], // Pharmacologic Category
                $data[5], // Packaging
                (int)$data[6] // Available Stocks
            ]);
        }

        fclose($handle);
    }

    header("Location: inventory.php");
    exit;
}
?>
