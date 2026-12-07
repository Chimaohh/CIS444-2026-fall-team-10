<?php
// Admin buttons: approve / reject a business, suspend / restore a user (admin.php)
require "config.php";
requireRole(["admin"]);

$action = $_POST["action"] ?? "";

if ($action == "approve" || $action == "reject") {
   $status = ($action == "approve") ? "approved" : "rejected";
   $id = (int)($_POST["business_id"] ?? 0);
   $stmt = $db->prepare("UPDATE businesses SET status = ? WHERE business_id = ?");
   $stmt->bind_param("si", $status, $id);
   $stmt->execute();
}

if ($action == "suspend" || $action == "restore") {
   $status = ($action == "suspend") ? "suspended" : "active";
   $id = (int)($_POST["user_id"] ?? 0);
   // role != 'admin' so an admin account can't be suspended
   $stmt = $db->prepare("UPDATE users SET status = ? WHERE user_id = ? AND role != 'admin'");
   $stmt->bind_param("si", $status, $id);
   $stmt->execute();
}

go("../admin.php");
?>
