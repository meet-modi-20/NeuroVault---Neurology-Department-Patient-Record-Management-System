<?php

    require 'session.php';

    include 'connect.php';

    checkRole("Assistant Doctor");
    $assistant_doc_id = $_SESSION['id'];
    $assistant_doc_name = $_SESSION['full_name'];

    $error = "";
    $success = "";

    $query = "SELECT pv.id as visit_id, pv.visit_date, pv.visit_number, p.patient_uid, p.full_name, p.gender, p.age, p.mobile_number 
                FROM patient_visits pv 
                JOIN patients p ON pv.patient_id = p.id 
                WHERE pv.status = 'Registered' 
                ORDER BY pv.visit_date ASC";

    $result = mysqli_query($con,$query);

    $vitals = [];
    if($result)
    {
        $vitals = mysqli_fetch_all($result,MYSQLI_ASSOC);
    }
    else
    {
        $error = "Unable to Load Patients";
    }
    $count = count($vitals);
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>NeuroVault - Assistant Doctor Desk</title>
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
            <h6 class="m-0 fw-semibold text-dark small"><?php echo htmlspecialchars($assistant_doc_name); ?></h6>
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
        <button class="btn btn-outline-secondary btn-sm btn-mobile-toggle" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
        </button>
        <h4 class="m-0 fw-bold text-dark">Patient Vitals Queue</h4>
    <span class="badge badge-custom badge-role-patient" style="background-color: var(--primary-light); color: var(--primary-color);">Role: Assistant Doctor</span>
</div>
    </header>

    <section class="content-body">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success" role="alert"><i class="fa-solid fa-circle-check me-2"></i>Vitals recorded and patient routed to neurologist queue.</div>
    <?php endif; ?>

    <div class="card-custom">
        <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-stethoscope me-2 text-primary"></i>Patients Waiting For Vitals Check</h5>
        <span class="badge bg-light text-dark border">Waiting: <strong><?php echo $count; ?></strong></span>
        </div>
        <div class="table-responsive">
        <table class="table table-custom">
            <thead>
            <tr>
                <th>Patient UID</th>
                <th>Name</th>
                <th>Age/Gender</th>
                <th>Mobile Number</th>
                <th>Visit Sequence</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($vitals)): ?>
                <tr>
                <td colspan="6" class="text-center py-4 text-muted">No patients waiting</td>
                </tr>
            <?php else: ?>
                <?php foreach ($vitals as $vq): ?>
                <tr>
                    <td><strong class="text-primary"><?php echo htmlspecialchars($vq['patient_uid']); ?></strong></td>
                    <td class="fw-semibold"><?php echo htmlspecialchars($vq['full_name']); ?></td>
                    <td><?php echo $vq['age']; ?> Years / <?php echo htmlspecialchars($vq['gender']); ?></td>
                    <td><?php echo htmlspecialchars($vq['mobile_number']); ?></td>
                    <td>Visit #<?php echo $vq['visit_number']; ?></td>
                    <td class="text-end">
                    <a href="assistant_doctor_vitals.php?visit_id=<?php echo $vq['visit_id']; ?>" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-heart-pulse me-1"></i> Log Vitals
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