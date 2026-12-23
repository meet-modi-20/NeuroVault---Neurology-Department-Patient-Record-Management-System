<?php
require 'session.php';
include 'connect.php';

checkRole("Doctor");

$currentUserRole = $_SESSION['role'];
$currentUserName = $_SESSION['full_name'];
$currentUserId = $_SESSION['id'];

$error = '';
$success = '';

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
    }
}


if (!function_exists('bindMySQLiParams')) {
    function bindMySQLiParams($stmt, $types, &$params) {
        if (empty($params)) {
            return;
        }

        $references = [];

        foreach ($params as $key => &$value) {
            $references[$key] = &$value;
        }

        array_unshift($references, $types);

        call_user_func_array(
            [$stmt, 'bind_param'],
            $references
        );
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&isset($_POST['action_book_followup'])) {
    if (
        $currentUserRole === 'Receptionist' ||
        $currentUserRole === 'Admin'
    ) {
        $patId = intval($_POST['pat_id'] ?? 0);
        $doctorId = intval($_POST['doctor_id'] ?? 0);
        $room = trim($_POST['allocated_room'] ?? 'OPD Room 101');
        $payMode = trim($_POST['payment_mode'] ?? 'UPI');
        $consultFee = floatval($_POST['consult_fee'] ?? 500);

        if ($patId > 0 && $doctorId > 0) {
            try {
                $con->begin_transaction();

                $stmt = $con->prepare(
                    "SELECT COUNT(*) AS total
                    FROM patient_visits
                    WHERE patient_id = ?"
                );

                $stmt->bind_param("i", $patId);
                $stmt->execute();

                $row = $stmt->get_result()->fetch_assoc();
                $nextVisitSeq = intval($row['total']) + 1;

                $stmt->close();

                $stmt = $con->prepare(
                    "INSERT INTO patient_visits
                    (
                        patient_id,
                        visit_number,
                        status,
                        receptionist_id,
                        doctor_id,
                        allocated_room
                    )
                    VALUES (?, ?, 'Registered', ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iiiis",
                    $patId,
                    $nextVisitSeq,
                    $currentUserId,
                    $doctorId,
                    $room
                );

                $stmt->execute();

                $newVisitId = $con->insert_id;

                $stmt->close();

                $result = $con->query(
                    "SELECT COUNT(*) AS total FROM payments"
                );

                $row = $result->fetch_assoc();
                $recCount = intval($row['total']) + 1;

                $receiptNo = "REC-" . date('Y') . "-" .
                    str_pad($recCount, 4, '0', STR_PAD_LEFT);

                $stmt = $con->prepare(
                    "INSERT INTO payments
                    (
                        patient_id,
                        visit_id,
                        receipt_number,
                        consultation_charge,
                        total_amount,
                        payment_mode,
                        collected_by
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iisddsi",
                    $patId,
                    $newVisitId,
                    $receiptNo,
                    $consultFee,
                    $consultFee,
                    $payMode,
                    $currentUserId
                );

                $stmt->execute();
                $stmt->close();

                $con->commit();

                if (function_exists('logActivity')) {
                    logActivity(
                        $currentUserId,
                        'Book Returning Patient Visit',
                        "Booked returning visit #$nextVisitSeq for Patient ID $patId. Doctor ID: $doctorId, Room: $room."
                    );
                }

                $success =
                    "Follow-up Visit #$nextVisitSeq booked successfully! " .
                    "Patient routed to Assistant Doctor vitals queue " .
                    "(Receipt: $receiptNo).";

            } catch (Throwable $e) {
                $con->rollback();

                $error = 'Failed to book follow-up visit: ' .
                    $e->getMessage();
            }
        } else {
            $error =
                'Please select a neurologist and room to route the follow-up visit.';
        }
    }
}


if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action_upload_doc'])
) {
    $patId = intval($_POST['upload_pat_id'] ?? 0);

    $visitId = !empty($_POST['upload_visit_id'])
        ? intval($_POST['upload_visit_id'])
        : null;

    $docType = trim($_POST['doc_type'] ?? 'Other');
    $docName = trim($_POST['doc_name'] ?? 'Diagnostic Report');

    if ($patId > 0 && !empty($_FILES['doc_file']['name'])) {
        $file = $_FILES['doc_file'];

        $ext = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        $allowed = ['pdf', 'png', 'jpg', 'jpeg', 'docx'];

        if (
            in_array($ext, $allowed, true) &&
            $file['size'] <= 8 * 1024 * 1024 &&
            $file['error'] === UPLOAD_ERR_OK
        ) {
            try {
                // Get patient UID
                $stmt = $con->prepare(
                    "SELECT patient_uid FROM patients WHERE id = ?"
                );

                $stmt->bind_param("i", $patId);
                $stmt->execute();

                $row = $stmt->get_result()->fetch_assoc();

                $patUid = $row['patient_uid'] ?? 'PAT';

                $stmt->close();

                // Generate filename
                $filename = "EMR_DOC_" . $patUid . "_" .
                    time() . "." . $ext;

                $uploadPath = UPLOAD_DIR . $filename;

                // Save uploaded file
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

                    $stmt = $con->prepare(
                        "INSERT INTO medical_documents
                        (
                            patient_id,
                            visit_id,
                            document_name,
                            document_type,
                            file_path,
                            uploaded_by_role,
                            uploaded_by_id
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "iissssi",
                        $patId,
                        $visitId,
                        $docName,
                        $docType,
                        $filename,
                        $currentUserRole,
                        $currentUserId
                    );

                    $stmt->execute();
                    $stmt->close();

                    if (function_exists('logActivity')) {
                        logActivity(
                            $currentUserId,
                            'Upload EMR Document',
                            "Uploaded $docType ($docName) for Patient UID $patUid."
                        );
                    }

                    $success =
                        "Diagnostic document successfully added to patient's permanent vault!";

                } else {
                    $error = "Failed to save file to uploads folder.";
                }

            } catch (Throwable $e) {
                $error = "Upload database record failed: " .
                    $e->getMessage();
            }

        } else {
            $error = "Invalid file type, upload error, or file size exceeds 8MB.";
        }
    }
}

/*
|--------------------------------------------------------------------------
| 3. Fetch Active Doctors
|--------------------------------------------------------------------------
*/
$activeDoctors = [];

$sql = "SELECT
            u.id,
            u.full_name,
            GROUP_CONCAT(
                ds.specialty SEPARATOR ', '
            ) AS specialty
        FROM users u
        LEFT JOIN doctor_specialties ds
            ON u.id = ds.doctor_id
        WHERE u.role = 'Doctor'
          AND u.is_active = 1
        GROUP BY u.id";

$result = $con->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $activeDoctors[] = $row;
    }
}

