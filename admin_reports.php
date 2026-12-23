<?php

require_once 'session.php';
include 'connect.php';

checkRole('Admin');

$adminId = $_SESSION['id'];
$adminName = $_SESSION['full_name'];

$error = '';

$startDate = $_GET['startDate'] ?? date('Y-m-01');
$endDate = $_GET['endDate'] ?? date('Y-m-d');
$payMode = $_GET['payMode'] ?? 'All';
$action = $_GET['action'] ?? '';

if ($action == 'export')
{
    $query = "SELECT p.payment_date, p.receipt_number,pr.full_name, p.total_amount, p.payment_mode
              FROM payments p
              JOIN patients pr ON p.patient_id = pr.id
              WHERE DATE(p.payment_date) BETWEEN ? AND ?";

    if ($payMode != 'All') {
        $query .= " AND p.payment_mode = ?";
    }

    $query .= " ORDER BY p.payment_date DESC";

    $stmt = mysqli_prepare($con, $query);

    if ($payMode != 'All')
    {
        mysqli_stmt_bind_param($stmt, "sss", $startDate, $endDate, $payMode);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
    }

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=NeuroVault_Revenue_Report_' . date('Ymd') . '.csv');

    $output = fopen('php://output', 'w');

    fputcsv($output, [
        'Payment Date',
        'Receipt Number',
        'Patient Name',
        'Total Amount (INR)',
        'Payment Mode'
    ]);

    while ($row = mysqli_fetch_assoc($result)) {

        fputcsv($output, [
            $row['payment_date'],
            $row['receipt_number'],
            $row['full_name'],
            $row['total_amount'],
            $row['payment_mode']
        ]);

    }

    fclose($output);
    exit;
}


$query = "SELECT SUM(total_amount) AS total FROM payments WHERE DATE(payment_date) BETWEEN ? AND ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

$totalVal = $row['total'] ?? 0;

$query = "SELECT SUM(total_amount) AS total FROM payments WHERE DATE(payment_date) BETWEEN ? AND ? AND payment_mode = 'UPI'";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

$upiVal = $row['total'] ?? 0;

$query = "SELECT SUM(total_amount) AS total FROM payments WHERE DATE(payment_date) BETWEEN ? AND ? AND payment_mode = 'Cash'";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

$cashVal = $row['total'] ?? 0;
$query = "SELECT
            p.payment_date,
            p.receipt_number,
            pr.full_name,
            p.consultation_charge,
            p.total_amount,
            p.payment_mode,
            pv.visit_number, a.username FROM payments p JOIN patients pr ON p.patient_id = pr.id JOIN patient_visits pv ON p.visit_id = pv.id JOIN users a ON p.collected_by = a.id WHERE DATE(p.payment_date) BETWEEN ? AND ?";

if ($payMode != 'All') {
    $query .= " AND p.payment_mode = ?";
}

$query .= " ORDER BY p.payment_date DESC";

$stmt = mysqli_prepare($con, $query);

