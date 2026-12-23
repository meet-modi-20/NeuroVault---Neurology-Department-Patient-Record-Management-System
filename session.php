<?php 

    session_start();

    function checkLogin()
    {
        if(!isset($_SESSION['id']))
            {
                header("Location: login.php");
                exit();
            }
    }

    function checkRole($role)
    {
        if(!isset($_SESSION['id']))
            {
                header("Location: login.php");
                exit();
            }
        
            if($_SESSION['role'] != $role)
            {
                die("Access Denied!");
            }
    }
    function logActivity($userId, $action, $details)
{
    global $con;

    $query = "INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($con, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iss",
        $userId,
        $action,
        $details
    );

    mysqli_stmt_execute($stmt);
}
?>