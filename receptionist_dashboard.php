<?php

require_once 'session.php';
include 'connect.php';

checkRole('Receptionist');

$recepId = $_SESSION['id'];
$recepName = $_SESSION['full_name'];

$error = ""; 
$success = ""; 
$patientId = 0;
$receiptData = null;

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_upload_report']))
{
    $patientId = (int)$_POST['uploadPatId'];
    $docType = $_POST['docType'];
    $docName = $_POST['docName'];

    $patientName = "";
    $nameQuery = mysqli_prepare($con, "SELECT full_name FROM patients WHERE id = ?");
    mysqli_stmt_bind_param($nameQuery, "i", $patientId);
    mysqli_stmt_execute($nameQuery);
    $nameResult = mysqli_stmt_get_result($nameQuery);
    $nameData = mysqli_fetch_assoc($nameResult);

    if($nameData)
    {
        $patientName = $nameData['full_name'];
    }

    if($patientId > 0 && !empty($docType) && !empty($docName) && isset($_FILES['docFile']))
    {
        $fileName = $_FILES['docFile']['name'];
        $tempName = $_FILES['docFile']['tmp_name'];
        $fileError = $_FILES['docFile']['error'];

        $allowed = ['pdf', 'png', 'jpg', 'jpeg'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if($fileError == 0 && in_array($extension, $allowed))
        {
            $folder = "uploads/";

            if(!is_dir($folder))
            {
                mkdir($folder, 0777, true);
            }

            $newFileName = time() . "_" . basename($fileName);
            $filePath = $folder . $newFileName;

            if(move_uploaded_file($tempName, $filePath))
            {
                $query = "INSERT INTO medical_documents(patient_id, document_type, document_name, file_path, uploaded_by_role, uploaded_by_id) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($con, $query);
                mysqli_stmt_bind_param($stmt, "isssss", $patientId, $docType, $docName, $filePath,$_SESSION['role'],$recepId);

                if(mysqli_stmt_execute($stmt))
                {
                    header("Location: receptionist_dashboard.php?uploaded=" . urlencode($patientName));
                    exit();
                }
                else
                {
                    $error = "Database error: " . mysqli_stmt_error($stmt);
                }
            }
            else
            {
                $error = "File upload failed. Check folder permissions.";
            }
        }
        else
        {
            $error = "Invalid file. Upload PDF, PNG or JPG.";
        }
    }
    else
    {
        $error = "Please fill all required fields and select a file.";
    }
}

if(isset($_GET['uploaded']))
{
    $success = "Document uploaded to " . htmlspecialchars($_GET['uploaded']) . " successfully!";
}

if(isset($_GET['receipt']) && !empty($_GET['receipt']))
{
    $rQuery = "SELECT p.*, pv.visit_number, pr.full_name, pr.patient_uid FROM payments p JOIN patient_visits pv ON p.visit_id = pv.id 
              JOIN patients pr ON p.patient_id = pr.id 
              WHERE p.receipt_number = ?";

    $result = mysqli_prepare($con, $rQuery);
    if($result)
    {
        $rNo = trim($_GET['receipt']);
        mysqli_stmt_bind_param($result, "s", $rNo);
        mysqli_stmt_execute($result);
        $receiptData = mysqli_fetch_assoc(mysqli_stmt_get_result($result));
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_discharge']))
{
  $admId = (int)($_POST['admId'] ?? 0); 
  if($admId > 0)
    { 
      $query = "UPDATE admissions SET status = 'Discharged', discharge_date = NOW() WHERE id = ? AND status = 'Admitted'";
      $stmt = mysqli_prepare($con,$query);
      mysqli_stmt_bind_param($stmt, "i", $admId); 
      if(mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0)
        { 
          header("Location: receptionist_dashboard.php?discharged=1");
          exit();
        }
        else
        { 
            $error = "Discharge failed or patient is already discharged.";
        }
      }
      else
        {
          $error = "Invalid admission selected.";
        }
      }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_admit']))
{
    $visitId = (int)($_POST['admitVisitId'] ?? 0);
    $patientId = (int)($_POST['admitPatId'] ?? 0);
    $room = trim($_POST['wardBed'] ?? '');

    if ($visitId <= 0 || $patientId <= 0 || $room === '')
    {
        $error = "Please select a patient and enter the ward bed.";
    }
    else
    {
        $stmt = mysqli_prepare($con,"SELECT id FROM patient_visits WHERE id = ? AND patient_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $visitId, $patientId);
        mysqli_stmt_execute($stmt);

        $checkResult = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($checkResult) === 0)
        {
            $error = "Invalid patient or visit selected.";
        }
        else
        {
            $stmt = mysqli_prepare($con,"SELECT id FROM admissions WHERE visit_id = ? AND status = 'Admitted'");
            mysqli_stmt_bind_param($stmt, "i", $visitId);
            mysqli_stmt_execute($stmt);

            $existing = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($existing) > 0)
            {
                $error = "This patient is already admitted.";
            }
            else
            {
                $stmt = mysqli_prepare($con,"INSERT INTO admissions (patient_id, visit_id, room_number, admission_date, status) VALUES (?, ?, ?, NOW(), 'Admitted')");
                mysqli_stmt_bind_param($stmt,"iis",$patientId,$visitId,$room);

                if(mysqli_stmt_execute($stmt)) {

                    $update = mysqli_prepare($con,"UPDATE patient_visits SET status = 'Admitted', allocated_room = ? WHERE id = ?");
                    mysqli_stmt_bind_param($update, "si", $room, $visitId);

                    if (mysqli_stmt_execute($update))
                    {
                        header("Location: receptionist_dashboard.php?admitted=1");
                        exit();
                    } 
                    else
                    {
                        $error = "Admission saved, but visit update failed: " . mysqli_stmt_error($update);
                    }
                }
                else
                {
                    $error = "Admission failed: " . mysqli_stmt_error($stmt);
                }
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_route_visit'])) {
    $patId = (int)($_POST['routePatId'] ?? 0);
    $docId = (int)($_POST['doctorId'] ?? 0);
    $room = trim($_POST['allocatedRoom'] ?? 'OPD Room 101');

    if ($patId <= 0 || $docId <= 0) {
        $error = "Please select a valid doctor and enter the room for check-in.";
    } else {
        
        $vStmt = mysqli_prepare($con, "SELECT COUNT(*) AS total FROM patient_visits WHERE patient_id = ?");
        mysqli_stmt_bind_param($vStmt, "i", $patId);
        mysqli_stmt_execute($vStmt);
        $vRes = mysqli_stmt_get_result($vStmt);
        $vCount = (int)(mysqli_fetch_assoc($vRes)['total'] ?? 0) + 1;
        mysqli_stmt_close($vStmt);

        $stmt = mysqli_prepare($con, "INSERT INTO patient_visits (patient_id, visit_number, status, receptionist_id, doctor_id, allocated_room) VALUES (?, ?, 'Registered', ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiiis", $patId, $vCount, $recepId, $docId, $room);

        if (mysqli_stmt_execute($stmt)) {
            $newVisitId = mysqli_insert_id($con);
            logActivity($recepId, "Check In Patient", "Checked in patient ID: $patId for Visit #$vCount (Room: $room, Doctor ID: $docId).");
            header("Location: receptionist_dashboard.php?routed=1&vno=" . $vCount);
            exit();
        } else {
            $error = "Failed to check in patient: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt);
    }
}

$result = mysqli_query($con, "SELECT COUNT(*) AS total FROM patients");
$count = mysqli_fetch_assoc($result)['total'] + 1;
$patientUid = "NEUR-" . date('Y') . "-" . str_pad($count, 4, "0", STR_PAD_LEFT);

$doctorsList = [];

$query = "SELECT u.id, u.full_name,GROUP_CONCAT(ds.specialty SEPARATOR ',') AS specialty FROM users u LEFT JOIN doctor_specialties ds ON u.id = ds.doctor_id WHERE u.role = 'Doctor' AND u.is_active = 1 GROUP BY u.id";
$result = mysqli_query($con, $query);
if($result)
{
    $doctorsList = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if($_SERVER["REQUEST_METHOD"] == 'POST' && isset($_POST['action_register']))
{

  if (($_POST['paymentMode'] ?? 'Cash') === 'UPI')
  {
        http_response_code(400);
        exit("UPI payment must be completed through Razorpay.");
  }

    $name = $_POST['fullName'];
    $gender = $_POST['gender'];
    $age = (int) $_POST['age'];
    $dob = $_POST['dob'];
    $blood = $_POST['bloodGroup'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $emergency_contact = $_POST['emergency'];
    $room = $_POST['allocatedRoom'] ?? 'OPD Room 101';
    $doctor = (int) $_POST['doctorId'];
    $regFee = (float) $_POST['regFee'];
    $fileFee = (float) $_POST['fileFee'];
    $paymentMode = $_POST['paymentMode'] ?? 'Cash';
  

    if($name == "" || $gender == ""|| $dob == "" || $mobile == "" || $address == "" || $emergency_contact == "" || $doctor <= 0)
    {
        $error = "Please fill all required fields and select a Doctor.";
    }
    else
    {
        mysqli_begin_transaction($con);
        try
        {
            $query = "INSERT INTO patients (patient_uid, full_name, gender, age, dob, blood_group, mobile_number, address, emergency_contact) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt,"sssisssss",$patientUid,$name,$gender,$age,$dob,$blood,$mobile,$address,$emergency_contact);
            mysqli_stmt_execute($stmt);

            $patientId = mysqli_insert_id($con);

            $query = "INSERT INTO patient_visits (patient_id, visit_number, status,receptionist_id, doctor_id, allocated_room) VALUES (?, 1, 'Registered', ?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt,"iiis",$patientId,$recepId,$doctor,$room);
            mysqli_stmt_execute($stmt);
            $visitId = mysqli_insert_id($con);


            $result = mysqli_query($con,"SELECT COUNT(*) AS total FROM payments");
            $count = mysqli_fetch_assoc($result)['total'] + 1;

            $receipt = "REC" . date('Y') . "-" .str_pad($count, 4, "0", STR_PAD_LEFT);
            $total = $regFee + $fileFee;


            $query = "INSERT INTO payments (patient_id, visit_id, receipt_number,registration_fee, file_charge, total_amount,payment_mode, collected_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt,"iisdddsi",$patientId,$visitId,$receipt,$regFee,$fileFee,$total,$paymentMode,$recepId);
            mysqli_stmt_execute($stmt);
            mysqli_commit($con);
            logActivity($recepId,"Register Patient","Registered $name ($patientUid).");
            header("Location: receptionist_dashboard.php?success=1&receipt=$receipt");
            exit();
        }
        catch(Exception $e)
        {
          mysqli_rollback($con);
          $error = "Registration failed: " . $e->getMessage();
        }
    }
}
$query = "SELECT 
            pv.id,
            pv.visit_date,
            pv.visit_number,
            pv.status,
            pv.allocated_room,
            p.patient_uid,
            p.full_name,
            u.full_name AS doc_name
          FROM patient_visits pv
          JOIN patients p ON pv.patient_id = p.id
          LEFT JOIN users u ON pv.doctor_id = u.id
          WHERE pv.status IN ('Registered', 'Vitals Recorded')
          ORDER BY pv.visit_date ASC";

$result = mysqli_query($con, $query);
$visitQueue = [];
if($result)
{
    $visitQueue = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_update_patient']))
{
    $patientId = (int)($_POST['editPatId'] ?? 0);
    $name = $_POST['editFullName'];
    $gender = $_POST['editGender'];
    $age = (int)($_POST['editAge'] ?? 0);
    $dob = $_POST['editDob'];
    $blood = $_POST['editBloodGroup'];
    $mobile = $_POST['editMobile'];
    $address = $_POST['editAddress'];
    $emergency = $_POST['editEmergency'];

    if($patientId > 0 && $name != '' && $mobile != '')
    {
        $query = "UPDATE patients SET full_name=?, gender=?, age=?, dob=?,blood_group=?, mobile_number=?,address=?, emergency_contact=? WHERE id=?";
        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param($stmt,"ssisssssi",$name,$gender,$age,$dob,$blood,$mobile,$address,$emergency,$patientId);
        if(mysqli_stmt_execute($stmt))
        {
            $success = "Patient information updated successfully!";
        }
        else
        {
            $error = "Failed to update patient: " . mysqli_error($con);
        }
    }
    else
    {
        $error = "Name and Mobile Number are required.";
    }
}
$search = $_GET['search'] ?? '';
$patients = [];

if($search != '')
{
    $query = "SELECT p.id, p.patient_uid, p.full_name, p.mobile_number, p.gender, p.age, p.dob, p.blood_group, p.address, p.emergency_contact,
                     COUNT(DISTINCT pv.id) AS total_visits,
                     MAX(pv.visit_date) AS last_visit,
                     GROUP_CONCAT(DISTINCT c.diagnosis SEPARATOR ' | ') AS past_diagnoses
              FROM patients p
              LEFT JOIN patient_visits pv ON p.id = pv.patient_id
              LEFT JOIN consultations c ON c.visit_id = pv.id
              WHERE p.patient_uid LIKE ? OR p.full_name LIKE ? OR p.mobile_number LIKE ?
              GROUP BY p.id
              ORDER BY p.id DESC
              LIMIT 10";
    $stmt = mysqli_prepare($con, $query);

    $searchValue = "%$search%";
    mysqli_stmt_bind_param($stmt,"sss",$searchValue,$searchValue,$searchValue);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $patients = mysqli_fetch_all($result,MYSQLI_ASSOC);
}

$query = "SELECT a.id, a.room_number, a.admission_date, a.admission_reason, a.treatment_plan,
                 p.id AS patient_id, p.full_name, p.patient_uid,
                 u_doc.full_name AS doctor_name, c.diagnosis
          FROM admissions a
          JOIN patients p ON a.patient_id = p.id
          JOIN patient_visits pv ON a.visit_id = pv.id
          LEFT JOIN users u_doc ON (a.doctor_id = u_doc.id OR pv.doctor_id = u_doc.id)
          LEFT JOIN consultations c ON c.visit_id = pv.id
          WHERE a.status = 'Admitted'
          ORDER BY a.admission_date ASC";
$result = mysqli_query($con, $query);
$activeAdmissions = $result ? mysqli_fetch_all($result,MYSQLI_ASSOC) : [];

$result = mysqli_query($con,"SELECT id, patient_uid, full_name FROM patients ORDER BY full_name");
$allPat = mysqli_fetch_all($result,MYSQLI_ASSOC);

$admitCandidates = []; 

$query = "SELECT pv.id AS visit_id, pv.patient_id, p.full_name, p.patient_uid 
          FROM patient_visits pv JOIN patients p ON pv.patient_id = p.id 
          WHERE pv.status IN ('Consultation Completed') 
          AND pv.id NOT IN ( SELECT visit_id FROM admissions WHERE status = 'Admitted') 
          ORDER BY pv.visit_date ASC";
          
$result = mysqli_query($con, $query);

if($result)
  { 
    $admitCandidates = mysqli_fetch_all($result, MYSQLI_ASSOC); 
  }
$query = "SELECT u.id, u.full_name, u.is_active, GROUP_CONCAT(ds.specialty SEPARATOR ', ') AS specialty FROM users u LEFT JOIN doctor_specialties ds ON u.id = ds.doctor_id WHERE u.role = 'Doctor' GROUP BY u.id ORDER BY u.full_name";
$result = mysqli_query($con, $query);
$fullDocs = mysqli_fetch_all($result,MYSQLI_ASSOC);

if(isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    foreach ($patients as $patient) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($patient['patient_uid']) . "</td>";
        echo "<td>" . htmlspecialchars($patient['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($patient['mobile_number']) . "</td>";
        echo "<td>" . htmlspecialchars($patient['gender']) . "</td>";
        echo "<td>" . htmlspecialchars($patient['age']) . "</td>";
        echo "</tr>";
    }
    exit;
}

?>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NeuroVault - Receptionist Desk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-logo">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Neuro<span>Vault</span></span>
    </div>

  
    
    <div class="sidebar-menu">
      <div class="menu-label">Receptionist Desk</div>
      <a href="receptionist_dashboard.php" class="nav-link-custom active">
        <i class="fa-solid fa-desktop"></i> Reception Queue
      </a>
      
      <div>
        <a href="patient_history.php" class="nav-link-custom">
        <i class="fa-solid fa-file-invoice-dollar"></i> Patient History
      </a>
    </div>
    </div>

    <div class="sidebar-footer">
      <div class="user-profile-sm justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <div class="user-avatar-sm">R</div>
          <div>
            <h6 class="m-0 fw-semibold text-dark small"><?php echo htmlspecialchars($recepName); ?></h6>
            <span class="text-muted small" style="font-size: 0.75rem;">Receptionist</span>
          </div>
        </div>
        <a href="logout.php" class="text-danger" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
      </div>
    </div>
  </aside>

  <main class="main-wrapper">
    <header class="top-navbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary btn-sm btn-mobile-toggle" onclick="toggleSidebar()">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h4 class="m-0 fw-bold text-dark">Patient Admission</h4>
        <span class="badge badge-custom badge-role-patient">Role: Receptionist</span>
</div>
    </header>

    <section class="content-body">
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if (!empty($success) || isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-check me-2"></i><?php echo $success ?: "Patient Registered Successfully!"; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if (isset($_GET['routed'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-check me-2"></i>Patient successfully checked in for Visit #<?php echo (int)($_GET['vno'] ?? 1); ?> and routed to Assistant Doctor vitals desk!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if (isset($_GET['discharged'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-info me-2"></i>Patient Successfully Discharged from Inpatient Ward.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if (isset($_GET['admitted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-check me-2"></i>Patient successfully admitted to Inpatient Ward Bed!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>

      <div class="row">

        <div class="col-lg-7">
          <div class="card-custom p-4 mb-4">
            <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-magnifying-glass me-2"></i>Search Existing Patient</h5>
            <form method="GET" action="receptionist_dashboard.php">
              <div class="input-group">
                <input type="text" class="form-control" id="search" onkeyup="searchData()" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary fw-semibold"><i class="fa-solid fa-search me-1"></i> Search</button>
                <?php if (!empty($search)): ?>
                  <a href="receptionist_dashboard.php" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
              </div>
            </form>
            <script>
              function searchData()
              {
                  var search = document.getElementById("search").value;
                  var data = new XMLHttpRequest();
                  data.open("get","receptionist_dashboard.php?ajax=1&search="+encodeURIComponent(search),true);

                  data.onreadystatechange = function()
                  {
                    if(this.readyState == 4 && this.status == 200)
                      {
                        document.getElementById("patientResults").innerHTML = this.responseText;
                      }
                  }
                  data.send();
              }
            </script>
            
            <?php if (!empty($search)): ?>
              <div class="table-responsive mt-3 border rounded">
                <table class="table table-custom table-sm mb-0 align-middle">
                  <thead>
                    <tr class="bg-light">
                      <th style="width: 30%;">Patient Profile</th>
                      <th style="width: 32%;">Diagnosis History</th>
                      <th class="text-end" style="width: 38%;">Check-In</th>
                    </tr>
                  </thead>
                  <tbody id="patientResults">
                    <?php if (empty($patients)): ?>
                      <tr>
                        <td colspan="3" class="text-center py-3 text-muted">
                          <i class="fa-solid fa-user-slash me-1"></i> No matching patient records found.
                        </td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($patients as $p): ?>
                        <tr>
                          <td>
                            <div class="d-flex align-items-center gap-2 mb-1">
                              <span class="badge bg-primary-subtle text-primary border"><?php echo htmlspecialchars($p['patient_uid']); ?></span>
                              <strong class="text-dark"><?php echo htmlspecialchars($p['full_name']); ?></strong>
                            </div>
                            <div class="small text-muted">
                              <?php echo htmlspecialchars((string)$p['age']); ?>y / <?php echo htmlspecialchars($p['gender']); ?> · Blood: <?php echo htmlspecialchars($p['blood_group'] ?: 'N/A'); ?><br>
                              <i class="fa-solid fa-phone me-1"></i><?php echo htmlspecialchars($p['mobile_number']); ?>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-secondary mt-1 px-2 py-0.5" style="font-size: 0.72rem;" onclick='openEditModal(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                              <i class="fa-solid fa-pen-to-square me-1"></i>Edit Profile
                            </button>
                          </td>
                          <td>
                            <?php if (($p['total_visits'] ?? 0) > 1): ?>
                              <span class="badge bg-success-subtle text-success border mb-1">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i><?php echo (int)$p['total_visits']; ?> Previous Visits
                              </span>
                            <?php else: ?>
                              <span class="badge bg-info-subtle text-info border mb-1">
                                <i class="fa-solid fa-user-plus me-1"></i>1 Visit Logged
                              </span>
                            <?php endif; ?>
                            
                            <?php if (!empty($p['last_visit'])): ?>
                              <div class="small text-muted">Last Visit: <?php echo date('d M Y', strtotime($p['last_visit'])); ?></div>
                            <?php endif; ?>

                            <?php if (!empty($p['past_diagnoses'])): ?>
                              <div class="small text-truncate mt-1" style="max-width: 250px;" title="<?php echo htmlspecialchars($p['past_diagnoses']); ?>">
                                <i class="fa-solid fa-brain text-primary me-1"></i>Past: <?php echo htmlspecialchars($p['past_diagnoses']); ?>
                              </div>
                            <?php endif; ?>
                          </td>
                          <td class="text-end">
                            <div class="mb-2">
                              <a href="patient_history.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary fw-bold" target="_blank">
                                <i class="fa-solid fa-folder-open me-1"></i>View Patient History
                              </a>
                            </div>
                            <form method="POST" action="receptionist_dashboard.php" class="d-inline-flex flex-wrap gap-1 align-items-center justify-content-end">
                              <input type="hidden" name="routePatId" value="<?php echo $p['id']; ?>">
                              <input type="hidden" name="action_route_visit" value="1">
                              <input type="text" class="form-control form-control-sm" name="allocatedRoom" placeholder="Room/Desk" required style="width: 90px;" value="OPD 101">
                              <select name="doctorId" class="form-select form-select-sm" required style="width: 140px;">
                                <option value="" selected disabled>Select Doctor</option>
                                <?php foreach ($fullDocs as $doc): ?>
                                  <?php if ($doc['is_active'] == 1): ?>
                                    <option value="<?php echo $doc['id']; ?>">
                                      <?php echo htmlspecialchars($doc['full_name']); ?>
                                    </option>
                                  <?php endif; ?>
                                <?php endforeach; ?>
                              </select>
                              <button type="submit" class="btn btn-sm btn-success fw-semibold">
                                <i class="fa-solid fa-user-check me-1"></i>Check In #<?php echo (($p['total_visits'] ?? 0) + 1); ?>
                              </button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>


          <div class="card-custom p-4 mb-4">
            <h5 class="fw-bold mb-4 text-primary border-bottom pb-2"><i class="fa-solid fa-user-plus me-2"></i>New Patient Registration</h5>
            <form method="POST" action="receptionist_dashboard.php" id="registrationForm">
              <input type="hidden" name="action_register" value="1">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label form-label-custom">Patient ID</label>
                  <input type="text" class="form-control bg-light fw-bold text-primary" value="<?php  echo $patientUid ?>" readonly>
                </div>

                <div class="col-md-6">
                  <label for="fullName" class="form-label form-label-custom">Full Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="fullName" name="fullName" required placeholder="">
                </div>

                <div class="col-md-4">
                  <label for="gender" class="form-label form-label-custom">Gender <span class="text-danger">*</span></label>
                  <select class="form-select" id="gender" name="gender" required>
                    <option value="" selected disabled>Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                </div>

                <div class="col-md-4">
                  <label for="dob" class="form-label form-label-custom">Date of Birth <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="dob" name="dob" required onchange="calculateAge()">
                </div>

                <div class="col-md-4">
                  <label for="age" class="form-label form-label-custom">Age <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="age" name="age" required placeholder="">
                </div>

                <div class="col-md-6">
                  <label for="bloodGroup" class="form-label form-label-custom">Blood Group</label>
                  <select class="form-select" id="bloodGroup" name="bloodGroup">
                    <option value="">Select</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label for="mobile" class="form-label form-label-custom">Mobile Number<span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="mobile" name="mobile" required pattern="[0-9]{10}" placeholder="">
                </div>

                <div class="col-md-12">
                  <label for="address" class="form-label form-label-custom">Residential Address <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="address" name="address" rows="2" required placeholder=""></textarea>
                </div>

                <div class="col-md-12">
                  <label for="emergency" class="form-label form-label-custom">Emergency Contact <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="emergency" name="emergency" required placeholder="">
                </div>

                <div class="col-12 mt-4"><h6 class="fw-bold text-primary border-bottom pb-2">Doctor Assigned & Rooms</h6></div>
                <div class="col-md-6">
                  <label for="doctorId" class="form-label form-label-custom">Assign Doctor <span class="text-danger">*</span></label>
                <select name="doctorId" class="form-select">
                  <option value="">Select Doctor</option>
                  <?php foreach ($fullDocs as $doctor): ?>
                    <option value="<?php echo $doctor['id']; ?>">
                      <?php echo htmlspecialchars($doctor['full_name']); ?>
                    </option>
                    <?php endforeach; ?>
                  </select>

                </div>
                <div class="col-md-6">
                  <label for="allocatedRoom" class="form-label form-label-custom">OPD Room</label>
                  <input type="text" class="form-control" id="allocatedRoom" name="allocatedRoom" required>
                </div>

                <div class="col-12 mt-4"><h6 class="fw-bold text-primary border-bottom pb-2">Charges</h6></div>
                <div class="col-md-4">
                  <label class="form-label form-label-custom">Registration Fee</label>
                  <input type="number" class="form-control text-end" name="regFee" value="200">
                </div>

                <div class="col-md-4">
                  <label class="form-label form-label-custom">File Creation Fee</label>
                  <input type="number" class="form-control text-end" name="fileFee" value="100">
                </div>

                <div class="col-md-4">
                <label class="form-label form-label-custom">Payment Mode</label>
                    <select class="form-select" name="paymentMode"  id="paymentMode" required>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                    </select>
                  </div>

              </div>
              <button type="submit" class="btn btn-primary w-100 mt-4 py-2.5 fw-bold">Register & Check-Out</button>
            </form>
          </div>

          <div class="card-custom p-4">
            <h5 class="fw-bold mb-4 text-primary border-bottom pb-2"><i class="fa-solid fa-file-arrow-up me-2"></i>Upload Reports</h5>
            <form method="POST" action="receptionist_dashboard.php" enctype="multipart/form-data">
              <input type="hidden" name="action_upload_report" value="1">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="uploadPatId" class="form-label form-label-custom">Select Patient <span class="text-danger">*</span></label>
                  <select class="form-select" id="uploadPatId" name="uploadPatId" required>
                    <option value="" selected>Select Profile</option>
                    <?php foreach ($allPat as $ap): ?><option value="<?php echo $ap['id']; ?>"><?php echo htmlspecialchars($ap['full_name']); ?> (<?php echo $ap['patient_uid']; ?>)</option><?php endforeach; ?>
                  </select>
                </div>


                <div class="col-md-6">
                  <label for="docType" class="form-label form-label-custom">Report Category</label>
                  <select class="form-select" id="docType" name="docType" required>
                    <option value="" selected>Select</option>
                    <option value="EEG Report">EEG Report</option>
                    <option value="MRI Report">MRI Report</option>
                    <option value="CT Scan">CT Scan Report</option>
                    <option value="emg report">EMG Report</option>
                    <option value="blood report">Blood Lab Report</option>
                    <option value="ncs report">NCS Report</option>
                    <option value="csf">CSF / Lumbar Puncture Report</option>
                    <option value="nsphy">Neuropsychological Assessment Report</option>
                    <option value="Prescription">Prescription Scan</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="docName" class="form-label form-label-custom">Document Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="docName" name="docName" placeholder="" required>
                </div>
                <div class="col-md-6">
                  <label for="docFile" class="form-label form-label-custom">Attach Document File (PDF, PNG, JPG) <span class="text-danger">*</span></label>
                  <input type="file" class="form-control" id="docFile" name="docFile" required>
                </div>
              </div>
              <button type="submit" class="btn btn-secondary w-100 mt-3 py-2 fw-bold text-white" style="background-color: var(--secondary-color); border: 0;">Upload Reports</button>
            </form>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card-custom p-4 mb-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-list-check me-2"></i>Active Patient Queue</h5>
            <div class="table-responsive">
              <table class="table table-custom table-sm">
                <thead>
                  <tr>
                    <th>Patient Name</th>
                    <th>Visit Sequence / Room</th>
                    <th>Assigned Doctor</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(empty($visitQueue)): ?>
                    <tr>
                      <td colspan="3" class="text-center py-3 text-muted"></td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($visitQueue as $vq): ?>
                      <tr>
                        <td>
                          <strong><?php echo htmlspecialchars($vq['full_name']); ?></strong><br>
                          <small class="text-muted"><?php echo htmlspecialchars($vq['patient_uid']); ?></small><br>
                          
                          <?php if($vq['status'] === 'Registered'): ?>
                            <span class="badge bg-warning-subtle text-warning border px-1.5 py-0.5"><small>Vitals Pending</small></span>
                          <?php else: ?>
                            <span class="badge bg-primary-subtle text-primary border px-1.5 py-0.5"><small>Consult Pending</small></span>
                          <?php endif; ?>

                        </td>
                        <td>
                          Visit #<?php echo $vq['visit_number']; ?><br>
                          <small class="text-info fw-semibold"><i class="fa-solid fa-door-open"></i> <?php echo htmlspecialchars($vq['allocated_room'] ?? 'n/a'); ?></small>
                        </td>
                        <td>
                          <span class="small fw-bold text-dark"><?php echo htmlspecialchars($vq['doc_name'] ?? 'Unassigned'); ?></span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card-custom p-4 mb-4">
            <h5 class="fw-bold mb-3 text-primary border-bottom pb-2"><i class="fa-solid fa-bed me-2"></i>Patient Ward Admission</h5>            
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-circle-check text-success me-1"></i>Currently Admitted Patients</h6>
            <div class="table-responsive border rounded mb-4">
              <table class="table table-sm table-custom mb-0 align-middle">
                <thead class="bg-light">
                  <tr>
                    <th>Patient / Bed</th>
                    <th>Treating Doctor</th>
                    <th>Diagnosis & Treatment Plan</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($activeAdmissions)): ?>
                    <tr><td colspan="4" class="text-center text-muted small py-3">No active inpatients currently admitted.</td></tr>
                  <?php else: ?>
                    <?php foreach ($activeAdmissions as $aa): ?>
                      <tr>
                        <td>
                          <strong><?php echo htmlspecialchars($aa['patient_uid']); ?></strong> - <?php echo htmlspecialchars($aa['full_name']); ?><br>
                          <span class="badge bg-info text-dark border"><i class="fa-solid fa-bed me-1"></i><?php echo htmlspecialchars($aa['room_number']); ?></span>
                          <small class="text-muted d-block">Adm: <?php echo date('M d, H:i', strtotime($aa['admission_date'])); ?></small>
                        </td>
                        <td>
                          <small class="fw-semibold text-dark"><?php echo htmlspecialchars($aa['doctor_name'] ?? 'Neurologist'); ?></small>
                        </td>
                        <td>
                          <small class="fw-bold text-dark d-block"><?php echo htmlspecialchars($aa['diagnosis'] ?? 'Inpatient Care'); ?></small>
                          <?php if (!empty($aa['treatment_plan'])): ?>
                            <small class="text-muted d-block text-truncate" style="max-width: 180px;" title="<?php echo htmlspecialchars($aa['treatment_plan']); ?>">
                              <i class="fa-solid fa-notes-medical me-1"></i><?php echo htmlspecialchars($aa['treatment_plan']); ?>
                            </small>
                          <?php endif; ?>
                        </td>
                        <td class="text-end">
                          <a href="patient_history.php?id=<?php echo (int)($aa['patient_id'] ?? 0); ?>" class="btn btn-xs btn-outline-primary py-0.5 px-2 mb-1" target="_blank" title="View Patient History">
                            <i class="fa-solid fa-folder-open"></i>
                          </a>
                          <form method="POST" action="receptionist_dashboard.php" class="d-inline" onsubmit="return confirm('Are you sure you want to discharge this patient? The record will remain permanently preserved in Patient History.');">
                            <input type="hidden" name="admId" value="<?php echo $aa['id']; ?>">
                            <input type="hidden" name="action_discharge" value="1">
                            <button type="submit" class="btn btn-xs btn-outline-danger py-0.5 px-2 fw-bold"><small>Discharge</small></button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>



          <div class="card-custom p-4">
            <h5 class="fw-bold mb-3 text-primary border-bottom pb-2"><i class="fa-solid fa-user-doctor me-2"></i>Active Doctors</h5>
            <div class="table-responsive border rounded">
              <table class="table table-sm table-custom mb-0">
                <thead class="bg-light">
                  <tr>
                    <th>Doctor Name</th>
                    <th>Doctor Specialty</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    try
                    {
                        $result = mysqli_query($con, "SELECT u.id, u.full_name, u.is_active, GROUP_CONCAT(ds.specialty SEPARATOR ', ') as specialty FROM users u LEFT JOIN doctor_specialties ds ON u.id = ds.doctor_id WHERE u.role = 'Doctor' GROUP BY u.id ORDER BY u.full_name ASC");
                        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
                        if(empty($rows))
                        {
                            echo "<tr><td colspan='3' class='text-center text-muted small py-2'>No active doctors found.</td></tr>";
                        }
                        else
                        {
                            foreach ($rows as $fd)
                            {
                  ?>
                            <tr>
                              <td><strong><?php echo htmlspecialchars($fd['full_name']); ?></strong></td>
                              <td><small class="text-muted"><?php echo htmlspecialchars($fd['specialty'] ?? 'General Neurology'); ?></small></td>
                              <td>
                                <?php echo $fd['is_active'] ? '<span class="text-success small fw-semibold"><i class="fa-solid fa-circle-check"></i> Available</span>' : '<span class="text-danger small fw-semibold"><i class="fa-solid fa-circle-minus"></i> Out</span>'; ?>
                              </td>
                            </tr>
                  <?php 
                    }
                  }
                }
                    catch(Exception $e)
                    {
                        echo "<tr><td colspan='3' class='text-center text-muted small py-2'>Error loading doctors database.</td></tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="modal fade" id="editPatientModal" tabindex="-1" aria-labelledby="editPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold" id="editPatientModalLabel"><i class="fa-solid fa-user-pen text-primary me-2"></i>Edit Patient</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form method="POST" action="receptionist_dashboard.php">
          <div class="modal-body p-4">
            <input type="hidden" name="action_update_patient" value="1">
            <input type="hidden" name="editPatId" id="editPatId">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="editFullName" class="form-label form-label-custom">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editFullName" name="editFullName" required>
              </div>


              <div class="col-md-6">
                <label for="editMobile" class="form-label form-label-custom">Mobile Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="editMobile" name="editMobile" required pattern="[0-9]{10}">
              </div>

              <div class="col-md-4">
                <label for="editGender" class="form-label form-label-custom">Gender <span class="text-danger">*</span></label>
                <select class="form-select" id="editGender" name="editGender" required>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>

              <div class="col-md-4">
                <label for="editDob" class="form-label form-label-custom">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="editDob" name="editDob" required onchange="calculateEditAge()">
              </div>

              <div class="col-md-4">
                <label for="editAge" class="form-label form-label-custom">Age <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="editAge" name="editAge" required>
              </div>

              <div class="col-md-6">
                <label for="editBloodGroup" class="form-label form-label-custom">Blood Group</label>
                <select class="form-select" id="editBloodGroup" name="editBloodGroup">
                  <option value="">Select</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="editEmergency" class="form-label form-label-custom">Emergency Contact <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editEmergency" name="editEmergency" required>
              </div>
              <div class="col-md-12">
                <label for="editAddress" class="form-label form-label-custom">Residential Address <span class="text-danger">*</span></label>
                <textarea class="form-control" id="editAddress" name="editAddress" rows="2" required></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary fw-bold">Update Records</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <?php if (!empty($receiptData)): ?>
          <div id="printableReceipt" class="p-4">
            <div class="text-center mb-4">
              <i class="fa-solid fa-brain fs-1 text-primary mb-2"></i>
              <h4 class="fw-bold m-0">NEUROVAULT RECORD PORTAL</h4>
              <p class="text-muted small m-0">Admissions Receipt Invoice</p>
            </div>
            <hr>
            <div class="row g-2 mb-3 small">
              <div class="col-6">
                <span class="text-muted d-block">Receipt No:</span>
                <strong>#<?php echo $receiptData['receipt_number']; ?></strong>
              </div>
              <div class="col-6 text-end">
                <span class="text-muted d-block">Date:</span>
                <strong><?php echo date('Y-m-d', strtotime($receiptData['payment_date'])); ?></strong>
              </div>
              <div class="col-6 mt-2">
                <span class="text-muted d-block">Patient Name:</span>
                <strong><?php echo htmlspecialchars($receiptData['full_name']); ?></strong>
              </div>
              <div class="col-6 text-end mt-2">
                <span class="text-muted d-block">Patient UID:</span>
                <strong><?php echo htmlspecialchars($receiptData['patient_uid']); ?></strong>
              </div>
            </div>
            <hr>
            <table class="w-100 mb-4 small">
              <thead>
                <tr class="border-bottom text-muted">
                  <th class="pb-2">Description</th>
                  <th class="text-end pb-2">Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="py-2">Registration Fee</td>
                  <td class="text-end py-2">₹<?php echo number_format($receiptData['registration_fee'], 2); ?></td>
                </tr>

                <tr>
                  <td class="py-2">Digital File Fee</td>
                  <td class="text-end py-2">₹<?php echo number_format($receiptData['file_charge'], 2); ?></td>
                </tr>
              </tbody>
            </table>
            <div class="d-flex align-items-center justify-content-between border-top pt-2">
              <h6 class="fw-bold m-0">Paid via <?php echo htmlspecialchars($receiptData['payment_mode']); ?></h6>
              <h5 class="fw-bold text-success m-0">₹<?php echo number_format($receiptData['total_amount'], 2); ?></h5>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print Receipt</button>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

  <script>
    function toggleSidebar()
    {
      document.querySelector('.sidebar').classList.toggle('show');
    }
    
    function calculateAge()
    {
      const dobVal = document.getElementById('dob').value;
      if (!dobVal) return;
      const dob = new Date(dobVal);
      const diffMs = Date.now() - dob.getTime();
      const ageDt = new Date(diffMs); 
      document.getElementById('age').value = Math.abs(ageDt.getUTCFullYear() - 1970);
    }

    function calculateEditAge() {
      const dobVal = document.getElementById('editDob').value;
      if (!dobVal) return;
      const dob = new Date(dobVal);
      const diffMs = Date.now() - dob.getTime();
      const ageDt = new Date(diffMs); 
      document.getElementById('editAge').value = Math.abs(ageDt.getUTCFullYear() - 1970);
    }

function openEditModal(patient)
{
    document.getElementById('editPatId').value = patient.id;
    document.getElementById('editFullName').value = patient.full_name;
    document.getElementById('editMobile').value = patient.mobile_number;
    document.getElementById('editGender').value = patient.gender;
    document.getElementById('editDob').value = patient.dob;
    document.getElementById('editAge').value = patient.age;
    document.getElementById('editBloodGroup').value = patient.blood_group || '';
    document.getElementById('editEmergency').value = patient.emergency_contact;
    document.getElementById('editAddress').value = patient.address;

    var modal = new bootstrap.Modal(document.getElementById('editPatientModal'));
    modal.show();
}

document.addEventListener('DOMContentLoaded', function()
{
    var admitSelect = document.getElementById('admitSelect');
    if(admitSelect){
        admitSelect.addEventListener('change', function()
        {
            var option = this.options[this.selectedIndex];
            var patientId = option.getAttribute('data-patient');
            document.getElementById('admitPatId').value = patientId;
        });
    }

    <?php if (!empty($receiptData)): ?>
    var receiptModalEl = document.getElementById('receiptModal');
    if (receiptModalEl) {
        var receiptModal = new bootstrap.Modal(receiptModalEl);
        receiptModal.show();
    }
    <?php endif; ?>
});


function openCheckout(id, name, uid, visit)
{
    document.getElementById('visitId').value = id;
    document.getElementById('patientName').textContent = name;
    document.getElementById('patientUid').textContent = uid;
    document.getElementById('visitNumber').textContent = "Visit #" + visit;

    calculateTotal();
    new bootstrap.Modal(document.getElementById('checkoutModal')).show();
}


function calculateTotal()
{
    let consult = parseFloat(document.getElementById('consultFee').value) || 0;
    let extra = parseFloat(document.getElementById('extraFee').value) || 0;
    document.getElementById('totalAmount').textContent = '₹' + (consult + extra).toFixed(2);
}


function printReceipt()
{
    let receipt = document.getElementById('receipt').innerHTML;
    let page = window.open('', '', 'width=600,height=700');

    page.document.write(`
        <html>
        <head>
            <title>NeuroVault Receipt</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>

        <body class="p-4">

            ${receipt}

            <script>
                window.print();
                window.close();
            <\/script>

        </body>
        </html>
    `);

    page.document.close();
}

const registrationForm = document.getElementById('registrationForm');
if (registrationForm) {

    registrationForm.addEventListener('submit', async function(event) {

        const paymentMode = document.getElementById('paymentMode').value;

        if (paymentMode === 'Cash') {
            return;
        }

        event.preventDefault();

        if (!registrationForm.reportValidity()) {
            return;
        }

        const button = registrationForm.querySelector('button[type="submit"]');

        button.disabled = true;

        try {

            const formData = new FormData(registrationForm);

            const response = await fetch('razorpay_payment.php', {
                method: 'POST',
                body: formData
            });

            const order = await response.json();

            if (!response.ok || !order.success) {
                throw new Error(order.message || 'Unable to create Razorpay order.');
            }

            const options = {

                key: order.key_id,
                amount: order.amount,
                currency: 'INR',

                name: 'NeuroVault',
                description: 'Patient Registration Payment',

                order_id: order.order_id,

                handler: async function(paymentResponse) {

                    try {

                        const verifyData = new FormData(registrationForm);

                        verifyData.append(
                            'razorpay_order_id',
                            paymentResponse.razorpay_order_id
                        );

                        verifyData.append(
                            'razorpay_payment_id',
                            paymentResponse.razorpay_payment_id
                        );

                        verifyData.append(
                            'razorpay_signature',
                            paymentResponse.razorpay_signature
                        );

                        const result = await fetch('payment_verification.php', {
                            method: 'POST',
                            body: verifyData
                        });

                        const verified = await result.json();

                        if (!result.ok || !verified.success) {
                            throw new Error(
                                verified.message || 'Payment verification failed.'
                            );
                        }

                        
                        window.location.href =
                            'receptionist_dashboard.php?success=1&receipt=' +
                            encodeURIComponent(verified.receipt);

                    } catch (error) {

                        alert(error.message);
                        button.disabled = false;

                    }
                },

              
                modal: {
                    ondismiss: function() {
                        button.disabled = false;
                    }
                },

                theme: {
                    color: '#0d6efd'
                }
            };

          
            const razorpay = new Razorpay(options);

            razorpay.on('payment.failed', function(response) {

                alert(
                    response.error.description ||
                    'Payment failed. Please try again.'
                );

                button.disabled = false;

            });

            razorpay.open();

        } catch (error) {

            alert(error.message);
            button.disabled = false;

        }

    });

}
<?php if ($receiptData): ?>

document.addEventListener("DOMContentLoaded", function() {

    new bootstrap.Modal(
        document.getElementById('receiptModal')
    ).show();

});

<?php endif; ?>

</script>

</body>
</html>
  </script>
</body>
</html>
