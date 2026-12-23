<?php

require 'session.php';
include 'connect.php';

checkRole('Doctor');

$docId = $_SESSION['id'];
$docName = $_SESSION['full_name'];

$error = '';
$success = '';
$doctorQueue = [];

$query = "SELECT pv.id as visit_id, pv.visit_date, pv.visit_number, p.id as patient_id, p.patient_uid, p.full_name, p.gender, p.age, vt.primary_complaints 
                            FROM patient_visits pv 
                            JOIN patients p ON pv.patient_id = p.id 
                            JOIN patient_vitals vt ON vt.visit_id = pv.id
                            WHERE pv.status = 'Vitals Recorded' AND pv.doctor_id = ?
                            ORDER BY pv.visit_date ASC";

    $stmt = mysqli_prepare($con,$query);
    
    if($stmt)
    {
            mysqli_stmt_bind_param($stmt,"i",$docId);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if($result)
            {
                $doctorQueue = mysqli_fetch_all($result,MYSQLI_ASSOC);
            }
            else
            {
                $error = "Unable To Load Patient";
            }
            mysqli_stmt_close($stmt);

    }
    else
    {
        $error = "Database Failure : ".mysqli_error($con);
    }
    $count = count($doctorQueue);
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroVault - Doctor Queue</title>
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
        <div class="menu-label">Doctor Desk</div>
        <a href="doctor_dashboard.php" class="nav-link-custom active">
            <i class="fa-solid fa-user-md"></i> Consultation Queue
        </a>
    
        <a href="doctor_patient_history.php" class="nav-link-custom">
        <i class="fa-solid fa-file-invoice-dollar"></i> Patient History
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
            <a href="logout.php" class="text-danger" title="Logout">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>

<main class="main-wrapper">
    <header class="top-navbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm btn-mobile-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h4 class="m-0 fw-bold text-dark">Neurology Consultation Queue</h4>
            <span class="badge badge-custom badge-role-admin" style="background-color: var(--primary-light); color: var(--primary-color);">Role: Doctor</span>
        </div>
    </header>

    <section class="content-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>Consultation Saved !.
            </div>
        <?php endif; ?>

        <div class="card-custom">
            <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-stethoscope me-2 text-primary"></i>Patients Awaiting Queue
                </h5>
                <span class="badge bg-light text-dark border">In Queue: <strong><?php echo $count; ?></strong></span>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Patient UID</th>
                            <th>Name</th>
                            <th>Age / Gender</th>
                            <th>Primary Problem</th>
                            <th>Visits</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($doctorQueue)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No patients waiting in queue.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($doctorQueue as $dq): ?>
                                <tr>
                                    <td>
                                        <strong class="text-primary"><?php echo htmlspecialchars($dq['patient_uid']); ?></strong>
                                    </td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($dq['full_name']); ?></td>
                                    <td><?php echo $dq['age']; ?> Years / <?php echo htmlspecialchars($dq['gender']); ?></td>
                                    <td>
                                        <span class="text-muted small"><?php echo htmlspecialchars(mb_strimwidth($dq['primary_complaints'], 0, 50, '...')); ?></span>
                                    </td>
                                    <td>Visit #<?php echo $dq['visit_number']; ?></td>
                                    <td class="text-end">
                                        <a href="doctor_consult.php?visit_id=<?php echo $dq['visit_id']; ?>" class="btn btn-sm btn-primary">
                                            Start Consultation
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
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