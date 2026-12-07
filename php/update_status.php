<?php
// Accept / Decline / Done / Cancel - buttons on the Business Dashboard (owner.php)
require "config.php";
requireRole(["owner"]);

$id     = (int)($_POST["appointment_id"] ?? 0);
$status = $_POST["status"] ?? "";

// only these values are allowed in the database
if (!in_array($status, ["accepted", "declined", "done", "cancelled"]))
   go("../owner.php");

$business = ownerBusiness($db);
if (!$business)
   go("../owner.php");

// business_id = ? makes sure owners can only change THEIR OWN appointments
$stmt = $db->prepare("UPDATE appointments SET status = ?
                      WHERE appointment_id = ? AND business_id = ?");
$stmt->bind_param("sii", $status, $id, $business["business_id"]);
$stmt->execute();

go("../owner.php");
?>
