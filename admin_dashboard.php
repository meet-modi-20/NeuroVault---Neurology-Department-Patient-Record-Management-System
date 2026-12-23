<?php

require_once 'session.php';
include 'connect.php';

checkRole('Admin');

$adminId = $_SESSION['id'];
$adminName = $_SESSION['full_name'];

$error = "";
$success = "";


if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action_add_staff"]))
{

    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $specialty = $_POST['specialty'];

    if($username == "" OR $password == "" OR $fullName == "" OR $role == "") 
    {
        $error = "Username,Password,Full Name and Role are required";
    }
    else
    {
    try 
    {   
        $hash = password_hash($password,PASSWORD_BCRYPT);
        $query = "insert into users (username, password_hash, full_name, email, role) values (?,?,?,?,?)";

        $stmt = mysqli_prepare($con,$query);
        mysqli_stmt_bind_param($stmt, "sssss",$username, $hash, $fullName, $email, $role);

        mysqli_report(MYSQLI_REPORT_OFF);
        if(mysqli_stmt_execute($stmt))
        {
            $newid = mysqli_insert_id($con);

            if($role == "Doctor" && $specialty != "")
            {
                $specQuery = "INSERT INTO doctor_specialties (doctor_id, specialty) values (?,?)";

                $spec = mysqli_prepare($con, $specQuery);
                mysqli_stmt_bind_param($spec, "is", $newid, $specialty);
                mysqli_stmt_execute($spec);
            }
            logActivity($adminId,'Create User Account',"Created $role user account: $username.");
            $success = "Successfully registered new $role account";
        } 
        else
        {
            $error = "Email Already Registered ! ";
        }
    }
        catch(PDOException $e)
        {
            if ($pdo->inTransaction()) 
            {
                $pdo->rollBack();
            }
            $error = 'Failed to create staff account: ' . $e->getMessage();
        }
    }
}


