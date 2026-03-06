<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['patient_id']) || !filter_var($_GET['patient_id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
    die("Invalid patient ID.");
}

$patient_id = (int)$_GET['patient_id'];

$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
if (!$patient) die("Patient not found.");

$stmt = $pdo->prepare("
    SELECT a.visit_number, a.dentist, a.appointment_date, a.clinic, c.name AS clinic_name
    FROM appointments a
    LEFT JOIN clinics c ON a.clinic = c.id
    WHERE a.patient_id = ? AND a.status = 'pending'
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        $stmt = $pdo->prepare("INSERT INTO treatments (patient_id, visit_id, dentist, appointment_date, clinic) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patient_id, $visit_id, $dentist, $appointment_date, $clinic]);
        $treatment_id = $pdo->lastInsertId();

        $stmt_teeth = $pdo->prepare("INSERT INTO treatment_teeth (treatment_id, tooth_number, condition_code, procedure_code) VALUES (?, ?, ?, ?)");
        foreach ($tooth_conditions as $tooth_number => $condition) {
            $condition = trim($condition);
            $procedure = trim($tooth_procedures[$tooth_number] ?? '');
            if ($condition !== '' || $procedure !== '') {
                $stmt_teeth->execute([$treatment_id, $tooth_number, $condition, $procedure]);
            }
        }

        header("Location: profile-view.php?id=" . $patient_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Treatment — PUP Dental</title>
    <link rel="stylesheet" href="./style/add_treatment.css">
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
                <div class="header-subtitle">Add Treatment</div>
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

    <div class="page-title-bar">
        <h1>Add Treatment</h1>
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
                                        data-clinic="<?= htmlspecialchars($appt['clinic_name']) ?>">
                                        <?= htmlspecialchars($appt['visit_number']) ?> (<?= htmlspecialchars($appt['appointment_date']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="dentist">Dentist</label>
                        <input type="text" name="dentist" id="dentist" required readonly placeholder="Auto-filled from visit">
                    </div>

                    <div class="field-group">
                        <label for="appointment_date">Appointment Date</label>
                        <input type="date" name="appointment_date" id="appointment_date" required readonly>
                    </div>

                    <div class="field-group">
                        <label for="clinic">Clinic</label>
                        <input type="text" name="clinic" id="clinic" required readonly placeholder="Auto-filled from visit">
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
                    <span class="remarks-empty">Select tooth conditions and procedures above to generate remarks.</span>
                </div>
            </div>
        </div>


        <!-- ===== FORM ACTIONS ===== -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Treatment
            </button>
            <a href="profile-view.php?id=<?= $patient_id ?>" class="btn btn-outline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Cancel
            </a>
        </div>

    </form>
</div><!-- /.page-wrapper -->


<!-- ===== JAVASCRIPT (logic unchanged) ===== -->
<script>
document.getElementById('visit_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    document.getElementById('dentist').value          = selected.getAttribute('data-dentist') || '';
    document.getElementById('appointment_date').value = selected.getAttribute('data-appointment_date') || '';
    document.getElementById('clinic').value           = selected.getAttribute('data-clinic') || '';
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

const container = document.getElementById('dental-chart-container');

function createSelect(namePrefix, id) {
    const select = document.createElement("select");
    select.name = `${namePrefix}[${id}]`;
    select.id   = `${namePrefix}[${id}]`;
    const options = namePrefix === "tooth" ? conditionOptions : procedureOptions;
    for (const [value, label] of options) {
        const opt = document.createElement("option");
        opt.value = value; opt.textContent = label;
        select.appendChild(opt);
    }
    return select;
}

function createToothDiv(t) {
    const toothDiv = document.createElement("div");
    toothDiv.className = "tooth";

    const img = document.createElement("img");
    img.src = imageSrc; img.alt = `Tooth ${t}`;

    const conditionSelect = createSelect("tooth", t);
    const procedureSelect = createSelect("procedure", t);

    const label = document.createElement("label");
    label.setAttribute("for", t);
    label.textContent = t;

    toothDiv.appendChild(img);
    toothDiv.appendChild(conditionSelect);
    toothDiv.appendChild(procedureSelect);
    toothDiv.appendChild(label);
    return toothDiv;
}

for (const row of rows) {
    const divRow = document.createElement("div");
    divRow.className = "row";
    for (const t of row[0]) divRow.appendChild(createToothDiv(t));
    const gap = document.createElement("div");
    gap.className = "chart-divider";
    divRow.appendChild(gap);
    for (const t of row[1]) divRow.appendChild(createToothDiv(t));
    container.appendChild(divRow);
}

// Attach change listeners after chart is built
function attachListeners() {
    document.querySelectorAll('select[name^="tooth"], select[name^="procedure"]').forEach(select => {
        select.addEventListener('change', updateRemarks);
    });
}

function updateRemarks() {
    const toothConditions = {};
    const toothTreatments = {};

    document.querySelectorAll('select[name^="tooth"]').forEach(select => {
        const tooth = select.name.match(/\[(\d+)\]/)[1];
        if (select.value) toothConditions[tooth] = select.value;
    });

    document.querySelectorAll('select[name^="procedure"]').forEach(select => {
        const tooth = select.name.match(/\[(\d+)\]/)[1];
        if (select.value) toothTreatments[tooth] = select.value;
    });

    const condMap = { "D":"Decayed","M":"Missing due to Caries","F":"Filled","I":"Caries for Extraction","RF":"Root Fragment","MO":"Missing Other","Im":"Impacted" };
    const procMap = { "J":"Jacket Crown","A":"Amalgam Filling","AB":"Abutment","P":"Pontic","In":"Inlay","LC":"Light Cure Composite","Rm":"Removable Denture","X":"Extraction (Caries)","XO":"Extraction (Other)","√":"Present","Cm":"Congenitally Missing","Sp":"Supernumerary" };

    let conditionRemark = "";
    if (Object.keys(toothConditions).length > 0) {
        const condGroups = {};
        for (const [tooth, cond] of Object.entries(toothConditions)) {
            const label = condMap[cond] || cond;
            if (!condGroups[label]) condGroups[label] = [];
            condGroups[label].push(tooth);
        }
        const parts = Object.entries(condGroups).map(([cond, teeth]) => `${teeth.join(", ")} (${cond})`);
        conditionRemark = `There ${Object.keys(toothConditions).length > 1 ? "are" : "is"} a condition on tooth/teeth: ${parts.join("; ")}`;
    }

    let treatmentRemark = "";
    if (Object.keys(toothTreatments).length > 0) {
        const procGroups = {};
        for (const [tooth, proc] of Object.entries(toothTreatments)) {
            const label = procMap[proc] || proc;
            if (!procGroups[label]) procGroups[label] = [];
            procGroups[label].push(tooth);
        }
        const parts = Object.entries(procGroups).map(([proc, teeth]) => `${teeth.join(", ")} (${proc})`);
        treatmentRemark = `Treatment planned: ${parts.join("; ")}`;
    }

    let fullRemark = '';
    if (conditionRemark && treatmentRemark) fullRemark = conditionRemark + ". Then, " + treatmentRemark + ".";
    else if (conditionRemark) fullRemark = conditionRemark + ".";
    else if (treatmentRemark) fullRemark = treatmentRemark + ".";

    const el = document.getElementById("remarks");
    el.innerHTML = fullRemark
        ? fullRemark
        : '<span class="remarks-empty">Select tooth conditions and procedures above to generate remarks.</span>';
}

attachListeners();
</script>

</body>
</html>
