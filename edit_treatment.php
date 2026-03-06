<?php
include 'db.php';
include 'header.php';

if (
    !isset($_GET['id'], $_GET['patient_id']) ||
    !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) ||
    !filter_var($_GET['patient_id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
) {
    die("Invalid request.");
}

$treatment_id = (int)$_GET['id'];
$patient_id   = (int)$_GET['patient_id'];

$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
if (!$patient) die("Patient not found.");

$stmt = $pdo->prepare("SELECT * FROM treatments WHERE id = ? AND patient_id = ?");
$stmt->execute([$treatment_id, $patient_id]);
$treatment = $stmt->fetch();
if (!$treatment) die("Treatment not found.");

$stmt = $pdo->prepare("SELECT visit_number, dentist, appointment_date, clinic FROM appointments WHERE patient_id = ? AND status = 'pending' ORDER BY appointment_date DESC");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT tooth_number, condition_code, procedure_code FROM treatment_teeth WHERE treatment_id = ?");
$stmt->execute([$treatment_id]);
$existing_teeth = $stmt->fetchAll(PDO::FETCH_ASSOC);

$teeth_data = [];
foreach ($existing_teeth as $row) {
    $teeth_data[$row['tooth_number']] = [
        'condition_code' => $row['condition_code'],
        'procedure_code' => $row['procedure_code']
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visit_id         = $_POST['visit_id'] ?? '';
    $dentist          = $_POST['dentist'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $clinic           = $_POST['clinic'] ?? '';
    $tooth_conditions = $_POST['tooth'] ?? [];
    $tooth_procedures = $_POST['procedure'] ?? [];

    if (!$visit_id || !$dentist || !$appointment_date || !$clinic) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE treatments SET visit_id = ?, dentist = ?, appointment_date = ?, clinic = ? WHERE id = ? AND patient_id = ?");
        $stmt->execute([$visit_id, $dentist, $appointment_date, $clinic, $treatment_id, $patient_id]);

        $pdo->prepare("DELETE FROM treatment_teeth WHERE treatment_id = ?")->execute([$treatment_id]);

        $stmt_teeth = $pdo->prepare("INSERT INTO treatment_teeth (treatment_id, tooth_number, condition_code, procedure_code) VALUES (?, ?, ?, ?)");
        foreach ($tooth_conditions as $tooth_number => $condition) {
            $condition = trim($condition);
            $procedure = trim($tooth_procedures[$tooth_number] ?? '');
            if ($condition !== '' || $procedure !== '') {
                $stmt_teeth->execute([$treatment_id, $tooth_number, $condition, $procedure]);
            }
        }

        header("Location: profile-view.php?id=$patient_id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Treatment — PUP Dental</title>
    <link rel="stylesheet" href="./style/edit_treatment.css">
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
                <div class="header-subtitle">Edit Treatment</div>
            </div>
        </div>
        <a class="header-back" href="profile-view.php?id=<?= $patient_id ?>">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Profile
        </a>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1>Edit Treatment</h1>
        <p class="subtitle">Patient: <strong><?= htmlspecialchars($patient['name']) ?></strong></p>
        <div class="title-accent"></div>
    </div>

    <?php if (isset($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="treatment-form">

        <!-- ===== VISIT DETAILS ===== -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <span class="card-title">Visit Details</span>
            </div>
            <div class="card-body">
                <div class="form-grid">

                    <div class="field-group">
                        <label for="visit_id">Visit ID</label>
                        <div class="select-wrap">
                            <select name="visit_id" id="visit_id" required>
                                <option value="">-- Select Visit --</option>
                                <?php foreach ($appointments as $appt): ?>
                                    <option value="<?= htmlspecialchars($appt['visit_number']) ?>"
                                        data-dentist="<?= htmlspecialchars($appt['dentist']) ?>"
                                        data-appointment_date="<?= htmlspecialchars($appt['appointment_date']) ?>"
                                        data-clinic="<?= htmlspecialchars($appt['clinic']) ?>"
                                        <?= ($appt['visit_number'] == $treatment['visit_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($appt['visit_number']) ?> (<?= htmlspecialchars($appt['appointment_date']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="dentist">Dentist</label>
                        <input type="text" name="dentist" id="dentist"
                               value="<?= htmlspecialchars($treatment['dentist']) ?>"
                               required readonly>
                    </div>

                    <div class="field-group">
                        <label for="appointment_date">Appointment Date</label>
                        <input type="date" name="appointment_date" id="appointment_date"
                               value="<?= htmlspecialchars($treatment['appointment_date']) ?>"
                               required readonly>
                    </div>

                    <div class="field-group">
                        <label for="clinic">Clinic</label>
                        <input type="text" name="clinic" id="clinic"
                               value="<?= htmlspecialchars($treatment['clinic']) ?>"
                               required readonly>
                    </div>

                </div>
            </div>
        </div>


        <!-- ===== DENTAL CHART ===== -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/></svg>
                </div>
                <span class="card-title">Dental Chart</span>
            </div>
            <div class="chart-section">
                <div class="dental-chart-wrap">
                    <div id="dental-chart-container"></div>
                </div>
            </div>
        </div>


        <!-- ===== REMARKS ===== -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <span class="card-title">Remarks</span>
            </div>
            <div class="card-body">
                <div class="remarks-box" id="remarks">
                    <span class="remarks-empty">No data selected.</span>
                </div>
            </div>
        </div>


        <!-- ===== FORM ACTIONS ===== -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Update Treatment
            </button>
            <a href="profile-view.php?id=<?= $patient_id ?>" class="btn btn-outline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Cancel
            </a>
        </div>

    </form>
</div><!-- /.page-wrapper -->


<!-- ===== JAVASCRIPT (unchanged logic) ===== -->
<script>
document.getElementById('visit_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    document.getElementById('dentist').value          = selected.dataset.dentist || '';
    document.getElementById('appointment_date').value = selected.dataset.appointment_date || '';
    document.getElementById('clinic').value           = selected.dataset.clinic || '';
});

const imageSrc = "tooth.png";
const rows = [
    [[55,54,53,52,51], [61,62,63,64,65]],
    [[18,17,16,15,14,13,12,11], [21,22,23,24,25,26,27,28]],
    [[48,47,46,45,44,43,42,41], [31,32,33,34,35,36,37,38]],
    [[85,84,83,82,81], [71,72,73,74,75]]
];

const conditionOptions = [
    ["","-- Condition --"],["D","Decayed"],["M","Missing due to Caries"],
    ["F","Filled"],["I","Caries for Extraction"],["RF","Root Fragment"],
    ["MO","Missing Other"],["Im","Impacted"]
];

const procedureOptions = [
    ["","-- Procedure --"],["J","Jacket Crown"],["A","Amalgam Filling"],
    ["AB","Abutment"],["P","Pontic"],["In","Inlay"],["LC","Light Cure Composite"],
    ["Rm","Removable Denture"],["X","Extraction (Caries)"],["XO","Extraction (Other)"],
    ["√","Present"],["Cm","Congenitally Missing"],["Sp","Supernumerary"]
];

const codeToLabel = Object.fromEntries([...conditionOptions, ...procedureOptions]);
const existingTeeth = <?= json_encode($teeth_data); ?>;
const container = document.getElementById('dental-chart-container');

function createSelect(namePrefix, id, value) {
    const select = document.createElement("select");
    select.name = `${namePrefix}[${id}]`;
    select.id   = `${namePrefix}[${id}]`;
    const options = namePrefix === "tooth" ? conditionOptions : procedureOptions;
    for (const [val, label] of options) {
        const option = document.createElement("option");
        option.value = val;
        option.textContent = label;
        if (val === value) option.selected = true;
        select.appendChild(option);
    }
    return select;
}

function createToothElement(toothId) {
    const div = document.createElement("div");
    div.className = "tooth";

    const img = document.createElement("img");
    img.src = imageSrc;
    img.alt = `Tooth ${toothId}`;

    const conditionSelect = createSelect("tooth", toothId, existingTeeth[toothId]?.condition_code ?? "");
    const procedureSelect = createSelect("procedure", toothId, existingTeeth[toothId]?.procedure_code ?? "");

    const label = document.createElement("label");
    label.setAttribute("for", toothId);
    label.textContent = toothId;

    div.appendChild(img);
    div.appendChild(conditionSelect);
    div.appendChild(procedureSelect);
    div.appendChild(label);

    return div;
}

for (const row of rows) {
    const rowDiv = document.createElement("div");
    rowDiv.className = "row";

    for (const tooth of row[0]) rowDiv.appendChild(createToothElement(tooth));

    const gap = document.createElement("div");
    gap.className = "chart-divider";
    rowDiv.appendChild(gap);

    for (const tooth of row[1]) rowDiv.appendChild(createToothElement(tooth));

    container.appendChild(rowDiv);
}

function updateRemarks() {
    const conditions = [];
    const treatments = [];

    document.querySelectorAll('select[name^="tooth"]').forEach(select => {
        const toothId   = select.name.match(/\[(\d+)\]/)[1];
        const condition = select.value;
        const procedure = document.querySelector(`select[name="procedure[${toothId}]"]`)?.value || "";
        if (condition) conditions.push(`${toothId} (${codeToLabel[condition]})`);
        if (procedure) treatments.push(`${toothId} (${codeToLabel[procedure]})`);
    });

    let remark = '';
    if (conditions.length) remark += `There is a condition on tooth/teeth: ${conditions.join(", ")}. `;
    if (treatments.length) remark += `Then, Treatment planned: ${treatments.join(", ")}.`;

    const el = document.getElementById("remarks");
    el.innerHTML = remark
        ? remark
        : '<span class="remarks-empty">No data selected.</span>';
}

document.getElementById("treatment-form").addEventListener("change", updateRemarks);
updateRemarks();
</script>

</body>
</html>
