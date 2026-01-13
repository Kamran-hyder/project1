<?php

$db_user = "root";
$db_host = "localhost";


$conn = mysqli_connect($db_host, $db_user);
if ($conn == true){
    echo "<script>alert('db connection successfully')</script>";
}
else{
    echo "<script>alert('db connection not successfully')</script>"; 
}

$db = mysqli_select_db($conn, "org");



?>