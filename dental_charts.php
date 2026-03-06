<?php
include 'db.php';
include 'header.php';

$patient_id = $_GET['patient_id'] ?? null;
if (!$patient_id || !filter_var($patient_id, FILTER_VALIDATE_INT)) {
    die("Invalid patient ID.");
}
?>

<h2>🦷 Dental Chart</h2>
<p>This is a placeholder for the visual chart. You can later use JavaScript or a library to draw teeth and mark conditions.</p>

<img src="dental_chart_placeholder.png" alt="Dental Chart" style="width:100%; max-width:600px;">

<!-- Example editable form for chart notes -->
<form method="POST" action="save_chart_notes.php">
    <input type="hidden" name="patient_id" value="<?= $patient_id ?>">
    <label for="notes">Chart Notes:</label><br>
    <textarea name="notes" rows="5" cols="50" placeholder="e.g., Tooth 11 - cavity noted, Tooth 36 - filled."></textarea><br><br>
    <button type="submit">💾 Save Notes</button>
</form>

<a href="patient_view.php?id=<?= $patient_id ?>"><button>← Back to Patient</button></a>
