<?php
require 'session.php';
include 'connect.php';

checkRole('Doctor');

$docId = (int)$_SESSION['id'];
$docName = $_SESSION['full_name'];

$error = '';
$success = '';
$visitId = (int)($_GET['visit_id'] ?? $_POST['visit_id'] ?? 0);

if ($visitId <= 0) {
    header("Location: doctor_dashboard.php");
    exit();
}

if (!defined('UPLOAD_DIR')) {
    define('UPLOAD_DIR', __DIR__ . '/uploads/');
}
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}


$query = "SELECT pv.id AS visit_id, pv.visit_number, pv.status, pv.allocated_room,
                 p.id AS patient_id, p.patient_uid, p.full_name,
                 p.gender, p.age, p.dob, p.blood_group, p.mobile_number, p.emergency_contact
          FROM patient_visits pv
          JOIN patients p ON pv.patient_id = p.id
          WHERE pv.id = ?
          AND pv.doctor_id = ?
          AND pv.status = 'Vitals Recorded'";

$stmt = mysqli_prepare($con, $query);
if (!$stmt) {
    die("Database error: " . mysqli_error($con));
}
mysqli_stmt_bind_param($stmt, "ii", $visitId, $docId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$visit = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$visit) {
    die("Error: Consultation visit not found or already processed.");
}
$patientId = (int)$visit['patient_id'];


$query = "SELECT * FROM patient_vitals WHERE visit_id = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $visitId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$vitals = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);


$query = "SELECT pv.id AS v_id, pv.visit_number, pv.visit_date,
                 pv.remarks, c.doctor_notes, c.diagnosis,
                 c.prescription, u.full_name AS doc_name,
                 vt.bp, vt.heart_rate, vt.temperature, vt.weight
          FROM patient_visits pv
          LEFT JOIN consultations c ON c.visit_id = pv.id
          LEFT JOIN users u ON c.logged_by = u.id
          LEFT JOIN patient_vitals vt ON vt.visit_id = pv.id
          WHERE pv.patient_id = ?
          AND pv.id != ?
          AND pv.status IN ('Completed', 'Consultation Completed')
          ORDER BY pv.visit_number DESC";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "ii", $patientId, $visitId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$history = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);


$priorMedicines = [];
$pmQuery = "SELECT cp.*, pv.visit_number, pv.visit_date, u.full_name AS doc_name
            FROM consultation_prescriptions cp
            JOIN patient_visits pv ON cp.visit_id = pv.id
            LEFT JOIN users u ON cp.doctor_id = u.id
            WHERE cp.patient_id = ?
            ORDER BY cp.created_at DESC, cp.id DESC";
$pmStmt = mysqli_prepare($con, $pmQuery);
if ($pmStmt) {
    mysqli_stmt_bind_param($pmStmt, "i", $patientId);
    mysqli_stmt_execute($pmStmt);
    $pmRes = mysqli_stmt_get_result($pmStmt);
    if ($pmRes) {
        $priorMedicines = mysqli_fetch_all($pmRes, MYSQLI_ASSOC);
    }
    mysqli_stmt_close($pmStmt);
}


