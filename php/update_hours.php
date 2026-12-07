<?php
// Save Hours - gets the form from owner.html
session_start();
require "config.php";

//have to be logged in 
if(!isset($_SESSION["user_id"])){
  header("Location: ../login.html");
  exit;
}
//has to come from the form
if($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: ../owner.html");
  exit;
}


//read form the form
$weekdayOpen = $_POST["weekday_open"] ?? "";
$weekdayClose = $_POST["weekday_close"] ?? "";
$satOpen = $_POST["sat_open"] ?? "";
$satClose = $_POST["sat_close"] ?? "";

//empty box is clodes that day and saved as null
$weekdayOpen = $weekdayOpen === "" ? null : $weekdayOpen; 
$weekdayClose = $weekdayClose === "" ? null : $weekdayClose; 
$satOpen = $satOpen === "" ? null : $satOpen; 
$satClose = $satClose === "" ? null : $satClose; 

//find this owner's business
$stmt = $conn->prepare("SELECT id FROM business WHERE  owner_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt -> execute();
$business = $stmt -> get_result()->fetch_assoc();

if (!$business){
  die("No business found for this account.");
}
$businessId = $business["id"];

//save the hours  
$stmt = $conn->prepare("UPDATE business_hours SET open_time = ?, close_time = ? WHERE business_id ? AND day = ?");

$day = "weekday";
$stmt->bind_param("ssis", $weekdayOpen, $weekdayClose, $businessId, $day);
$stmt->execute();

//go back to the dashboard
header ("Location: ../owner.html?saved=1");
exit;


// Next phase: UPDATE business_hours SET open_time = ..., close_time = ... WHERE business_id = ...
header("Location: ../owner.html");
?>
