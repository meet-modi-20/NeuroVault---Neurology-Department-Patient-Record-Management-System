<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php 
            session_start();

            if(!isset($_SESSION['email']))
            {
                header("Location: login.php");
                exit();
            }
    ?>
    <title>Welcome Page</title>
</head>
<body>
    <h2>Welcome Page</h2>
        <p>Welcome <?php echo $_SESSION['email']; ?></p>
        
        <a href="logout.php"><input type="submit" name="logout" value="Logout"></a>
    
</body>
</html>