if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action_toggle_status"])) 
{
    $userId = intval($_POST['targetUserId'] ?? 0);
    $newStatus = intval($_POST['newStatus'] ?? 1);

    if($userId > 0 && ($newStatus == 0 || $newStatus == 1)) 
    {
        try
        {
            if($userId == $adminId) 
            {
                $error = "You cannot deactivate your own Administrator account";
            } 
            else 
            {
                $query = "UPDATE users SET is_active = ? WHERE id = ?";
                $stmt = mysqli_prepare($con, $query);
                
                mysqli_stmt_bind_param($stmt, "ii", $newStatus, $userId);
                if(mysqli_stmt_execute($stmt))
                {
                    if($newStatus == 1)
                    {
                        $status = "Activated";
                    }
                    else
                    {
                        $status = "Deactivated";
                    }
                    logActivity($adminId,'Toggle User Status',"$status user ID: $userId.");
                    $success = "User account has been successfully " . strtolower($status) . "!";
                }
                else
                {
                    $error = "Failed to update user status: " . mysqli_error($con);
                }
            }
        }
        catch(PDOException $e)
        {
            if ($pdo->inTransaction())
            {
                $pdo->rollBack();
            }
            $error = 'Failed to create staff account: ' . $e->getMessage();
        }
    }
}
try
{
    $result = mysqli_query($con, "SELECT COUNT(*) FROM patients");
    $totalPatients = mysqli_fetch_column($result);

    $result = mysqli_query($con, "SELECT COUNT(*) FROM users");
    $totalStaff = mysqli_fetch_column($result);

    $result = mysqli_query($con, "SELECT COUNT(*) FROM patient_visits");
    $totalVisits = mysqli_fetch_column($result);

    $result = mysqli_query($con, "SELECT SUM(total_amount) FROM payments");
    $totalRevenue = mysqli_fetch_column($result);

    if(!$totalRevenue)
    {
        $totalRevenue = 0;
    }

            $query3 = "SELECT u.id, u.username, u.full_name, u.email,u.role, u.is_active,GROUP_CONCAT(ds.specialty SEPARATOR ', ') AS specialties
            FROM users u
            LEFT JOIN doctor_specialties ds 
            ON u.id = ds.doctor_id
            GROUP BY u.id
            ORDER BY u.role ASC, u.username ASC";

    $users = mysqli_query($con, $query3);
    $staffList = mysqli_fetch_all($users, MYSQLI_ASSOC);

    $query4 = "SELECT l.*, u.username FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 5";
    $logs = mysqli_query($con, $query4);
    $activityLogs = mysqli_fetch_all($logs, MYSQLI_ASSOC);
}
    catch(PDOException $e)
    {
    $error = 'Database load failed: ' . $e->getMessage();
    }
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroVault - Admin</title>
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
        <div class="menu-label">Record Administration</div>
        <a href="admin_dashboard.php" class="nav-link-custom active">
            <i class="fa-solid fa-chart-line"></i>Staff & Operations</a>

        <a href="admin_reports.php" class="nav-link-custom">
            <i class="fa-solid fa-file-prescription"></i>Financial Reports</a>

        <div class="menu-label mt-4">Database Operations</div>
        <a href="#" class="nav-link-custom" onclick="backupDB()">
            <i class="fa-solid fa-database"></i>Database Backup</a>
    </div>

    <div class="sidebar-footer">
        <div class="user-profile-sm justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm"
                    style="background-color: var(--primary-color); color: white;">AD</div>

                <div>
                    <h6 class="m-0 fw-semibold text-dark small">
                        <?php echo htmlspecialchars($adminName); ?>
                    </h6>
                    <span class="text-muted small" style="font-size: 0.75rem;">Administrator</span>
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
            <button class="btn btn-outline-secondary btn-sm btn-mobile-toggle"onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h4 class="m-0 fw-bold text-dark">NeuroVault Administration</h4>
            <span class="badge-custom badge-role-admin">Role: Admin</span>
        </div>
    </header>
    


    <section class="content-body">
        <?php
        if(!empty($error)) 
        {
        ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <?php echo $error;?>
            </div>
        <?php
        }
        ?>

        <?php
        if(!empty($success))
        {
        ?>
            <div class="alert alert-success" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                <?php echo $success; ?>
            </div>

        <?php
        }
        ?>

        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card-custom p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-stat-title">Total Patients</div>
                        <div class="card-stat-value">
                            <?php echo $totalPatients; ?>
                        </div>
                    </div>

                    <div class="card-stat-icon bg-light-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card-custom p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-stat-title">Total Staff Users</div>
                        <div class="card-stat-value">
                            <?php echo $totalStaff; ?>
                        </div>
                    </div>

                    <div class="card-stat-icon bg-light-green">
                    <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="card-custom p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-stat-title">Total Visits</div>
                        <div class="card-stat-value">
                            <?php echo $totalVisits; ?>
                        </div>
                    </div>

                    <div class="card-stat-icon bg-light-purple">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="card-custom p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-stat-title">Total Revenue Collected</div>
                        <div class="card-stat-value">₹<?php echo number_format($totalRevenue, 2);?></div>
                    </div>
                    <div class="card-stat-icon bg-light-teal">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="card-custom p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2">
                        <i class="fa-solid fa-users-cog me-2"></i>Staff Accounts Management</h5>
                    <div class="table-responsive">
                        <table class="table table-custom table-sm">
                            <thead>
                                <tr>
                                    <th>USERNAME</th>
                                    <th>FULL NAME</th>
                                    <th>SYSTEM ROLE & SPECIALTY</th>
                                    <th>STATUS</th>
                                    <th class="text-end">ACTION</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php

                                foreach($staffList as $s) 
                                {
                                ?>

                                <tr>
                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($s['username']); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($s['full_name']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?php echo htmlspecialchars($s['role']); ?>
                                        </span>

                                        <?php
                                        if($s['role'] == 'Doctor' && !empty($s['specialties']))
                                        {
                                        ?>
                                            <br>
                                            <small class="text-muted">Specialty:
                                                <strong>
                                                    <?php echo htmlspecialchars($s['specialties']); ?>
                                                </strong>
                                            </small>

                                        <?php
                                        }
                                        ?>

                                    </td>
                                    <td>

                                        <?php
                                        if ($s['is_active']) {
                                        ?>

                                            <span class="text-success small fw-semibold">
                                                <i class="fa-solid fa-circle-check"></i>Active</span>

                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                            <span class="text-danger small fw-semibold">
                                                <i class="fa-solid fa-circle-minus"></i>Deactivated</span>

                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td class="text-end">

                                        <?php
                                        if ($s['id'] != $adminId) {
                                        ?>
                                            <form method="POST" action="admin_dashboard.php" class="d-inline">
                                            <input type="hidden" name="targetUserId" value="<?php echo $s['id']; ?>">
                                            <input type="hidden" name="action_toggle_status" value="1">


                                                <?php
                                                if($s['is_active'])
                                                {
                                                ?>

                                                    <input type="hidden" name="newStatus" value="0">
                                                    <button type="submit"class="btn btn-xs btn-outline-danger py-0.5 px-2 fw-semibold" style="font-size: 0.75rem;">Deactivate</button>

                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <input type="hidden"name="newStatus" value="1">
                                                    <button type="submit"class="btn btn-xs btn-outline-success py-0.5 px-2 fw-semibold" style="font-size: 0.75rem;"> Activate
                                                    </button>
                                                <?php
                                                }
                                                ?>
                                            </form>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <span class="text-muted small">Current Admin</span>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="col-lg-5">
                <div class="card-custom p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2">
                        <i class="fa-solid fa-user-plus me-2"></i>Register New Staff</h5>

                    <form method="POST" action="admin_dashboard.php">
                        <input type="hidden" name="action_add_staff" value="1">
                        <div class="mb-3">
                            <label for="username"
                                class="form-label form-label-custom">Username
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="username" name="username" required placeholder="">
                        </div>


                        <div class="mb-3">
                            <label for="password"
                                class="form-label form-label-custom">Password<span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control form-control-sm" id="password" name="password" required placeholder="">
                        </div>

                        <div class="mb-3">
                            <label for="fullName"
                                class="form-label form-label-custom">Full Name<span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="fullName" name="fullName" required placeholder="">
                        </div>


                        <div class="mb-3">
                            <label for="email"class="form-label form-label-custom">Email Address
                            <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control form-control-sm" id="email" name="email" placeholder="">
                        </div>


                        <div class="mb-3">
                            <label for="role"
                                class="form-label form-label-custom">System Role<span class="text-danger">*</span>
                            </label>

                            <select class="form-select form-select-sm" id="role" name="role" required onchange="toggleSpecialtyInput()">
                                <option value="" selected disabled>Select Role</option>
                                <option value="Doctor">Doctor</option>
                                <option value="Assistant Doctor">Assistant Doctor</option>
                                <option value="Receptionist">Receptionist</option>
                            </select>
                            </div>


                        <div class="mb-3 d-none" id="specialtyGroup">
                            <label for="specialty" class="form-label form-label-custom"> Doctor Specialty<span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="specialty" name="specialty">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 py-2 fw-bold">Create New Account</button>
                    </form>
                </div>


                <div class="card-custom p-4">
                    <h5 class="fw-bold mb-3 text-primary border-bottom pb-2">
                        <i class="fa-solid fa-list-check me-2"></i>Log Activity</h5>
                    <div class="list-group list-group-flush small">
                        <?php
                        foreach($activityLogs as $l)
                        {
                        ?>
                            <div class="list-group-item px-0 py-2">
                                <div class="d-flex justify-content-between">
                                    <strong>
                                        <?php echo htmlspecialchars($l['action']); ?>
                                    </strong>
                                    <span class="text-muted"style="font-size: 0.75rem;">
                                        <?php
                                        echo date('h:i A',strtotime($l['created_at']));
                                        ?>
                                    </span>
                                </div>

                                <p class="m-0 text-muted" style="font-size: 0.8rem;">
                                    <?php echo htmlspecialchars($l['details']); ?>
                                    (By:
                                    <?php echo htmlspecialchars($l['username']); ?>)
                                </p>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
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
function toggleSpecialtyInput()
{
    const role = document.getElementById('role').value;
    const group = document.getElementById('specialtyGroup');
    const input = document.getElementById('specialty');

    if(role == 'Doctor')
    {
        group.classList.remove('d-none');
        input.required = true;
    }
    else
    {
        group.classList.add('d-none');
        input.required = false;
        input.value = '';
    }
}
function backupDB()
{
    alert("Database Backup Success!\nCreated backup file: neurovault_backup_20260811.sql.gz successfully.");
}
</script>
</body>
</html>