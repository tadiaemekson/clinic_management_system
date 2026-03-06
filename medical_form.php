<?php
include 'db.php';
include 'header.php';

$patient_id = (int)($_GET['patient_id'] ?? 0);
if ($patient_id <= 0) die("Invalid patient ID.");

$stmt = $pdo->prepare("SELECT * FROM medical_forms WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$formData = $stmt->fetch(PDO::FETCH_ASSOC);

$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'gum_treatment','difficult_extraction','extraction_when','bleeding_after_extraction',
        'dentures','placement_date','orthodontic','ortho_completion_date','additional_concerns',
        'good_health','health_details','last_exam','illness_treatment','hospitalized','hospital_details',
        'allergy_medicines','allergy_foods','allergy_others','medication','pregnant','nursing',
        'birth_control','tobacco','tobacco_day','tobacco_week','additional_info',
        'emergency_contact','relation_to_patient','emergency_number','signature','patient_contact'
    ];

    $values = [];
    foreach ($fields as $field) $values[$field] = $_POST[$field] ?? null;

    $conditions = isset($_POST['conditions']) ? json_encode($_POST['conditions']) : null;
    $aches      = isset($_POST['aches'])      ? json_encode($_POST['aches'])      : null;

    if ($formData) {
        $sql  = "UPDATE medical_forms SET " . implode(' = ?, ', $fields) . " = ?, conditions = ?, aches = ? WHERE patient_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([...array_values($values), $conditions, $aches, $patient_id]);
    } else {
        $sql  = "INSERT INTO medical_forms (patient_id, " . implode(', ', $fields) . ", conditions, aches)
                 VALUES (?, " . str_repeat('?, ', count($fields)) . "?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$patient_id, ...array_values($values), $conditions, $aches]);
    }

    $saved = true;

    $stmt = $pdo->prepare("SELECT * FROM medical_forms WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    $formData = $stmt->fetch(PDO::FETCH_ASSOC);
}

$selected_conditions = json_decode($formData['conditions'] ?? '[]', true);
$selected_aches      = json_decode($formData['aches']      ?? '[]', true);

$conditions_list = [
    "AID / HIV","ALCOHOL OR CHEMICAL DEPENDENCY","ARTHRITIS/ RHEUMATISM",
    "ARTIFICIAL JOINTS OR VALVES","ASTHMA","BLOOD TRANSFUSION",
    "CANCER/RADIOTHERAPY/ CHEMOTHERAPY","DIABETES","EATING DISORDERS",
    "EPILEPSY/ SEIZURES","FAINTING/ DIZZY SPELLS","HIGH/ LOW BLOOD PRESSURE",
    "HYPER/HYPO GLYCEMIA","KIDNEY DISEASE","LIVER DISEASE (HEPATITIS/JAUNDICE)",
    "MENTAL/ NERVOUS DISORDER","STOMACH ULCERS","STROKE",
    "TUBERCULOSIS","VENEREAL/ COMMUNICABLE DISEASE"
];

