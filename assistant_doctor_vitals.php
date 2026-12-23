<?php

require 'session.php';
include 'connect.php';

checkRole("Assistant Doctor");

$assistantId = $_SESSION['id'];
$assistantName = $_SESSION['full_name'];

$error = "";
$success = "";
$visitId = (int)($_GET['visit_id'] ?? $_POST['visit_id'] ?? 0);

if($visitId <= 0)
{
    header("Location: assistant_doctor_dashboard.php");
    exit();
}


$query = "SELECT pv.id AS visit_id, pv.visit_number, p.id AS patient_id, p.patient_uid, p.full_name, p.gender, p.age, p.dob,
            p.blood_group FROM patient_visits pv JOIN patients p ON pv.patient_id = p.id WHERE pv.id = ? AND pv.status = 'Registered'";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $visitId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$visit = mysqli_fetch_assoc($result);

if(!$visit)
{
    die("Error: Active visit record not found or vitals already logged.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $bp = $_POST['bp'];
    $hr = $_POST['heart_rate'];
    $temp = $_POST['temp'];
    $weight = $_POST['weight'];
    $complaints = $_POST['complaints'];
    $observations = $_POST['observations'];

    if($bp == "" || $hr <= 0 || $temp <= 0 || $complaints == "" || $observations == "")
    {
        $error = "Please fill all required vitals, symptoms and observations.";
    }
    else
    {
        mysqli_begin_transaction($con);
        try
        {
            $query = "INSERT INTO patient_vitals (visit_id, bp, heart_rate, temperature, weight, primary_complaints, nursing_observations, logged_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt,"isiddssi",$visitId,$bp,$hr,$temp,$weight,$complaints,$observations,$assistantId);
            if (!mysqli_stmt_execute($stmt))
            {
                throw new Exception(mysqli_error($con));
            }
            $query = "UPDATE patient_visits SET status = 'Vitals Recorded' WHERE id = ?";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "i", $visitId);

            if(!mysqli_stmt_execute($stmt))
            {
                throw new Exception(mysqli_error($con));
            }
            $success = "Vitals Observation Recorded!";

            mysqli_commit($con);
            logActivity($assistantId,"Record Vitals","Recorded vitals for visit ID: $visitId (Patient UID: {$visit['patient_uid']}).");
            header("Location: assistant_doctor_dashboard.php");
            exit();

        }
        catch(Exception $e)
        {
            mysqli_rollback($con);
            $error = "Error saving vitals details: " . $e->getMessage();
        }
    }
}
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NeuroVault - Vitals & Observations</title>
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
    <div class="menu-label">Assistant Doctor Desk</div>
    <a href="assistant_doctor_dashboard.php" class="nav-link-custom active">
        <i class="fa-solid fa-heart-pulse"></i> Vitals Queue
    </a>
    </div>

    <div class="sidebar-footer">
    <div class="user-profile-sm justify-content-between">
        <div class="d-flex align-items-center gap-2">
        <div class="user-avatar-sm">AD</div>
        <div>
            <h6 class="m-0 fw-semibold text-dark small"><?php echo htmlspecialchars($assistantName); ?></h6>
            <span class="text-muted small" style="font-size: 0.75rem;">Assistant Doctor</span>
        </div>
        </div>
        <a href="logout.php" class="text-danger" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
    </div>
    </div>
</aside>

<main class="main-wrapper">
    <header class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <a href="assistant_doctor_dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Back</a>
        <h4 class="m-0 fw-bold text-dark">Patient Vitals & Observations</h4>
        <span class="badge badge-custom badge-role-patient">Role: Assistant Doctor</span>
    </div>
    </header>

    <section class="content-body">
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-5">
        <div class="card-custom p-4">
            <h5 class="fw-bold mb-3 text-primary border-bottom pb-2"><i class="fa-solid fa-id-card me-2"></i>Patient Summary</h5>
            <div class="row g-3">
            <div class="col-12">
                <span class="text-muted small d-block">Full Name</span>
                <strong><?php echo htmlspecialchars($visit['full_name']); ?></strong>
            </div>
            <div class="col-6">
                <span class="text-muted small d-block">Patient UID</span>
                <strong class="text-primary"><?php echo htmlspecialchars($visit['patient_uid']); ?></strong>
            </div>
            <div class="col-6">
                <span class="text-muted small d-block">Visit Number</span>
                <strong>Visit #<?php echo $visit['visit_number']; ?></strong>
            </div>
            <div class="col-6">
                <span class="text-muted small d-block">Age / Gender</span>
                <strong><?php echo $visit['age']; ?> Years / <?php echo $visit['gender']; ?></strong>
            </div>
            <div class="col-6">
                <span class="text-muted small d-block">Blood Group</span>
                <strong><?php echo $visit['blood_group'] ? $visit['blood_group'] : 'n/a'; ?></strong>
            </div>
            </div>
        </div>
        </div>

        <div class="col-lg-7">
        <div class="card-custom p-4">
            <h5 class="fw-bold mb-4 text-primary border-bottom pb-2"><i class="fa-solid fa-heart-pulse me-2"></i>Clinical Patient Vitals Entry</h5>
            <form method="POST" action="assistant_doctor_vitals.php?visit_id=<?php echo $visitId; ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="bp" class="form-label form-label-custom">Blood Pressure<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="bp" name="bp" required>
                </div>
                <div class="col-md-6">
                    <label for="heart_rate" class="form-label form-label-custom">Pulse / Heart Rate<span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="heart_rate" name="heart_rate" required>
                </div>
                <div class="col-md-6">
                    <label for="temp" class="form-label form-label-custom">Temperature<span class="text-danger">*</span></label>
                    <input type="number" step="0.1" class="form-control" id="temp" name="temp" required>
                </div>
                <div class="col-md-6">
                    <label for="weight" class="form-label form-label-custom">Weight (kg)</label>
                    <input type="number" step="0.1" class="form-control" id="weight" name="weight">
                </div>
                <div class="col-md-12">
                    <label for="complaints" class="form-label form-label-custom">Primary Complaints / Symptoms <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="complaints" name="complaints" rows="2" required></textarea>
                </div>
                <div class="col-md-12">
                    <label for="observations" class="form-label form-label-custom">Clinical Observations Notes <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="observations" name="observations" rows="3" required></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-4 py-2.5 fw-bold">Save Observation & Route to Doctor</button>
            </form>
        </div>
        </div>
    </div>
    </section>
</main>

<script>
    function toggleSidebar()
    {
        document.querySelector('.sidebar').classList.toggle('show');
    }
</script>
</body>
</html>