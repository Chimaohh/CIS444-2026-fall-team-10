<?php
// Set Up Your Business - a new owner creates their business (owner.php)
require "config.php";
requireRole(["owner"]);

$name     = trim($_POST["name"] ?? "");
$category = trim($_POST["category"] ?? "");
$address  = trim($_POST["address"] ?? "");

// one business per owner, and every field is required
if (ownerBusiness($db) || $name == "" || $category == "" || $address == "")
   go("../owner.php");

// new businesses start as 'pending' until an admin approves them
$stmt = $db->prepare("INSERT INTO businesses (owner_id, name, category, address)
                      VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $_SESSION["user_id"], $name, $category, $address);
$stmt->execute();

go("../owner.php");
?>