$aches_list = ['Headaches','Earaches','Neck Aches'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History Form — PUP Dental</title>
    <link rel="stylesheet" href="./style/medical_form.css">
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
                <div class="header-subtitle">Medical History Form</div>
            </div>
        </div>
        <div class="header-actions">
            <button class="header-back" onclick="window.print()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </button>
            <a class="header-back" href="profile-view.php?id=<?= $patient_id ?>">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Profile
            </a>
        </div>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <div class="page-title-bar">
        <h1>Dental &amp; Medical History Form</h1>
        <p class="subtitle">Complete all sections accurately. This information is kept confidential.</p>
        <div class="title-accent"></div>
    </div>

    <?php if ($saved): ?>
        <div class="alert-success">✅ Medical form saved successfully!</div>
    <?php endif; ?>

    <form method="POST">

        <!-- ===== DENTAL HISTORY ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/></svg>
                </div>
                <span class="section-title">Dental History</span>
            </div>
            <div class="section-body">

                <div class="field-row">
                    <div class="field-group">
                        <label>Periodontal (gum) treatment?</label>
                        <input type="text" name="gum_treatment" value="<?= htmlspecialchars($formData['gum_treatment'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Prolonged bleeding after extraction?</label>
                        <input type="text" name="bleeding_after_extraction" value="<?= htmlspecialchars($formData['bleeding_after_extraction'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row triple">
                    <div class="field-group">
                        <label>Difficult extraction before?</label>
                        <input type="text" name="difficult_extraction" value="<?= htmlspecialchars($formData['difficult_extraction'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>If yes, when?</label>
                        <input type="text" name="extraction_when" value="<?= htmlspecialchars($formData['extraction_when'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>&nbsp;</label>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label>Wear complete / partial dentures?</label>
                        <input type="text" name="dentures" value="<?= htmlspecialchars($formData['dentures'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Date of placement</label>
                        <input type="text" name="placement_date" value="<?= htmlspecialchars($formData['placement_date'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label>Orthodontic treatment?</label>
                        <input type="text" name="orthodontic" value="<?= htmlspecialchars($formData['orthodontic'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Date of completion</label>
                        <input type="text" name="ortho_completion_date" value="<?= htmlspecialchars($formData['ortho_completion_date'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row single">
                    <div class="field-group">
                        <label>Additional concerns</label>
                        <textarea name="additional_concerns"><?= htmlspecialchars($formData['additional_concerns'] ?? '') ?></textarea>
                    </div>
                </div>

            </div>
        </div>


        <!-- ===== MEDICAL HISTORY ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <span class="section-title">Medical History</span>
            </div>
            <div class="section-body">

                <div class="field-row">
                    <div class="field-group">
                        <label>Are you in good health?</label>
                        <div class="radio-group">
                            <label class="radio-label"><input type="radio" name="good_health" value="Yes" <?= ($formData['good_health'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                            <label class="radio-label"><input type="radio" name="good_health" value="No"  <?= ($formData['good_health'] ?? '') === 'No'  ? 'checked' : '' ?>> No</label>
                        </div>
                    </div>
                    <div class="field-group">
                        <label>If no, provide details</label>
                        <input type="text" name="health_details" value="<?= htmlspecialchars($formData['health_details'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label>Last medical examination</label>
                        <input type="text" name="last_exam" value="<?= htmlspecialchars($formData['last_exam'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Receiving treatment for illness?</label>
                        <input type="text" name="illness_treatment" value="<?= htmlspecialchars($formData['illness_treatment'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label>Ever hospitalized?</label>
                        <input type="text" name="hospitalized" value="<?= htmlspecialchars($formData['hospitalized'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>If yes, details</label>
                        <input type="text" name="hospital_details" value="<?= htmlspecialchars($formData['hospital_details'] ?? '') ?>">
                    </div>
                </div>

                <hr class="field-divider">

                <div class="field-row triple">
                    <div class="field-group">
                        <label>Allergy — Medicines</label>
                        <input type="text" name="allergy_medicines" value="<?= htmlspecialchars($formData['allergy_medicines'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Allergy — Foods</label>
                        <input type="text" name="allergy_foods" value="<?= htmlspecialchars($formData['allergy_foods'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Allergy — Others</label>
                        <input type="text" name="allergy_others" value="<?= htmlspecialchars($formData['allergy_others'] ?? '') ?>">
                    </div>
                </div>

                <div class="field-row single">
                    <div class="field-group">
                        <label>Current prescription / non-prescription medication</label>
                        <input type="text" name="medication" value="<?= htmlspecialchars($formData['medication'] ?? '') ?>">
                    </div>
                </div>

                <hr class="field-divider">
                <div class="sub-section-label">For Women Only</div>

                <div class="field-row triple">
                    <div class="field-group">
                        <label>Pregnant?</label>
                        <div class="radio-group">
                            <label class="radio-label"><input type="radio" name="pregnant" value="Yes" <?= ($formData['pregnant'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                            <label class="radio-label"><input type="radio" name="pregnant" value="No"  <?= ($formData['pregnant'] ?? '') === 'No'  ? 'checked' : '' ?>> No</label>
                        </div>
                    </div>
                    <div class="field-group">
                        <label>Nursing?</label>
                        <div class="radio-group">
                            <label class="radio-label"><input type="radio" name="nursing" value="Yes" <?= ($formData['nursing'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                            <label class="radio-label"><input type="radio" name="nursing" value="No"  <?= ($formData['nursing'] ?? '') === 'No'  ? 'checked' : '' ?>> No</label>
                        </div>
                    </div>
                    <div class="field-group">
                        <label>Taking birth control pills?</label>
                        <div class="radio-group">
                            <label class="radio-label"><input type="radio" name="birth_control" value="Yes" <?= ($formData['birth_control'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                            <label class="radio-label"><input type="radio" name="birth_control" value="No"  <?= ($formData['birth_control'] ?? '') === 'No'  ? 'checked' : '' ?>> No</label>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- ===== MEDICAL CONDITIONS ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon accent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <span class="section-title">Medical Conditions</span>
            </div>
            <div class="section-body">
                <p style="font-size:0.8rem;color:var(--text-mid);margin-bottom:12px;">Check all that apply to you.</p>
                <div class="checkbox-grid">
                    <?php foreach ($conditions_list as $cond):
                        $checked = in_array($cond, $selected_conditions) ? 'checked' : '';
                    ?>
                        <label class="checkbox-label">
                            <input type="checkbox" name="conditions[]" value="<?= htmlspecialchars($cond) ?>" <?= $checked ?>>
                            <?= htmlspecialchars($cond) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>


        <!-- ===== ADDITIONAL QUESTIONS ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon warn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <span class="section-title">Additional Questions</span>
            </div>
            <div class="section-body">

                <div class="field-row triple">
                    <div class="field-group">
                        <label>Tobacco use?</label>
                        <div class="radio-group">
                            <label class="radio-label"><input type="radio" name="tobacco" value="Yes" <?= ($formData['tobacco'] ?? '') === 'Yes' ? 'checked' : '' ?>> Yes</label>
                            <label class="radio-label"><input type="radio" name="tobacco" value="No"  <?= ($formData['tobacco'] ?? '') === 'No'  ? 'checked' : '' ?>> No</label>
                        </div>
                    </div>
                    <div class="field-group">
                        <label>How much per day?</label>
                        <input type="text" name="tobacco_day" value="<?= htmlspecialchars($formData['tobacco_day'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Per week?</label>
                        <input type="text" name="tobacco_week" value="<?= htmlspecialchars($formData['tobacco_week'] ?? '') ?>">
                    </div>
                </div>

                <hr class="field-divider">

                <p style="font-size:0.8rem;color:var(--text-mid);margin-bottom:10px;">Do you suffer from any of the following?</p>
                <div class="checkbox-grid" style="grid-template-columns: repeat(auto-fill, minmax(160px,1fr));">
                    <?php foreach ($aches_list as $ache):
                        $checked = in_array($ache, $selected_aches) ? 'checked' : '';
                    ?>
                        <label class="checkbox-label">
                            <input type="checkbox" name="aches[]" value="<?= htmlspecialchars($ache) ?>" <?= $checked ?>>
                            <?= htmlspecialchars($ache) ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="field-row single" style="margin-top:16px;">
                    <div class="field-group">
                        <label>Any additional information?</label>
                        <textarea name="additional_info"><?= htmlspecialchars($formData['additional_info'] ?? '') ?></textarea>
                    </div>
                </div>

            </div>
        </div>


        <!-- ===== EMERGENCY CONTACT ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.08 5.18 2 2 0 0 1 5.09 3H8a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L9.09 10.91A16 16 0 0 0 13.09 14.91l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16z"/></svg>
                </div>
                <span class="section-title">Emergency Contact</span>
            </div>
            <div class="section-body">
                <div class="field-row triple">
                    <div class="field-group">
                        <label>Person to Contact</label>
                        <input type="text" name="emergency_contact" value="<?= htmlspecialchars($formData['emergency_contact'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Relation to Patient</label>
                        <input type="text" name="relation_to_patient" value="<?= htmlspecialchars($formData['relation_to_patient'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Contact Number</label>
                        <input type="text" name="emergency_number" value="<?= htmlspecialchars($formData['emergency_number'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>


        <!-- ===== SIGNATURE ===== -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
                </div>
                <span class="section-title">Patient Declaration</span>
            </div>
            <div class="section-body">
                <div class="field-row">
                    <div class="field-group">
                        <label>Patient's Signature</label>
                        <input type="text" name="signature" value="<?= htmlspecialchars($formData['signature'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Contact Number</label>
                        <input type="text" name="patient_contact" value="<?= htmlspecialchars($formData['patient_contact'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>


        <!-- ===== FORM ACTIONS ===== -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Form
            </button>
            <button type="button" class="btn btn-gold" onclick="window.print()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </button>
            <a href="profile-view.php?id=<?= $patient_id ?>" class="btn btn-outline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Profile
            </a>
        </div>

    </form>
</div><!-- /.page-wrapper -->

</body>
</html>
