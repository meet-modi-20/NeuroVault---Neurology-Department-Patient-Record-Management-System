<?php
include 'file.php';
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroVault - Patient Electronic Medical Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {
            .sidebar, .top-navbar, .btn-no-print, .search-card, .modal { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .card-custom { border: none !important; box-shadow: none !important; }
        }
        .med-badge-new { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .med-badge-increased { background-color: #fef08a; color: #854d0e; border: 1px solid #fde047; }
        .med-badge-reduced { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .med-badge-continued { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .med-badge-stopped { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .med-badge-replaced { background-color: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Neuro<span>Vault</span></span>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Active Portal</div>
        <a href="<?php echo htmlspecialchars($portalHome ?? 'index.php'); ?>" class="nav-link-custom">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="menu-label mt-4">Patient Records</div>
        <a href="patient_history.php" class="nav-link-custom active">
            <i class="fa-solid fa-clock-rotate-left"></i> Patient History
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-profile-sm justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm"><?php echo strtoupper(substr($currentUserName ?? 'U', 0, 1)); ?></div>
                <div>
                    <h6 class="m-0 fw-semibold text-dark small"><?php echo htmlspecialchars($currentUserName ?? 'Staff'); ?></h6>
                    <span class="text-muted small" style="font-size: 0.75rem;"><?php echo htmlspecialchars($currentUserRole ?? 'User'); ?></span>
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
            <h4 class="m-0 fw-bold text-dark">
                <i class="fa-solid fa-folder-tree text-primary me-2"></i>Neurology Patient Electronic Medical Records
            </h4>
        </div>
        <div>
            <span class="badge bg-light text-dark border px-3 py-2">
                <i class="fa-solid fa-user-shield text-primary me-1"></i><?php echo htmlspecialchars($currentUserRole ?? ''); ?>
            </span>
        </div>
    </header>

    <section class="content-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card-custom p-3 mb-4 search-card">
            <form method="GET" action="patient_history.php" class="row g-2">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" name="search" value="<?php echo htmlspecialchars($searchQuery ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="fa-solid fa-search me-1"></i> Search Patient
                    </button>
                </div>
            </form>
        </div>

        <?php if (!empty($patient)): ?>
            <div class="card-custom p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 border-bottom pb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h3 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($patient['full_name'] ?? ''); ?></h3>
                            <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($patient['patient_uid'] ?? ''); ?></span>
                            <?php if (count($allVisits ?? []) > 1): ?>
                                <span class="badge bg-success-subtle text-success border">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i>Returning Patient (<?php echo count($allVisits); ?> Encounters)
                                </span>
                            <?php else: ?>
                            <?php endif; ?>
                        </div>
                        <div class="text-muted small mt-1">
                            <i class="fa-solid fa-phone me-1"></i><?php echo htmlspecialchars($patient['mobile_number'] ?? 'N/A'); ?>
                            <span class="mx-2">|</span>
                            <i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?>
                            <span class="mx-2">|</span>
                            <i class="fa-solid fa-triangle-exclamation text-danger me-1"></i>Emergency Contact: <?php echo htmlspecialchars($patient['emergency_contact'] ?? 'N/A'); ?>
                        </div>
                    </div>

                    
                        <?php if (in_array(($currentUserRole ?? ''), ['Receptionist', 'Admin'], true)): ?>
                            <button class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#followupModal">
                                <i class="fa-solid fa-calendar-plus me-1"></i> Book Follow-Up Visit
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:0.75rem;">Age / Gender</small>
                            <strong class="fs-6"><?php echo htmlspecialchars((string)($patient['age'] ?? 'N/A')); ?> Yrs / <?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:0.75rem;">Blood Group</small>
                            <strong class="fs-6 text-danger"><i class="fa-solid fa-droplet me-1"></i><?php echo htmlspecialchars($patient['blood_group'] ?? 'N/A'); ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:0.75rem;">First Registered</small>
                            <strong class="fs-6"><?php echo !empty($patient['created_at']) ? date('d M Y', strtotime($patient['created_at'])) : 'N/A'; ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted d-block text-uppercase fw-semibold" style="font-size:0.75rem;">Total Visits</small>
                            <strong class="fs-6 text-primary"><?php echo count($allVisits ?? []); ?> Completed/Active Visits</strong>
                        </div>
                    </div>
                </div>

                <div class="collapse mt-3" id="uploadDiagnosticForm">
                    <form method="POST" enctype="multipart/form-data" action="patient_history.php?id=<?php echo (int)$patient['id']; ?>" class="border rounded p-3 bg-light">
                        <input type="hidden" name="action_upload_doc" value="1">
                        <input type="hidden" name="upload_pat_id" value="<?php echo (int)$patient['id']; ?>">
                        <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-file-arrow-up me-1"></i>Upload Diagnostic Scan or Lab Report</h6>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Report Name</label>
                                <input class="form-control form-control-sm" name="doc_name" value="MRI / EEG Scan Report" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Report Category</label>
                                <select class="form-select form-select-sm" name="doc_type">
                                    <option value="EEG Report">EEG Report</option>
                                    <option value="MRI Report">MRI Report</option>
                                    <option value="CT Scan">CT Scan</option>
                                    <option value="Blood Report">Blood Report</option>
                                    <option value="Other">Other Diagnostic Report</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Attach File (PDF, PNG, JPG, DOCX; Max 8MB)</label>
                                <input class="form-control form-control-sm" type="file" name="doc_file" accept=".pdf,.png,.jpg,.jpeg,.docx" required>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm mt-2 fw-semibold" type="submit">
                            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Save to Patient Vault
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fa-solid fa-timeline me-2"></i>Clinical Visits & Consultation (<?php echo count($allVisits ?? []); ?>)
                    </h5>
                </div>

                <?php if (empty($allVisits)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-folder-open fs-2 d-block mb-2"></i>
                        No consultation visits logged yet for this patient.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($allVisits as $visit): ?>
                            <div class="border rounded p-3 bg-white shadow-sm">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-2 mb-2">
                                    <div>
                                        <span class="badge bg-primary me-2">Visit #<?php echo $visit['visit_number']; ?></span>
                                        <strong class="fs-6"><?php echo !empty($visit['visit_date']) ? date('d M Y, h:i A', strtotime($visit['visit_date'])) : 'N/A'; ?></strong>
                                        <span class="text-muted ms-2"> | Doctor : <strong><?php echo htmlspecialchars($visit['doctor_name'] ?? 'Not assigned'); ?></strong></span>
                                    </div>
                                    <div>
                                        <span class="badge <?php 
                                            echo $visit['status'] === 'Completed' ? 'bg-success' : 
                                                ($visit['status'] === 'Consultation Completed' ? 'bg-primary' : 'bg-warning text-dark'); 
                                        ?>">
                                            <?php echo htmlspecialchars($visit['status'] ?? 'N/A'); ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <!-- Left: Clinical Findings & Vitals -->
                                    <div class="col-lg-6">
                                        <?php if (!empty($visit['bp']) || !empty($visit['primary_complaints'])): ?>
                                            <div class="p-2 bg-light rounded border mb-2 small">
                                                <div class="fw-bold text-dark mb-1"><i class="fa-solid fa-heart-pulse text-danger me-1"></i>Recorded Vitals:</div>
                                                <div class="d-flex gap-3 flex-wrap">
                                                    <span><strong>BP:</strong> <?php echo htmlspecialchars($visit['bp'] ?: 'N/A'); ?></span>
                                                    <span><strong>Pulse:</strong> <?php echo htmlspecialchars($visit['heart_rate'] ?: 'N/A'); ?> bpm</span>
                                                    <span><strong>Temp:</strong> <?php echo htmlspecialchars($visit['temperature'] ?: 'N/A'); ?> °F</span>
                                                    <span><strong>Weight:</strong> <?php echo htmlspecialchars($visit['weight'] ?: 'N/A'); ?> kg</span>
                                                </div>
                                                <?php if (!empty($visit['primary_complaints'])): ?>
                                                    <div class="mt-1"><strong>Primary Complaints:</strong> <?php echo htmlspecialchars($visit['primary_complaints']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <div>
                                            <div class="fw-bold text-dark"><i class="fa-solid fa-stethoscope text-primary me-1"></i>Primary Neurological Diagnosis:</div>
                                            <div class="fs-6 text-primary fw-semibold"><?php echo htmlspecialchars($visit['diagnosis'] ?? 'Pending Consultation'); ?></div>
                                        </div>

                                        <?php if (!empty($visit['doctor_notes'])): ?>
                                            <div class="mt-2 small text-muted">
                                                <strong>Doctor Notes:</strong> <?php echo nl2br(htmlspecialchars($visit['doctor_notes'])); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Right: Structured Prescription -->
                                    <div class="col-lg-6">
                                        <div class="p-2 border rounded bg-light-subtle h-100">
                                            <div class="fw-bold text-dark small mb-2 border-bottom pb-1 d-flex justify-content-between align-items-center">
                                                <span><i class="fa-solid fa-pills text-primary me-1"></i>Prescribed Medications</span>
                                                <?php if (!empty($visit['structured_medicines'])): ?>
                                                    <span class="badge bg-light text-dark border"><?php echo count($visit['structured_medicines']); ?> items</span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($visit['structured_medicines'])): ?>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-borderless mb-0 small">
                                                        <thead>
                                                            <tr class="text-muted border-bottom" style="font-size:0.75rem;">
                                                                <th>Medicine</th>
                                                                <th>Dose / Route</th>
                                                                <th>Frequency</th>
                                                                <th>Duration</th>
                                                                <th>Instructions & Review</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($visit['structured_medicines'] as $med): ?>
                                                                <tr class="align-middle">
                                                                    <td>
                                                                        <strong class="text-dark"><?php echo htmlspecialchars($med['medicine_name']); ?></strong>
                                                                        <?php if (!empty($med['dosage_strength'])): ?>
                                                                            <span class="badge bg-light text-dark border ms-1"><?php echo htmlspecialchars($med['dosage_strength']); ?></span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php echo htmlspecialchars($med['dose_per_admin'] ?: '1 unit'); ?>
                                                                        <span class="text-muted" style="font-size:0.75rem;">(<?php echo htmlspecialchars($med['route'] ?: 'Oral'); ?>)</span>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge bg-info-subtle text-info border"><?php echo htmlspecialchars($med['frequency'] ?: 'BD'); ?></span>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($med['duration'] ?: '7 Days'); ?></td>
                                                                    <td>
                                                                        <?php if (!empty($med['instructions'])): ?>
                                                                            <div class="text-muted"><?php echo htmlspecialchars($med['instructions']); ?></div>
                                                                        <?php endif; ?>

                                                                        <!-- Dose adjustment tracking badge -->
                                                                        <?php if (($med['change_type'] ?? 'New') === 'Increased'): ?>
                                                                            <span class="badge med-badge-increased">
                                                                                <i class="fa-solid fa-arrow-trend-up me-1"></i>Dose Increased (Prev: <?php echo htmlspecialchars($med['previous_dose'] ?: 'Lower'); ?>)
                                                                            </span>
                                                                            <?php if (!empty($med['change_reason'])): ?><div class="text-muted" style="font-size:0.7rem;"><?php echo htmlspecialchars($med['change_reason']); ?></div><?php endif; ?>
                                                                        <?php elseif (($med['change_type'] ?? 'New') === 'Reduced'): ?>
                                                                            <span class="badge med-badge-reduced">
                                                                                <i class="fa-solid fa-arrow-trend-down me-1"></i>Dose Reduced (Prev: <?php echo htmlspecialchars($med['previous_dose'] ?: 'Higher'); ?>)
                                                                            </span>
                                                                            <?php if (!empty($med['change_reason'])): ?><div class="text-muted" style="font-size:0.7rem;"><?php echo htmlspecialchars($med['change_reason']); ?></div><?php endif; ?>
                                                                        <?php elseif (($med['change_type'] ?? 'New') === 'Continued'): ?>
                                                                            <span class="badge med-badge-continued">
                                                                                <i class="fa-solid fa-repeat me-1"></i>Continued at Current Dose
                                                                            </span>
                                                                        <?php elseif (($med['change_type'] ?? 'New') === 'Stopped'): ?>
                                                                            <span class="badge med-badge-stopped">
                                                                                <i class="fa-solid fa-ban me-1"></i>Discontinued
                                                                            </span>
                                                                            <?php if (!empty($med['change_reason'])): ?><div class="text-muted" style="font-size:0.7rem;"><?php echo htmlspecialchars($med['change_reason']); ?></div><?php endif; ?>
                                                                        <?php elseif (($med['change_type'] ?? 'New') === 'Replaced'): ?>
                                                                            <span class="badge med-badge-replaced">
                                                                                <i class="fa-solid fa-arrow-right-arrow-left me-1"></i>Replaced Medicine
                                                                            </span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php elseif (!empty($visit['prescription'])): ?>
                                                <div class="small text-muted p-2 bg-white rounded border">
                                                    <?php echo nl2br(htmlspecialchars($visit['prescription'])); ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-muted small py-2">No prescription recorded for this visit.</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Vitals and Neurological Trends -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-heart-pulse me-2"></i>Vitals Summary</h5>
                <?php if (empty($trends)): ?>
                    <p class="text-muted mb-0">No vitals trend records available.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Visit</th>
                                    <th>Date</th>
                                    <th>BP</th>
                                    <th>Pulse</th>
                                    <th>Temp</th>
                                    <th>Weight</th>
                                    <th>Primary Complaints</th>
                                    <th>Diagnosis</th>
                                    <th>Doctor</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($trends as $trend): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border">Visit #<?php echo htmlspecialchars((string)($trend['visit_number'] ?? 'N/A')); ?></span></td>
                                    <td><?php echo !empty($trend['visit_date']) ? date('d M Y', strtotime($trend['visit_date'])) : 'N/A'; ?></td>
                                    <td><strong><?php echo htmlspecialchars((string)($trend['bp'] ?? 'N/A')); ?></strong></td>
                                    <td><?php echo htmlspecialchars((string)($trend['heart_rate'] ?? 'N/A')); ?> bpm</td>
                                    <td><?php echo htmlspecialchars((string)($trend['temperature'] ?? 'N/A')); ?> °F</td>
                                    <td><?php echo htmlspecialchars((string)($trend['weight'] ?? 'N/A')); ?> kg</td>
                                    <td><small class="text-muted"><?php echo htmlspecialchars((string)($trend['complaints'] ?? 'N/A')); ?></small></td>
                                    <td><strong class="text-primary"><?php echo htmlspecialchars((string)($trend['diagnosis'] ?? 'N/A')); ?></strong></td>
                                    <td><small><?php echo htmlspecialchars((string)($trend['doctor'] ?? 'N/A')); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Uploaded Diagnostics Vault -->
            <div class="card-custom p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-folder-open me-2"></i>Reports</h5>
                    <span class="badge bg-light text-dark border"><?php echo count($allDocs ?? []); ?> Files Vaulted</span>
                </div>

                <?php if (empty($allDocs)): ?>
                    <p class="text-muted mb-0">No Reports Uploaded Yet</p>
                <?php else: ?>
                    <div class="row g-3">
                    <?php foreach ($allDocs as $doc): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded p-3 h-100 bg-light shadow-sm">
                                <span class="badge bg-primary-subtle text-primary mb-2"><?php echo htmlspecialchars($doc['document_type'] ?? 'Report'); ?></span>
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($doc['document_name'] ?? 'Diagnostic Report'); ?></div>
                                <div class="small text-muted mt-1">Linked Visit: Visit #<?php echo htmlspecialchars((string)($doc['visit_number'] ?? 'N/A')); ?></div>
                                <div class="small text-muted">Uploaded: <?php echo !empty($doc['upload_date']) ? date('d M Y, h:i A', strtotime($doc['upload_date'])) : 'N/A'; ?></div>
                                <div class="small text-muted">Uploaded By: <?php echo htmlspecialchars($doc['uploader_name'] ?? ($doc['uploaded_by_role'] ?? 'Staff')); ?></div>
                                <?php if (!empty($doc['file_path'])): ?>
                                    <a class="btn btn-sm btn-outline-primary w-100 mt-2 fw-semibold" target="_blank" rel="noopener" href="uploads/<?php echo rawurlencode(basename($doc['file_path'])); ?>">
                                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Scan Document
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-bed me-2"></i>Patient Bed / Ward Details </h5>
                <?php if (empty($allAdmissions)): ?>
                    <p class="text-muted mb-0">No Patient Have Been Admitted</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Admission Date</th>
                                    <th>Visit</th>
                                    <th>Ward / Bed</th>
                                    <th>Treating Doctor</th>
                                    <th>Diagnosis & Admission Reason</th>
                                    <th>Inpatient Treatment Plan</th>
                                    <th>Discharge Date / Notes</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($allAdmissions as $admission): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo !empty($admission['admission_date']) ? date('d M Y, h:i A', strtotime($admission['admission_date'])) : 'N/A'; ?></strong>
                                    </td>
                                    <td>Visit #<?php echo htmlspecialchars((string)($admission['visit_number'] ?? 'N/A')); ?></td>
                                    <td>
                                        <span class="badge bg-info text-dark border"><?php echo htmlspecialchars($admission['room_number'] ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <small class="fw-semibold text-dark"><?php echo htmlspecialchars($admission['doctor_name'] ?? 'Neurologist'); ?></small>
                                    </td>
                                    <td>
                                        <strong class="text-dark"><?php echo htmlspecialchars($admission['diagnosis'] ?? 'Neurology Inpatient'); ?></strong>
                                        <?php if (!empty($admission['admission_reason'])): ?>
                                            <div class="small text-muted"><?php echo htmlspecialchars($admission['admission_reason']); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($admission['treatment_plan'])): ?>
                                            <div class="small p-2 bg-light border rounded" style="max-width: 280px;">
                                                <?php echo nl2br(htmlspecialchars($admission['treatment_plan'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Standard Clinical Protocol</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($admission['discharge_date'])): ?>
                                            <div><?php echo date('d M Y, h:i A', strtotime($admission['discharge_date'])); ?></div>
                                            <?php if (!empty($admission['discharge_notes'])): ?>
                                                <small class="text-muted"><?php echo htmlspecialchars($admission['discharge_notes']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning border"><i class="fa-solid fa-bed-pulse me-1"></i>Active Inpatient</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo (($admission['status'] ?? '') === 'Discharged') ? 'bg-secondary' : 'bg-success'; ?>">
                                            <?php echo htmlspecialchars($admission['status'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-receipt me-2"></i>Billing Payments</h5>
                <?php if (empty($allPayments)): ?>
                    <p class="text-muted mb-0">No billing transactions recorded yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Receipt No.</th>
                                    <th>Payment Date</th>
                                    <th>Visit</th>
                                    <th>Reg. Fee</th>
                                    <th>File Fee</th>
                                    <th>Total Paid</th>
                                    <th>Payment Mode</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($allPayments as $payment): ?>
                                <tr>
                                    <td><strong class="text-primary">#<?php echo htmlspecialchars($payment['receipt_number'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo !empty($payment['payment_date']) ? date('d M Y, h:i A', strtotime($payment['payment_date'])) : 'N/A'; ?></td>
                                    <td>Visit #<?php echo htmlspecialchars((string)($payment['visit_number'] ?? 'N/A')); ?></td>
                                    <td>₹<?php echo number_format((float)($payment['registration_fee'] ?? 0), 2); ?></td>
                                    <td>₹<?php echo number_format((float)($payment['file_charge'] ?? 0), 2); ?></td>
                                    <td><strong class="text-dark">₹<?php echo number_format((float)($payment['total_amount'] ?? 0), 2); ?></strong></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($payment['payment_mode'] ?? 'N/A'); ?></span></td>
                                    <td><span class="badge bg-success"><?php echo htmlspecialchars($payment['payment_status'] ?? 'Paid'); ?></span></td>
                                    <td class="text-end">
                                        <a href="receptionist_billing.php?receipt=<?php echo urlencode($payment['receipt_number']); ?>" class="btn btn-xs btn-outline-primary py-0.5 px-2" target="_blank">
                                            <i class="fa-solid fa-print me-1"></i> Receipt
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>


            <?php if (in_array(($currentUserRole ?? ''), ['Receptionist', 'Admin'], true)): ?>
                <div class="modal fade" id="followupModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST" action="patient_history.php?id=<?php echo (int)$patient['id']; ?>">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-calendar-check me-2"></i>Book Follow-up Consultation Visit</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="action_book_followup" value="1">
                                    <input type="hidden" name="pat_id" value="<?php echo (int)$patient['id']; ?>">

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Patient</label>
                                        <input type="text" class="form-control form-control-sm bg-light" value="<?php echo htmlspecialchars($patient['full_name']); ?> (<?php echo htmlspecialchars($patient['patient_uid']); ?>)" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Assign Neurologist <span class="text-danger">*</span></label>
                                        <select name="doctor_id" class="form-select form-select-sm" required>
                                            <option value="">Select Neurologist</option>
                                            <?php foreach (($activeDoctors ?? []) as $doctor): ?>
                                                <option value="<?php echo (int)$doctor['id']; ?>">
                                                    <?php echo htmlspecialchars($doctor['full_name'] ?? 'Doctor'); ?>
                                                    <?php if (!empty($doctor['specialty'])): ?>
                                                        (<?php echo htmlspecialchars($doctor['specialty']); ?>)
                                                    <?php endif; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Allocated OPD Room / Desk</label>
                                        <input type="text" name="allocated_room" class="form-control form-control-sm" value="OPD Room 102" required>
                                    </div>

                
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                        <i class="fa-solid fa-check me-1"></i> Confirm & Route Follow-up
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fa-solid fa-address-book me-2"></i>Neurology Patient Electronic Medical Records
                    </h5>
                    <span class="badge bg-light text-dark border"><?php echo count($searchResults ?? []); ?> Patients Found</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Patient UID</th>
                                <th>Patient Name</th>
                                <th>Contact</th>
                                <th>Total Visits</th>
                                <th>Last Visit</th>
                                <th>Diagnosis</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($searchResults)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No Matching Patient Record Found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($searchResults as $row): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border fs-6"><?php echo htmlspecialchars($row['patient_uid'] ?? ''); ?></span>
                                    </td>
                                    <td>
                                        <strong class="text-dark"><?php echo htmlspecialchars($row['full_name'] ?? ''); ?></strong>
                                    </td>
                                    <td>
                                        <i class="fa-solid fa-phone text-muted me-1 small"></i><?php echo htmlspecialchars($row['mobile_number'] ?? ''); ?>
                                    </td>
                                    <td>
                                        <?php if (($row['total_visits'] ?? 0) > 1): ?>
                                            <span class="badge bg-success-subtle text-success border">
                                                <i class="fa-solid fa-clock-rotate-left me-1"></i><?php echo (int)$row['total_visits']; ?> Visits
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info-subtle text-info border">
                                                <?php echo (int)($row['total_visits'] ?? 0); ?> Visit
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo !empty($row['last_visit']) ? date('d M Y', strtotime($row['last_visit'])) : '<span class="text-muted">No encounters</span>'; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['past_diagnoses'])): ?>
                                            <div class="small text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($row['past_diagnoses']); ?>">
                                                <i class="fa-solid fa-brain text-primary me-1"></i><?php echo htmlspecialchars($row['past_diagnoses']); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">None recorded</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-primary fw-semibold" href="patient_history.php?id=<?php echo (int)$row['id']; ?>">
                                            <i class="fa-solid fa-folder-open me-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    var sb = document.querySelector('.sidebar');
    if (sb) sb.classList.toggle('show');
}
</script>
</body>
</html>
