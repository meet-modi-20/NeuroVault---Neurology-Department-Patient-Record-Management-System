<html>
    <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>NeuroVault Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="login_style.css">
</head>
    <body>
        <div class="container-fluid">
            <div class="row h-100">
                <div class="col-lg-6 left-panel">
                    <div class="left-content">
                <h1>
                    <i class="fa-solid fa-shield-halved"></i>NeuroVault
                </h1>

        <h2 align="center">Login</h2>
    </div>
</div>

            <div class="col-lg-6 right-panel">
                <div class="login-card">
                    <div class="logo">
                        <i class="fa-solid fa-brain"></i>
                            <h2>NeuroVault Portal</h2>
                                <p>Sign in to continue</p>
                    </div>
            
                <form method="POST" onsubmit="validateLogin()">
                    <div class="mb-3">
                        <b><label class="form-label">Email Address</label></b>
                            <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" required>
                        </div>

                        
            <div class="mb-3"></div>
        <div class="mb-4">
            <b><label class="form-label">Password</label></b>
                <input type="password" class="form-control" name="password" id="pass" placeholder="Enter Password" required>
            </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                            <a href="forgot_password.php" class="small text-primary text-decoration-none fw-semibold">
                                <i class="fa-solid fa-key me-1"></i>Forgot Password
                            </a>
                        </div>

                        <button class="btn btn-primary w-100 btn-login" name="login">
                            <i class="fa-solid fa-right-to-bracket"></i> Sign in
                        </button>

                        <div style="text-align: center; margin-top: 25px;">
                            <a href="index.php" style="color: #64748b; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">&#8592; 
                            Back to Homepage
                            </a>
                            </div>
    </form>
    </div>
</div>
</div>
</div>

</body>
</html>

<?php 
    
        session_start();
        include 'connect.php';

        if(isset($_SESSION['id']))
        {
            if($_SESSION['role']=="Admin")
                {
                    header("Location: admin_dashboard.php");
                }
            elseif($_SESSION['role'] == "Doctor")
                {
                    header("Location: doctor_dashboard.php");
                }
            elseif($_SESSION['role'] == "Assistant Doctor")
                {
                    header("Location: assistant_doctor_dashboard.php");
                }
            elseif($_SESSION['role'] == "Receptionist")
                {
                    header("Location: receptionist_dashboard.php");
                }
                exit();
        }
        $error = "";

        if(isset($_POST['login']))
        {
            $email = $_POST['email'];
            $pass = $_POST['password'];

            if($email == "" && $pass == "")
            {
                $error = "Please Enter Email And Password";
            }
            else
            {
                $query = "SELECT id, password_hash, full_name, email, role from users where email = ? AND is_active = 1";
                $stmt = mysqli_prepare($con , $query);
                mysqli_stmt_bind_param($stmt , "s" , $email);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_assoc($result); 

                if($user && password_verify($pass , $user['password_hash']))
                {

                    $_SESSION['id'] = $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                
                    if($user['role'] == "Admin")
                        {
                            header("Location: admin_dashboard.php");
                        }
                    else if($user['role'] == "Doctor")
                        {
                            header("Location: doctor_dashboard.php");
                        }
                    else if($user['role'] == "Assistant Doctor")
                        {
                            header("Location: assistant_doctor_dashboard.php");
                        }
                    else if($user['role'] == "Receptionist")
                        {
                            header("Location: receptionist_dashboard.php");
                        }
                        exit();
                }
                else
                {
                    $error = "Invalid Credentials ! ";
                }
            }   
        } 
?>
<script>

function validateLogin()
{
    var pass = document.getElementById('pass').value.trim();
    var email = document.getElementById('email').value;

    if(pass === "" || email === "")
    {
        alert($error);
        return false;
    }
    return true;
}
    <?php
    
    if(!empty($error))
    { 
    ?>
        alert(<?php echo json_encode($error); ?>);
        <?php
    } 
    ?>
</script>