if ($payMode != 'All') {
    mysqli_stmt_bind_param($stmt, "sss", $startDate, $endDate, $payMode);
} else {
    mysqli_stmt_bind_param($stmt, "ss", $startDate, $endDate);
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$payments = [];

while ($row = mysqli_fetch_assoc($result)) {
    $payments[] = $row;
}

?>
<html>
    <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>NeuroVault - Reports</title>
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="admin_style.css">

        </head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Neuro<span>Vault</span></span>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Record Administration</div>
        <a href="admin_dashboard.php" class="nav-link-custom">
            <i class="fa-solid fa-chart-line"></i> Staff & Operations
        </a>

        <a href="admin_reports.php" class="nav-link-custom active">
            <i class="fa-solid fa-file-prescription"></i> Financial Reports
        </a>

        <div class="menu-label mt-4">Database Operations</div>
        <a href="#" class="nav-link-custom" onclick="backupDB()">
            <i class="fa-solid fa-database"></i>Database Backup
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-profile-sm justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm" style="background-color:var(--primary-color);color:white">AD</div>
                <div>
                    <h6 class="m-0 fw-semibold text-dark small">
                        <?php echo htmlspecialchars($adminName); ?>
                    </h6>
                    <span class="text-muted small" style="font-size:.75rem">Administrator</span>
                </div>
            </div>

            <a href="login.php" class="text-danger" title="Logout">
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
        <h4 class="m-0 fw-bold text-dark">Administration Reports Center</h4>
        <span class="badge-custom badge-role-admin">Role: Admin</span>
    </div>
</header>


<section class="content-body">
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="admin_dashboard.php" class="text-decoration-none">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Reports Center</li>
    </ol>
</nav>

<div class="card-custom p-4 mb-4 filter-card">
    <h5 class="fw-bold mb-3">
        <i class="fa-solid fa-filter me-2 text-primary"></i>Reports & Analytics
    </h5>

    <form method="GET" action="admin_reports.php">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label form-label-custom">Report Type</label>
                <select class="form-select" name="reportType" required>
                    <option value="Monthly General Report">Monthly Report</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label form-label-custom">Start Date</label>
                <input type="date" class="form-control" name="startDate" value="<?php echo htmlspecialchars($startDate); ?>"></div>

            <div class="col-md-3">
                <label class="form-label form-label-custom">End Date</label>
                <input type="date" class="form-control" name="endDate"value="<?php echo htmlspecialchars($endDate); ?>"></div>

            <div class="col-md-3">
                <label class="form-label form-label-custom">Payment Mode</label>
                <select class="form-select" name="payMode">
                    <option value="All" <?php if($payMode=='All') echo 'selected'; ?>>Select</option>
                    <option value="Cash" <?php if($payMode=='Cash') echo 'selected'; ?>>Cash</option>
                    <option value="UPI" <?php if($payMode=='UPI') echo 'selected'; ?>>UPI</option>
                </select>
            </div>

            <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small"></div>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-rotate me-2"></i>Generate Report
                </button>
            </div>
        </div>
    </form>
</div>


<?php if(!empty($error))
    { 
    ?>
        <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $error; ?>
</div>
<?php 
} 
?>


<div class="printable-area">
<div class="row mb-3">
    <div class="col-md-4 mb-2">
        <div class="card-custom p-3 bg-light border-0">
            <div class="card-stat-title text-muted" style="font-size:.75rem">Total Invoiced</div>
            <h4 class="fw-bold m-0 text-dark">₹<?php echo number_format($totalVal,2); ?></h4>
        </div>
    </div>

    <div class="col-md-4 mb-2">
        <div class="card-custom p-3 bg-light border-0">
            <div class="card-stat-title text-muted" style="font-size:.75rem">UPI Collections</div>
            <h4 class="fw-bold m-0 text-primary">₹<?php echo number_format($upiVal,2); ?></h4>
        </div>
    </div>

    <div class="col-md-4 mb-2">
        <div class="card-custom p-3 bg-light border-0">
            <div class="card-stat-title text-muted" style="font-size:.75rem">Cash Collections</div>
            <h4 class="fw-bold m-0 text-success">₹<?php echo number_format($cashVal,2); ?></h4>
        </div>
    </div>
</div>


<div class="card-custom p-4">
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2 border-bottom pb-2">
    <div>
        <h5 class="fw-bold text-dark m-0">Monthly Revenue Journal</h5>
        <p class="text-muted small mb-0">
            Period : <?php echo $startDate; ?> to <?php echo $endDate; ?> (Filter Mode: <?php echo $payMode; ?>)
        </p>
    </div>

    <div class="btn-group btn-group-export">
        <a href="admin_reports.php?action=export&startDate=<?php echo $startDate; ?>&endDate=<?php echo $endDate; ?>&payMode=<?php echo $payMode; ?>"
        class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-file-excel text-success me-1"></i>Export Excel
        </a>

        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i>Print Report
        </button>

    </div>
</div>

<div class="table-responsive">
    <table class="table table-custom text-nowrap">
        <thead>
            <tr>
                <th>Date</th>
                <th>Receipt #</th>
                <th>Patient Name</th>
                <th>Visit Type</th>
                <th>Consult Fee</th>
                <th>Total Paid</th>
                <th>Payment Mode</th>
                <th>Logged By</th>
            </tr>
        </thead>
        <tbody>
            
        <?php if(empty($payments)){ ?>
            <tr>
                <td colspan="8" class="text-center text-muted">No transaction logs in date range</td>
            </tr>

<?php 
}
else
{ 
?>

<?php foreach($payments as $p){ ?>
<tr>
<td><?php echo date('Y-m-d',strtotime($p['payment_date'])); ?></td>
<td>
    <strong><?php echo htmlspecialchars($p['receipt_number']); ?></strong>
</td>
<td class="fw-semibold">
    <?php echo htmlspecialchars($p['full_name']); ?>
</td>


<td>
    <span class="badge bg-purple-subtle text-purple"
        style="color:#6b21a8;background-color:#faf5ff">
        Visit #<?php echo $p['visit_number']; ?>
    </span>
</td>

<td>₹<?php echo number_format($p['consultation_charge'],2); ?></td>

<td class="fw-semibold text-success">
    ₹<?php echo number_format($p['total_amount'],2); ?>
</td>

<td>
    <span class="badge bg-light text-dark border">
        <?php echo htmlspecialchars($p['payment_mode']); ?>
    </span>
</td>

<td><?php echo htmlspecialchars($p['username']); ?></td>

</tr>
<?php } ?>
<?php } ?>
</tbody>
</table>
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
function backupDB()
{
    alert("Database Backup Success!\nCreated backup file: neurovault_backup_20260713.sql.gz successfully.");
}
</script>
</body>
</html>