$activeMedsToReview = [];
foreach ($priorMedicines as $pm) {
    $medKey = strtolower(trim($pm['medicine_name']));
    if (!isset($activeMedsToReview[$medKey])) {
        if (($pm['change_type'] ?? '') !== 'Stopped') {
            $activeMedsToReview[$medKey] = $pm;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notes = trim($_POST['doctorNotes'] ?? '');
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $extraInstructions = trim($_POST['extraInstructions'] ?? '');

    
    $newMedNames = $_POST['med_name'] ?? [];
    $newMedStrengths = $_POST['med_strength'] ?? [];
    $newMedDoses = $_POST['med_dose'] ?? [];
    $newMedRoutes = $_POST['med_route'] ?? [];
    $newMedFreqs = $_POST['med_frequency'] ?? [];
    $newMedDurations = $_POST['med_duration'] ?? [];
    $newMedInstructions = $_POST['med_instructions'] ?? [];

    
    $reviewedMedNames = $_POST['rev_med_name'] ?? [];
    $reviewedActions = $_POST['rev_action'] ?? [];
    $reviewedPrevDoses = $_POST['rev_prev_dose'] ?? [];
    $reviewedNewDoses = $_POST['rev_new_dose'] ?? [];
    $reviewedNewFreqs = $_POST['rev_new_freq'] ?? [];
    $reviewedReasons = $_POST['rev_reason'] ?? [];


    $admitInpatient = isset($_POST['admitInpatient']) && $_POST['admitInpatient'] === '1';
    $wardBed = trim($_POST['wardBed'] ?? '');
    $admissionReason = trim($_POST['admissionReason'] ?? '');
    $inpatientTreatmentPlan = trim($_POST['inpatientTreatmentPlan'] ?? '');

    if ($notes === '' || $diagnosis === '') {
        $error = "Clinical Findings and Primary Neurological Diagnosis are required.";
    } elseif ($admitInpatient && $wardBed === '') {
        $error = "Please specify the Ward Bed Number for inpatient admission.";
    } else {
        
        $compiledPrescriptionLines = [];

        
        if (!empty($reviewedMedNames)) {
            foreach ($reviewedMedNames as $idx => $rName) {
                $rAction = $reviewedActions[$idx] ?? 'Continued';
                $rPrev = $reviewedPrevDoses[$idx] ?? '';
                $rNewDose = trim($reviewedNewDoses[$idx] ?? '');
                $rNewFreq = trim($reviewedNewFreqs[$idx] ?? '');
                $rReason = trim($reviewedReasons[$idx] ?? '');

                if ($rAction === 'Stopped') {
                    $compiledPrescriptionLines[] = "[DISCONTINUED] $rName (Previously: $rPrev) - Reason: " . ($rReason ?: 'Clinical decision');
                } elseif ($rAction === 'Increased') {
                    $doseText = $rNewDose ?: $rPrev;
                    $freqText = $rNewFreq ?: 'As prescribed';
                    $compiledPrescriptionLines[] = "[DOSE INCREASED] $rName $doseText, $freqText (Prev: $rPrev) - Reason: " . ($rReason ?: 'Dose escalation');
                } elseif ($rAction === 'Reduced') {
                    $doseText = $rNewDose ?: $rPrev;
                    $freqText = $rNewFreq ?: 'As prescribed';
                    $compiledPrescriptionLines[] = "[DOSE REDUCED] $rName $doseText, $freqText (Prev: $rPrev) - Reason: " . ($rReason ?: 'Dose titration down');
                } elseif ($rAction === 'Replaced') {
                    $doseText = $rNewDose ?: $rPrev;
                    $compiledPrescriptionLines[] = "[REPLACED] $rName with $doseText - Reason: " . ($rReason ?: 'Drug substitution');
                } else {
                    $compiledPrescriptionLines[] = "[CONTINUED] $rName $rPrev";
                }
            }
        }

        
        if (!empty($newMedNames)) {
            foreach ($newMedNames as $idx => $mName) {
                $mName = trim($mName);
                if ($mName === '') continue;
                $mStrength = trim($newMedStrengths[$idx] ?? '');
                $mDose = trim($newMedDoses[$idx] ?? '1 unit');
                $mRoute = trim($newMedRoutes[$idx] ?? 'Oral');
                $mFreq = trim($newMedFreqs[$idx] ?? 'BD');
                $mDur = trim($newMedDurations[$idx] ?? '7 Days');
                $mInst = trim($newMedInstructions[$idx] ?? '');

                $line = "$mName $mStrength | $mDose ($mRoute) | $mFreq | Duration: $mDur";
                if ($mInst !== '') {
                    $line .= " | Instructions: $mInst";
                }
                $compiledPrescriptionLines[] = $line;
            }
        }

        if ($extraInstructions !== '') {
            $compiledPrescriptionLines[] = "\nGeneral Instructions: " . $extraInstructions;
        }

        $prescriptionString = implode("\n", $compiledPrescriptionLines);
        if ($prescriptionString === '') {
            $prescriptionString = "No medications prescribed. General observation & follow-up recommended.";
        }

        $file = $_FILES['docFile'] ?? null;
        $uploadFile = '';
        $documentName = trim($_POST['docName'] ?? 'Clinical Scan');
        $documentType = trim($_POST['docType'] ?? 'Other');

        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $allowed = ['pdf', 'png', 'jpg', 'jpeg', 'docx'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = "Document upload error.";
            } elseif (!in_array($ext, $allowed, true)) {
                $error = "Only PDF, PNG, JPG, JPEG, and DOCX files are allowed.";
            } elseif ($file['size'] > 8 * 1024 * 1024) {
                $error = "Document size must not exceed 8 MB.";
            } else {
                $uploadFile = "DOC_" . $visit['patient_uid'] . "_" . time() . "." . $ext;
            }
        }

        if ($error === '') {
            mysqli_begin_transaction($con);
            try {
                // 1. Insert into consultations table
                $query = "INSERT INTO consultations (visit_id, doctor_notes, diagnosis, prescription, logged_by) VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($con, $query);
                mysqli_stmt_bind_param($stmt, "isssi", $visitId, $notes, $diagnosis, $prescriptionString, $docId);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Failed to insert consultation: " . mysqli_error($con));
                }
                $consultationId = mysqli_insert_id($con);
                mysqli_stmt_close($stmt);

                // 2. Insert structured reviewed/adjusted medications into consultation_prescriptions
                if (!empty($reviewedMedNames)) {
                    $insertRevSql = "INSERT INTO consultation_prescriptions 
                                    (consultation_id, visit_id, patient_id, doctor_id, medicine_name, dosage_strength, dose_per_admin, route, frequency, duration, instructions, change_type, change_reason, previous_dose)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $revStmt = mysqli_prepare($con, $insertRevSql);
                    foreach ($reviewedMedNames as $idx => $rName) {
                        $rName = trim($rName);
                        if ($rName === '') continue;
                        $rAction = $reviewedActions[$idx] ?? 'Continued';
                        $rPrev = $reviewedPrevDoses[$idx] ?? '';
                        $rNewDose = trim($reviewedNewDoses[$idx] ?? '');
                        $rNewFreq = trim($reviewedNewFreqs[$idx] ?? '');
                        $rReason = trim($reviewedReasons[$idx] ?? '');

                        $savedStrength = ($rAction === 'Continued') ? $rPrev : ($rNewDose ?: $rPrev);
                        $savedDosePerAdmin = '1 unit';
                        $savedRoute = 'Oral';
                        $savedFreq = $rNewFreq ?: 'As Prescribed';
                        $savedDuration = 'Ongoing Review';
                        $savedInst = ($rAction === 'Stopped') ? 'Discontinued' : 'Dose Adjustment Protocol';

                        mysqli_stmt_bind_param($revStmt, "iiiissssssssss", 
                            $consultationId, $visitId, $patientId, $docId,
                            $rName, $savedStrength, $savedDosePerAdmin, $savedRoute, $savedFreq, $savedDuration, $savedInst,
                            $rAction, $rReason, $rPrev
                        );
                        mysqli_stmt_execute($revStmt);
                    }
                    mysqli_stmt_close($revStmt);
                }

                // 3. Insert structured new medications into consultation_prescriptions
                if (!empty($newMedNames)) {
                    $insertNewSql = "INSERT INTO consultation_prescriptions 
                                    (consultation_id, visit_id, patient_id, doctor_id, medicine_name, dosage_strength, dose_per_admin, route, frequency, duration, instructions, change_type, change_reason, previous_dose)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New', '', '')";
                    $newStmt = mysqli_prepare($con, $insertNewSql);
                    foreach ($newMedNames as $idx => $mName) {
                        $mName = trim($mName);
                        if ($mName === '') continue;
                        $mStrength = trim($newMedStrengths[$idx] ?? '');
                        $mDose = trim($newMedDoses[$idx] ?? '1 unit');
                        $mRoute = trim($newMedRoutes[$idx] ?? 'Oral');
                        $mFreq = trim($newMedFreqs[$idx] ?? 'Twice Daily (BD)');
                        $mDur = trim($newMedDurations[$idx] ?? '7 Days');
                        $mInst = trim($newMedInstructions[$idx] ?? '');

                        mysqli_stmt_bind_param($newStmt, "iiiisssssss",
                            $consultationId, $visitId, $patientId, $docId,
                            $mName, $mStrength, $mDose, $mRoute, $mFreq, $mDur, $mInst
                        );
                        mysqli_stmt_execute($newStmt);
                    }
                    mysqli_stmt_close($newStmt);
                }

                // 4. Update patient_visits status to 'Consultation Completed'
                $query = "UPDATE patient_visits SET status = 'Consultation Completed', remarks = ? WHERE id = ? AND doctor_id = ?";
                $stmt = mysqli_prepare($con, $query);
                mysqli_stmt_bind_param($stmt, "sii", $notes, $visitId, $docId);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Visit status could not be updated: " . mysqli_error($con));
                }
                mysqli_stmt_close($stmt);

                // 5. Inpatient Ward Admission & Treatment Plan (if checked)
                if ($admitInpatient && $wardBed !== '') {
                    $fullTreatmentPlan = $inpatientTreatmentPlan ?: ("Neurology Inpatient Protocol for " . $diagnosis . "\nPrescribed: " . $prescriptionString);
                    
                    // Check if existing admission row exists for this visit
                    $checkAdm = mysqli_prepare($con, "SELECT id FROM admissions WHERE visit_id = ? AND status = 'Admitted'");
                    mysqli_stmt_bind_param($checkAdm, "i", $visitId);
                    mysqli_stmt_execute($checkAdm);
                    $admRes = mysqli_stmt_get_result($checkAdm);
                    $hasAdm = mysqli_fetch_assoc($admRes);
                    mysqli_stmt_close($checkAdm);

                    if (!$hasAdm) {
                        $admSql = "INSERT INTO admissions (patient_id, visit_id, doctor_id, room_number, admission_reason, treatment_plan, admission_date, status)
                                   VALUES (?, ?, ?, ?, ?, ?, NOW(), 'Admitted')";
                        $admStmt = mysqli_prepare($con, $admSql);
                        mysqli_stmt_bind_param($admStmt, "iiisss", $patientId, $visitId, $docId, $wardBed, $admissionReason, $fullTreatmentPlan);
                        mysqli_stmt_execute($admStmt);
                        $admissionId = mysqli_insert_id($con);
                        mysqli_stmt_close($admStmt);

                        
                        $itSql = "INSERT INTO inpatient_treatment_plans (admission_id, patient_id, doctor_id, treatment_description, therapy_instructions, medication_orders, clinical_observations, start_date)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())";
                        $itStmt = mysqli_prepare($con, $itSql);
                        $obs = "Admitted during Consultation Visit #{$visit['visit_number']}";
                        mysqli_stmt_bind_param($itStmt, "iiissss", $admissionId, $patientId, $docId, $fullTreatmentPlan, $admissionReason, $prescriptionString, $obs);
                        mysqli_stmt_execute($itStmt);
                        mysqli_stmt_close($itStmt);
                    }
                }


                if ($uploadFile !== '') {
                    $uploadPath = UPLOAD_DIR . $uploadFile;
                    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                        throw new Exception("Unable to save uploaded document to server.");
                    }

                    $query = "INSERT INTO medical_documents (patient_id, visit_id, document_name, document_type, file_path, uploaded_by_role, uploaded_by_id)
                              VALUES (?, ?, ?, ?, ?, 'Doctor', ?)";
                    $stmt = mysqli_prepare($con, $query);
                    mysqli_stmt_bind_param($stmt, "iisssi", $patientId, $visitId, $documentName, $documentType, $uploadFile, $docId);
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Document DB record failed: " . mysqli_error($con));
                    }
                    mysqli_stmt_close($stmt);
                }

                mysqli_commit($con);
                logActivity($docId, 'Process Consultation', "Completed consultation and structured prescription for Patient UID: {$visit['patient_uid']} (Visit #{$visit['visit_number']}).");

                header("Location: doctor_dashboard.php?success=1");
                exit();

            } catch (Exception $e) {
                mysqli_rollback($con);
                $error = "Error saving consultation: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroVault - Neurology Consultation & Structured Prescription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .med-row { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-bottom: 10px; transition: all 0.2s ease; }
        .med-row:hover { border-color: #0284c7; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08); }
        .review-card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; margin-bottom: 12px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Neuro<span>Vault</span></span>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Doctor Desk</div>
        <a href="doctor_dashboard.php" class="nav-link-custom">
            <i class="fa-solid fa-arrow-left"></i> Consultation Queue
        </a>
        <a href="patient_history.php?id=<?php echo $patientId; ?>" class="nav-link-custom" target="_blank">
            <i class="fa-solid fa-folder-open"></i> Full Patient EMR
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-profile-sm justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm">D</div>
                <div>
                    <h6 class="m-0 fw-semibold text-dark small"><?php echo htmlspecialchars($docName); ?></h6>
                    <span class="text-muted small" style="font-size: 0.75rem;">Doctor</span>
                </div>
            </div>
            <a href="logout.php" class="text-danger" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<main class="main-wrapper">
    <header class="top-navbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm btn-mobile-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <a href="doctor_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
            <h4 class="m-0 fw-bold text-dark">Neurology Consultation Desk</h4>
        </div>
        <div>
        </div>
    </header>

    <section class="content-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card-custom p-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-3 bg-white">
            <div>
                <span class="badge bg-primary fs-6 me-2"><?php echo htmlspecialchars($visit['patient_uid']); ?></span>
                <strong class="fs-5 text-dark"><?php echo htmlspecialchars($visit['full_name']); ?></strong>
                <span class="text-muted ms-2"><?php echo $visit['age']; ?>Y / <?php echo $visit['gender']; ?> Blood : <?php echo $visit['blood_group'] ?: 'N/A'; ?></span>
                <span class="text-muted ms-2"><i class="fa-solid fa-phone me-1 small"></i><?php echo htmlspecialchars($visit['mobile_number']); ?></span>
                <div class="mt-1">
                <?php if ($visit['visit_number'] > 1): ?>
                        <span class="badge bg-success-subtle text-success border">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i>Returning Patient (Visit #<?php echo $visit['visit_number']; ?>)
                        </span>
                    <?php else: ?>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <a href="patient_history.php?id=<?php echo $patientId; ?>" target="_blank" class="btn btn-outline-primary btn-sm fw-bold">
                    <i class="fa-solid fa-folder-tree me-1"></i>Open EMR File
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Vitals and Clinical History Timeline -->
            <div class="col-lg-5">
                <!-- Vitals Card -->
                <div class="card-custom p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2">
                        <i class="fa-solid fa-heart-pulse me-2"></i>Vitals Logged by Assistant Doctor
                    </h5>
                    <?php if ($vitals): ?>
                        <div class="row g-2 text-center mb-3">
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">BP</span>
                                <strong class="fs-5 text-dark"><?php echo htmlspecialchars($vitals['bp']); ?></strong>
                            </div>
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">Pulse</span>
                                <strong class="fs-5 text-dark"><?php echo $vitals['heart_rate']; ?></strong> <small class="text-muted">bpm</small>
                            </div>
                            <div class="col-3 border-end">
                                <span class="text-muted small d-block">Temp</span>
                                <strong class="fs-5 text-dark"><?php echo $vitals['temperature']; ?></strong> <small class="text-muted">°F</small>
                            </div>
                            <div class="col-3">
                                <span class="text-muted small d-block">Weight</span>
                                <strong class="fs-5 text-dark"><?php echo $vitals['weight'] ?: 'N/A'; ?></strong> <small class="text-muted">kg</small>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded small">
                            <strong>Primary Complaints</strong>
                            <p class="m-0 text-muted mt-1 mb-2"><?php echo htmlspecialchars($vitals['primary_complaints']); ?></p>
                            <strong>Nursing Observations:</strong>
                            <p class="m-0 text-muted mt-1"><?php echo htmlspecialchars($vitals['nursing_observations'] ?? 'None recorded.'); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning py-2 mb-0 small">No vitals recorded for this visit.</div>
                    <?php endif; ?>
                </div>

                <!-- Prior Visit Timeline -->
                <div class="card-custom p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="fa-solid fa-clock-rotate-left me-2"></i>Previous Visit History (<?php echo count($history); ?>)
                        </h5>
                    </div>

                    <?php if (empty($history)): ?>
                        <div class="text-center py-3 text-muted small">
                            No Visit History Found
                        </div>
                    <?php else: ?>
                        <div class="clinical-timeline">
                            <?php foreach ($history as $h): ?>
                                <div class="timeline-item">
                                    <div class="timeline-icon timeline-doc"><i class="fa-solid fa-user-md"></i></div>
                                    <div class="timeline-item-card">
                                        <div class="timeline-item-date"><?php echo date('M d, Y', strtotime($h['visit_date'])); ?> • Visit #<?php echo $h['visit_number']; ?> (Dr. <?php echo htmlspecialchars($h['doc_name'] ?? 'Neurologist'); ?>)</div>
                                        <h6 class="timeline-item-title text-primary"><i class="fa-solid fa-brain text-danger me-1"></i><?php echo htmlspecialchars($h['diagnosis']); ?></h6>
                                        <p class="text-muted small mb-2"><?php echo htmlspecialchars(mb_strimwidth($h['doctor_notes'] ?? '', 0, 120, '...')); ?></p>

                                        <?php if (!empty($h['bp'])): ?>
                                            <div class="d-flex gap-2 flex-wrap mb-2">
                                                <span class="badge bg-light text-dark border small">BP: <?php echo $h['bp']; ?></span>
                                                <span class="badge bg-light text-dark border small">Pulse: <?php echo $h['heart_rate']; ?> bpm</span>
                                                <span class="badge bg-light text-dark border small">Temp: <?php echo $h['temperature']; ?>°F</span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($h['prescription'])): ?>
                                            <div class="p-2 bg-light border rounded small">
                                                <strong>Rx:</strong> <?php echo nl2br(htmlspecialchars(mb_strimwidth($h['prescription'], 0, 150, '...'))); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Consultation Form, Structured Prescriptions & Dosage Review -->
            <div class="col-lg-7">
                <div class="card-custom p-4">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2">
                        <i class="fa-solid fa-file-medical me-2"></i>Consultation & Treatment Plan
                    </h5>

                    <form method="POST" action="doctor_consult.php?visit_id=<?php echo $visitId; ?>" enctype="multipart/form-data" id="consultForm">
                        <input type="hidden" name="visit_id" value="<?php echo $visitId; ?>">

                        <div class="mb-3">
                            <label for="doctorNotes" class="form-label form-label-custom">
                                Clinical Examination Notes<span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="doctorNotes" name="doctorNotes" rows="3" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="diagnosis" class="form-label form-label-custom">
                                Primary Neurological Diagnosis <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control fw-semibold" id="diagnosis" name="diagnosis" required >
                        </div>

                        <?php if (!empty($activeMedsToReview)): ?>
                            <div class="mb-4 p-3 bg-light border rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-dark m-0">
                                        <i class="fa-solid fa-sliders text-warning me-1"></i> Medication Review & Dosage Adjustment (Returning Patient)
                                    </h6>
                                    <span class="badge bg-warning-subtle text-dark border"><?php echo count($activeMedsToReview); ?> Active Medicines on Record</span>
                                </div>
                                <p class="text-muted small mb-3">Review previous medication dosages. Mark whether each medicine is continued, increased, reduced, discontinued, or replaced, and record the clinical rationale.</p>

                                <?php foreach ($activeMedsToReview as $rIdx => $rMed): ?>
                                    <div class="review-card">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <div>
                                                <strong class="text-dark fs-6"><?php echo htmlspecialchars($rMed['medicine_name']); ?></strong>
                                                <span class="badge bg-secondary-subtle text-secondary border ms-1">
                                                    Current: <?php echo htmlspecialchars($rMed['dosage_strength'] ?: 'N/A'); ?> (<?php echo htmlspecialchars($rMed['frequency'] ?: 'BD'); ?>)
                                                </span>
                                                <small class="text-muted ms-1">via Visit #<?php echo $rMed['visit_number']; ?></small>
                                            </div>
                                            <input type="hidden" name="rev_med_name[]" value="<?php echo htmlspecialchars($rMed['medicine_name']); ?>">
                                            <input type="hidden" name="rev_prev_dose[]" value="<?php echo htmlspecialchars($rMed['dosage_strength'] . ' ' . $rMed['frequency']); ?>">

                                            <div style="width: 170px;">
                                                <select name="rev_action[]" class="form-select form-select-sm rev-action-select" onchange="toggleAdjustmentFields(this, <?php echo $rIdx; ?>)">
                                                    <option value="Continued" selected>Continued (Same Dose)</option>
                                                    <option value="Increased">Dose Increased ▲</option>
                                                    <option value="Reduced">Dose Reduced ▼</option>
                                                    <option value="Stopped">Discontinued / Stopped ✕</option>
                                                    <option value="Replaced">Replaced with New Drug</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row g-2 adjustment-fields" id="adjustFields_<?php echo $rIdx; ?>" style="display: none;">
                                            <div class="col-md-4">
                                                <label class="form-label small text-muted mb-0">New Dose / Strength</label>
                                                <input type="text" class="form-control form-control-sm" name="rev_new_dose[]" placeholder="e.g. 250mg or 750mg">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small text-muted mb-0">New Frequency</label>
                                                <select class="form-select form-select-sm" name="rev_new_freq[]">
                                                    <option value="Once Daily (OD)">Once Daily (OD)</option>
                                                    <option value="Twice Daily (BD)" selected>Twice Daily (BD)</option>
                                                    <option value="Thrice Daily (TDS)">Thrice Daily (TDS)</option>
                                                    <option value="At Bedtime (QHS)">At Bedtime (QHS)</option>
                                                    <option value="As Needed (PRN)">As Needed (PRN)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small text-muted mb-0">Reason for Adjustment / Change</label>
                                                <input type="text" class="form-control form-control-sm" name="rev_reason[]" placeholder="e.g. Seizures controlled, titrating down">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Structured New Prescriptions Section -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label form-label-custom m-0">
                                    <i class="fa-solid fa-pills text-primary me-1"></i> Prescriptions & Medication Dosage
                                </label>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addMedicationRow()">
                                    <i class="fa-solid fa-plus me-1"></i> Add Medicine
                                </button>
                            </div>

                            <div id="medicationsContainer">
                                <!-- First default medication row -->
                                <div class="med-row">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold text-muted mb-0">Medicine Name</label>
                                            <input type="text" class="form-control form-control-sm" name="med_name[]" list="commonMeds">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold text-muted mb-0">Strength</label>
                                            <input type="text" class="form-control form-control-sm" name="med_strength[]">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold text-muted mb-0">Dose/Route</label>
                                            <select class="form-select form-select-sm" name="med_route[]">
                                                <option value="select" selected>Select</option>
                                                <option value="Oral">1 Tab Oral</option>
                                                <option value="Oral Liquid">5ml Oral</option>
                                                <option value="IV">IV Infusion</option>
                                                <option value="IM">IM Injection</option>
                                                <option value="Sublingual">Sublingual</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold text-muted mb-0">Frequency</label>
                                            <select class="form-select form-select-sm" name="med_frequency[]">
                                                <option value="Twice Daily (BD)">Twice Daily (BD)</option>
                                                <option value="Once Daily (OD)">Once Daily (OD)</option>
                                                <option value="Thrice Daily (TDS)">Thrice Daily (TDS)</option>
                                                <option value="At Bedtime (QHS)">At Bedtime (QHS)</option>
                                                <option value="As Needed (PRN)">As Needed (PRN)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <div class="w-100">
                                                <label class="form-label small fw-semibold text-muted mb-0">Duration</label>
                                                <input type="text" class="form-control form-control-sm" name="med_duration[]" value="14 Days">
                                            </div>
                                        </div>
                                        <div class="col-md-11 mt-2">
                                            <input type="text" class="form-control form-control-sm" name="med_instructions[]">
                                        </div>
                                        <div class="col-md-1 mt-2 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeMedRow(this)" title="Remove Medicine">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <datalist id="commonMeds">
                                <option value="Levetiracetam">
                                <option value="Carbamazepine">
                                <option value="Sodium Valproate">
                                <option value="Levodopa + Carbidopa">
                                <option value="Donepezil">
                                <option value="Gabapentin">
                                <option value="Pregabalin">
                                <option value="Topiramate">
                                <option value="Amitriptyline">
                                <option value="Baclofen">
                                <option value="Clonazepam">
                                <option value="Methylprednisolone">
                                <option value="Atorvastatin">
                                <option value="Aspirin + Clopidogrel">
                            </datalist>

                            <div class="text-end mt-1">
                                <button type="button" class="btn btn-xs btn-outline-primary fw-semibold" onclick="addMedicationRow()">
                                    <i class="fa-solid fa-plus me-1"></i> Add Another Medicine
                                </button>
                            </div>
                        </div>

                        <!-- General Clinical / Therapy Instructions -->
                        <div class="mb-4">
                            <label for="extraInstructions" class="form-label form-label-custom">General Treatment Instructions</label>
                            <textarea class="form-control form-control-sm" id="extraInstructions" name="extraInstructions" rows="2"></textarea>
                        </div>

                        <!-- Optional Inpatient Ward Admission & Treatment Plan -->
                        <div class="card p-3 border mb-4 bg-light">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="admitInpatient" name="admitInpatient" value="1" onchange="toggleInpatientSection()">
                                <label class="form-check-label fw-bold text-dark" for="admitInpatient">
                                    <i class="fa-solid fa-bed text-primary me-1"></i> Admit Patient
                                </label>
                            </div>

                            <div id="inpatientSection" style="display: none;" class="mt-3 border-top pt-3">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Ward Bed / Room Allocation <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="wardBed">
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small fw-semibold">Reason for Admission</label>
                                        <input type="text" class="form-control form-control-sm" name="admissionReason">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Treatment Plan</label>
                                        <textarea class="form-control form-control-sm" name="inpatientTreatmentPlan" rows="2"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <div>
                            <button type="submit" class="btn btn-primary w-75 py-2 fw-bold">
                                <i class="fa-solid fa-check-circle me-1"></i> Submit Consultation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    var sb = document.querySelector('.sidebar');
    if (sb) sb.classList.toggle('show');
}

function toggleAdjustmentFields(selectElem, idx) {
    var fields = document.getElementById('adjustFields_' + idx);
    if (!fields) return;
    if (selectElem.value === 'Continued') {
        fields.style.display = 'none';
    } else {
        fields.style.display = 'flex';
    }
}

function toggleInpatientSection() {
    var chk = document.getElementById('admitInpatient');
    var sec = document.getElementById('inpatientSection');
    if (chk && sec) {
        sec.style.display = chk.checked ? 'block' : 'none';
    }
}

function addMedicationRow() {
    var container = document.getElementById('medicationsContainer');
    if (!container) return;

    var row = document.createElement('div');
    row.className = 'med-row';
    row.innerHTML = `
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-0">Medicine Name</label>
                <input type="text" class="form-control form-control-sm" name="med_name[]" placeholder="e.g. Levetiracetam, Carbamazepine" list="commonMeds" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-0">Strength</label>
                <input type="text" class="form-control form-control-sm" name="med_strength[]" placeholder="e.g. 500mg">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-0">Dose/Route</label>
                <select class="form-select form-select-sm" name="med_route[]">
                    <option value="Oral" selected>1 Tab Oral</option>
                    <option value="Oral Liquid">5ml Oral</option>
                    <option value="IV">IV Infusion</option>
                    <option value="IM">IM Injection</option>
                    <option value="Sublingual">Sublingual</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-0">Frequency</label>
                <select class="form-select form-select-sm" name="med_frequency[]">
                    <option value="Twice Daily (BD)" selected>Twice Daily (BD)</option>
                    <option value="Once Daily (OD)">Once Daily (OD)</option>
                    <option value="Thrice Daily (TDS)">Thrice Daily (TDS)</option>
                    <option value="At Bedtime (QHS)">At Bedtime (QHS)</option>
                    <option value="As Needed (PRN)">As Needed (PRN)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="w-100">
                    <label class="form-label small fw-semibold text-muted mb-0">Duration</label>
                    <input type="text" class="form-control form-control-sm" name="med_duration[]" value="14 Days">
                </div>
            </div>
            <div class="col-md-11 mt-2">
                <input type="text" class="form-control form-control-sm" name="med_instructions[]" placeholder="Special Instructions: e.g. After meals, Do not stop abruptly">
            </div>
            <div class="col-md-1 mt-2 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeMedRow(this)" title="Remove Medicine">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(row);
}

function removeMedRow(btn) {
    var container = document.getElementById('medicationsContainer');
    if (!container) return;
    var rows = container.getElementsByClassName('med-row');
    if (rows.length > 1) {
        btn.closest('.med-row').remove();
    } else {
        alert("At least one medication row should remain.");
    }
}
</script>
</body>
</html>
