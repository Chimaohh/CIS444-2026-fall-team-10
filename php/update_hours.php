<?php
// Save Hours - gets the form from owner.php
require "config.php";
requireRole(["owner"]);

$weekdayOpen  = $_POST["weekday_open"]  ?? "";
$weekdayClose = $_POST["weekday_close"] ?? "";
$satOpen      = $_POST["sat_open"]      ?? "";
$satClose     = $_POST["sat_close"]     ?? "";

$business = ownerBusiness($db);
if (!$business || $weekdayOpen == "" || $weekdayClose == "" || $satOpen == "" || $satClose == "")
   go("../owner.php");

// one row per day: Mon-Fri use the weekday times, Sat its own
$days = [
   "Mon" => [$weekdayOpen, $weekdayClose],
   "Tue" => [$weekdayOpen, $weekdayClose],
   "Wed" => [$weekdayOpen, $weekdayClose],
   "Thu" => [$weekdayOpen, $weekdayClose],
   "Fri" => [$weekdayOpen, $weekdayClose],
   "Sat" => [$satOpen, $satClose]
];

// insert the day, or update it if the business already has that day
$stmt = $db->prepare("INSERT INTO business_hours (business_id, day, open_time, close_time)
                      VALUES (?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE open_time = VALUES(open_time), close_time = VALUES(close_time)");
foreach ($days as $day => $times) {
   $stmt->bind_param("isss", $business["business_id"], $day, $times[0], $times[1]);
   $stmt->execute();
}

go("../owner.php");
?>