/*
|--------------------------------------------------------------------------
| 4. Patient Search Inputs
|--------------------------------------------------------------------------
*/
$requestedPatientId = intval($_GET['id'] ?? 0);
$requestedPatientUid = trim($_GET['uid'] ?? '');
$searchQuery = trim($_GET['search'] ?? '');

$patient = null;
$allVisits = [];
$allDocs = [];
$allAdmissions = [];
$allPayments = [];
$trends = [];

/*
|--------------------------------------------------------------------------
| 5. Fetch Selected Patient
|--------------------------------------------------------------------------
*/
if ($requestedPatientId > 0 || $requestedPatientUid !== '') {
    try {
        if ($requestedPatientId > 0) {
            $stmt = $con->prepare(
                "SELECT * FROM patients WHERE id = ?"
            );

            $stmt->bind_param("i", $requestedPatientId);

        } else {
            $stmt = $con->prepare(
                "SELECT * FROM patients WHERE patient_uid = ?"
            );

            $stmt->bind_param("s", $requestedPatientUid);
        }

        $stmt->execute();

        $patient = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($patient) {
            $pId = intval($patient['id']);

            /*
            |----------------------------------------------------------
            | 5A. Historical Visits
            |----------------------------------------------------------
            */
            $sql = "SELECT
                        pv.*,
                        u_doc.full_name AS doctor_name,
                        GROUP_CONCAT(
                            DISTINCT ds.specialty SEPARATOR ', '
                        ) AS doc_specialty,
                        u_rec.full_name AS recep_name,
                        vt.bp,
                        vt.heart_rate,
                        vt.temperature,
                        vt.weight,
                        vt.primary_complaints,
                        vt.nursing_observations,
                        vt.logged_at AS vitals_logged_at,
                        u_asst.full_name AS asst_doctor_name,
                        c.doctor_notes,
                        c.diagnosis,
                        c.prescription,
                        c.logged_at AS consult_logged_at,
                        adm.room_number AS ward_room,
                        adm.admission_date,
                        adm.discharge_date,
                        adm.status AS admission_status,
                        pay.receipt_number,
                        pay.registration_fee,
                        pay.file_charge,
                        pay.consultation_charge,
                        pay.total_amount,
                        pay.payment_mode,
                        pay.payment_status,
                        pay.payment_date
                    FROM patient_visits pv
                    LEFT JOIN users u_doc
                        ON pv.doctor_id = u_doc.id
                    LEFT JOIN doctor_specialties ds
                        ON u_doc.id = ds.doctor_id
                    LEFT JOIN users u_rec
                        ON pv.receptionist_id = u_rec.id
                    LEFT JOIN patient_vitals vt
                        ON vt.visit_id = pv.id
                    LEFT JOIN users u_asst
                        ON vt.logged_by = u_asst.id
                    LEFT JOIN consultations c
                        ON c.visit_id = pv.id
                    LEFT JOIN admissions adm
                        ON adm.visit_id = pv.id
                    LEFT JOIN payments pay
                        ON pay.visit_id = pv.id
                    WHERE pv.patient_id = ?
                    GROUP BY pv.id
                    ORDER BY pv.visit_date DESC, pv.visit_number DESC";

            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $pId);
            $stmt->execute();

            $allVisits = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $stmt->close();

            /*
            |----------------------------------------------------------
            | 5B. Diagnostic Documents
            |----------------------------------------------------------
            */
            $stmt = $con->prepare(
                "SELECT
                    md.*,
                    pv.visit_number,
                    pv.visit_date AS visit_dt,
                    u.full_name AS uploader_name
                 FROM medical_documents md
                 LEFT JOIN patient_visits pv
                    ON md.visit_id = pv.id
                 LEFT JOIN users u
                    ON md.uploaded_by_id = u.id
                 WHERE md.patient_id = ?
                 ORDER BY md.upload_date DESC"
            );

            $stmt->bind_param("i", $pId);
            $stmt->execute();

            $allDocs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $stmt->close();

            /*
            |----------------------------------------------------------
            | 5C. Admissions
            |----------------------------------------------------------
            */
            $stmt = $con->prepare(
                "SELECT
                    a.*,
                    pv.visit_number,
                    pv.visit_date
                 FROM admissions a
                 JOIN patient_visits pv
                    ON a.visit_id = pv.id
                 WHERE a.patient_id = ?
                 ORDER BY a.admission_date DESC"
            );

            $stmt->bind_param("i", $pId);
            $stmt->execute();

            $allAdmissions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $stmt->close();

            /*
            |----------------------------------------------------------
            | 5D. Payment History
            |----------------------------------------------------------
            */
            $stmt = $con->prepare(
                "SELECT
                    pay.*,
                    pv.visit_number,
                    pv.visit_date,
                    u.full_name AS cashier_name
                 FROM payments pay
                 JOIN patient_visits pv
                    ON pay.visit_id = pv.id
                 LEFT JOIN users u
                    ON pay.collected_by = u.id
                 WHERE pay.patient_id = ?
                 ORDER BY pay.payment_date DESC"
            );

            $stmt->bind_param("i", $pId);
            $stmt->execute();

            $allPayments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $stmt->close();

            /*
            |----------------------------------------------------------
            | 5E. Vitals and Neurological Trends
            |----------------------------------------------------------
            */
            $trendVisits = array_reverse($allVisits);

            foreach ($trendVisits as $tv) {
                if (
                    !empty($tv['bp']) ||
                    !empty($tv['diagnosis'])
                ) {
                    $trends[] = [
                        'visit_number' => $tv['visit_number'],
                        'visit_date'   => $tv['visit_date'],
                        'bp'           => $tv['bp'] ?: 'N/A',
                        'heart_rate'   => $tv['heart_rate'] ?: 'N/A',
                        'temperature'  => $tv['temperature'] ?: 'N/A',
                        'weight'       => $tv['weight'] ?: 'N/A',
                        'complaints'   => $tv['primary_complaints'] ?: 'None noted',
                        'diagnosis'    => $tv['diagnosis'] ?: 'Consultation In Progress',
                        'doctor'       => $tv['doctor_name'] ?: 'Unassigned'
                    ];
                }
            }
        }

    } catch (Throwable $e) {
        $error = 'Error loading patient history record: ' .
            $e->getMessage();
    }
}

