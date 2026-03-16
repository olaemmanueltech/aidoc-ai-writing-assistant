<?php
$servername = "localhost";
$username = "mybizcms_hospital";
$password = "mybizcms_hospital";
$dbname = "mybizcms_hospital";
$urlroot = "https://mybizcms.com/demos/venture_empty";
$connect = mysqli_connect($servername,$username,$password,$dbname);
if (!$connect) { 
 die("Connection failed: " . mysqli_connect_error());
}
?>