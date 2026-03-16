<?php
    $servername = $_POST['host'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dbname = $_POST['dbname'];
    
    $date = date('Y-m-d');
    $now = date('Y-m-d H:s:i');

// Create connection
    $connect = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
    if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
    }
    //echo "Connected successfully";
