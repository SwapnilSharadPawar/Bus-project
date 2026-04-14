<?php
error_reporting('E_ALL');
session_start();
set_time_limit(0);
ob_start();
date_default_timezone_set('Asia/Kolkata'); 
$servername = "localhost";
$username = "root";
$password = "";
// $servername = "localhost";
//  $username = "wjjvwdjx_smarttech";
//  $password = "smarttech@21918182";
// Create connection
$con = mysqli_connect($servername, $username, $password);
// Check connection
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}
mysqli_select_db($con,'wjjvwdjx_buspassprojectdb');
// echo "Connected successfully";
?>