$searchResults = [];

if (
    $searchQuery !== '' ||
    ($requestedPatientId === 0 && $requestedPatientUid === '')
) {
    try {
        $whereSql = '';
        $params = [];
        $types = '';

        if ($searchQuery !== '') {
            $term = '%' . $searchQuery . '%';

            $whereSql = "WHERE
                p.patient_uid LIKE ?
                OR p.full_name LIKE ?
                OR p.mobile_number LIKE ?
                OR p.blood_group LIKE ?";

            $params = [$term, $term, $term, $term];
            $types = 'ssss';
        }

        $sql = "SELECT
                    p.*,
                    COUNT(DISTINCT pv.id) AS total_visits,
                    MIN(pv.visit_date) AS first_visit,
                    MAX(pv.visit_date) AS last_visit,
                    GROUP_CONCAT(
                        DISTINCT c.diagnosis SEPARATOR ' | '
                    ) AS past_diagnoses
                FROM patients p
                LEFT JOIN patient_visits pv
                    ON p.id = pv.patient_id
                LEFT JOIN consultations c
                    ON c.visit_id = pv.id
                $whereSql
                GROUP BY p.id
                ORDER BY last_visit DESC, p.id DESC";

        $stmt = $con->prepare($sql);

        if (!empty($params)) {
            bindMySQLiParams($stmt, $types, $params);
        }

        $stmt->execute();

        $searchResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

    } catch (Throwable $e) {
        $error = 'Search query failed: ' . $e->getMessage();
    }
}

$portalHome = 'doctor_dashboard.php';

if ($currentUserRole === 'Receptionist') {
    $portalHome = 'receptionist_dashboard.php';
} elseif (
    $currentUserRole === 'Assistant Doctor' ||
    $currentUserRole === 'Nurse'
) {
    $portalHome = 'assistant_doctor_dashboard.php';
} elseif ($currentUserRole === 'Admin') {
    $portalHome = 'admin_dashboard.php';
}

if (!function_exists('getRelativeTime')) {
    function getRelativeTime($timestamp) {
        if (!$timestamp) {
            return 'Never';
        }

        $time = strtotime($timestamp);
        $diff = time() - $time;

        if ($diff < 60) {
            return 'Just now';
        }

        if ($diff < 3600) {
            return round($diff / 60) . ' mins ago';
        }

        if ($diff < 86400) {
            return round($diff / 3600) . ' hours ago';
        }

        if ($diff < 2592000) {
            return round($diff / 86400) . ' days ago';
        }

        if ($diff < 31536000) {
            return round($diff / 2592000) . ' months ago';
        }

        $years = round($diff / 31536000, 1);

        return ($years == 1)
            ? '1 year ago'
            : "$years years ago";
    }
}
?>