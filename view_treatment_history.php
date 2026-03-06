<?php
include 'db.php';
include 'header.php';

// Validate treatment ID and patient ID
if (
    !isset($_GET['id'], $_GET['patient_id']) || 
    !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) || 
    !filter_var($_GET['patient_id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
) {
    die("Invalid request.");
}

$treatment_id = (int)$_GET['id'];
$patient_id = (int)$_GET['patient_id'];

// Fetch patient info
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
if (!$patient) die("Patient not found.");

// Fetch treatment data
$stmt = $pdo->prepare("SELECT * FROM treatments WHERE id = ? AND patient_id = ?");
$stmt->execute([$treatment_id, $patient_id]);
$treatment = $stmt->fetch();
if (!$treatment) die("Treatment not found.");

// Fetch pending appointments for select options
$stmt = $pdo->prepare("SELECT visit_number, dentist, appointment_date, clinic FROM appointments WHERE patient_id = ? AND status = 'pending' ORDER BY appointment_date DESC");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing tooth details
$stmt = $pdo->prepare("SELECT tooth_number, condition_code, procedure_code FROM treatment_teeth WHERE treatment_id = ?");
$stmt->execute([$treatment_id]);
$existing_teeth = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format existing teeth data for easy lookup
$teeth_data = [];
foreach ($existing_teeth as $row) {
    $teeth_data[$row['tooth_number']] = [
        'condition_code' => $row['condition_code'],
        'procedure_code' => $row['procedure_code']
    ];
}

// Handle form submission (similar to your add script, omitted here for brevity)

?>

<style>
    .row {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    button{
      display: flex;      
    }
    h2{
      text-align: center;
    }
    .tooth {
      margin: 0 6px;
      text-align: center;
    }
    select {
      display: block;
      width: 100px;
      margin-top: 5px;
    }
    label {
      font-weight: bold;
    }
    .gap {
      width: 40px;
    }
    .tooth img {
      width: 40px;
      height: 40px;
      object-fit: contain;
    }
</style>

<h2> View Treatment History <?= htmlspecialchars($patient['name']) ?></h2>
<hr style="border: 1px solid #ccc;">

<form method="POST" id="treatment-form">
    <table cellpadding="10">
        <tr>
            <td><strong>Visit ID:</strong></td>
            <td>
                <select name="visit_id" id="visit_id" required disabled>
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
            </td>
        </tr>
        <tr>
            <td><strong>Dentist:</strong></td>
            <td><input type="text" name="dentist" id="dentist" value="<?= htmlspecialchars($treatment['dentist']) ?>" required readonly disabled></td>
        </tr>
        <tr>
            <td><strong>Appointment Date:</strong></td>
            <td><input type="date" name="appointment_date" id="appointment_date" value="<?= htmlspecialchars($treatment['appointment_date']) ?>" required readonly disabled></td>
        </tr>
        <tr>
            <td><strong>Clinic:</strong></td>
            <td><input type="text" name="clinic" id="clinic" value="<?= htmlspecialchars($treatment['clinic']) ?>" required readonly disabled></td>
        </tr>
    </table>

    <h3>Dental Chart</h3>
    <div id="dental-chart-container"></div>
    <h3>Remarks</h3>
    <p id="remarks" style="margin-top: 20px; font-weight: bold;"></p>

    <p>
        <a href="profile-view.php?id=<?= $patient_id ?>"><button type="button">Back to profile</button></a>
    </p>
</form>

<script>
document.getElementById('visit_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    document.getElementById('dentist').value = selected.getAttribute('data-dentist') || '';
    document.getElementById('appointment_date').value = selected.getAttribute('data-appointment_date') || '';
    document.getElementById('clinic').value = selected.getAttribute('data-clinic') || '';
});

const imageSrc = "tooth.png";

const rows = [
  [[55, 54, 53, 52, 51], [61, 62, 63, 64, 65]],
  [[18,17,16,15,14,13,12,11], [21,22,23,24,25,26,27,28]],
  [[48,47,46,45,44,43,42,41], [31,32,33,34,35,36,37,38]],
  [[85,84,83,82,81], [71,72,73,74,75]]
];

const conditionOptions = [
  ["", "-- Condition --"],
  ["D", "Decayed"],
  ["M", "Missing due to Caries"],
  ["F", "Filled"],
  ["I", "Caries for Extraction"],
  ["RF", "Root Fragment"],
  ["MO", "Missing Other"],
  ["Im", "Impacted"]
];

const procedureOptions = [
  ["", "-- Procedure --"],
  ["J", "Jacket Crown"],
  ["A", "Amalgam Filling"],
  ["AB", "Abutment"],
  ["P", "Pontic"],
  ["In", "Inlay"],
  ["LC", "Light Cure Composite"],
  ["Rm", "Removable Denture"],
  ["X", "Extraction (Caries)"],
  ["XO", "Extraction (Other)"],
  ["√", "Present"],
  ["Cm", "Congenitally Missing"],
  ["Sp", "Supernumerary"]
];

const container = document.getElementById('dental-chart-container');

// Your PHP data as JSON (make sure $teeth_data is defined in PHP)
const existingTeeth = <?= json_encode($teeth_data) ?> || {};

function createSelect(namePrefix, id, selectedValue) {
  const select = document.createElement("select");
  select.name = `${namePrefix}[${id}]`;
  select.id = `${namePrefix}[${id}]`;
  select.disabled = true;  // <-- Disable the select here

  const options = namePrefix === "tooth" ? conditionOptions : procedureOptions;
  for (const [value, label] of options) {
    const opt = document.createElement("option");
    opt.value = value;
    opt.textContent = label;
    if (value === selectedValue) {
      opt.selected = true;
    }
    select.appendChild(opt);
  }
  return select;
}

function createToothDiv(t) {
  const toothDiv = document.createElement("div");
  toothDiv.className = "tooth";

  const img = document.createElement("img");
  img.src = imageSrc;
  img.alt = `Tooth ${t}`;

  const existingCondition = existingTeeth[t]?.condition_code || "";
  const existingProcedure = existingTeeth[t]?.procedure_code || "";

  const conditionSelect = createSelect("tooth", t, existingCondition);
  const procedureSelect = createSelect("procedure", t, existingProcedure);

  const label = document.createElement("label");
  label.setAttribute("for", `tooth[${t}]`);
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

  // Right side
  for (const t of row[0]) {
    divRow.appendChild(createToothDiv(t));
  }

  // Gap
  const gap = document.createElement("div");
  gap.className = "gap";
  divRow.appendChild(gap);

  // Left side
  for (const t of row[1]) {
    divRow.appendChild(createToothDiv(t));
  }

  container.appendChild(divRow);
}

const remarksEl = document.getElementById('remarks');

function updateRemarks() {
  const toothConditions = {};
  const toothTreatments = {};

  document.querySelectorAll('select[name^="tooth"]').forEach(select => {
    const tooth = select.name.match(/\[(\d+)\]/)[1];
    const val = select.value;
    if (val) {
      toothConditions[tooth] = val;
    }
  });

  document.querySelectorAll('select[name^="procedure"]').forEach(select => {
    const tooth = select.name.match(/\[(\d+)\]/)[1];
    const val = select.value;
    if (val) {
      toothTreatments[tooth] = val;
    }
  });

  // Maps for labels
  const condMap = {
    "D": "Decayed",
    "M": "Missing due to Caries",
    "F": "Filled",
    "I": "Caries for Extraction",
    "RF": "Root Fragment",
    "MO": "Missing Other",
    "Im": "Impacted"
  };

  const procMap = {
    "J": "Jacket Crown",
    "A": "Amalgam Filling",
    "AB": "Abutment",
    "P": "Pontic",
    "In": "Inlay",
    "LC": "Light Cure Composite",
    "Rm": "Removable Denture",
    "X": "Extraction (Caries)",
    "XO": "Extraction (Other)",
    "√": "Present",
    "Cm": "Congenitally Missing",
    "Sp": "Supernumerary"
  };

  // Group conditions by label
  const condGroups = {};
  for (const [tooth, cond] of Object.entries(toothConditions)) {
    const label = condMap[cond] || cond;
    if (!condGroups[label]) condGroups[label] = [];
    condGroups[label].push(tooth);
  }

  // Group procedures by label
  const procGroups = {};
  for (const [tooth, proc] of Object.entries(toothTreatments)) {
    const label = procMap[proc] || proc;
    if (!procGroups[label]) procGroups[label] = [];
    procGroups[label].push(tooth);
  }

  const condStr = Object.entries(condGroups)
    .map(([label, teeth]) => `${label} - Teeth: ${teeth.join(", ")}`)
    .join("; ");

  const procStr = Object.entries(procGroups)
    .map(([label, teeth]) => `${label} - Teeth: ${teeth.join(", ")}`)
    .join("; ");

  let combined = "";
  if(condStr) combined += "Conditions: " + condStr;
  if(procStr) combined += (combined ? "; " : "") + "Treatments: " + procStr;

  remarksEl.textContent = combined || "No remarks.";
}

// Initial update
updateRemarks();
</script>
