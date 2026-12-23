<?php 

$host = "localhost";
$user = "root";
$pass = "";
$database = "neurovault1";
$port = "3307";

$con = mysqli_connect($host,$user,$pass,$database,$port);
if(!$con)
{
    echo "Error : ".mysqli_connect_error($con);
}
?>