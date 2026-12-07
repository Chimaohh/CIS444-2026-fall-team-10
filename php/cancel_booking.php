<?php
// Cancel - a customer cancels one of their own bookings (my_bookings.php)
require "config.php";
requireRole(["customer"]);

$id = (int)($_POST["appointment_id"] ?? 0);

// customer_id = ? makes sure customers can only cancel THEIR OWN bookings
$stmt = $db->prepare("UPDATE appointments SET status = 'cancelled'
                      WHERE appointment_id = ? AND customer_id = ?
                      AND status IN ('pending', 'accepted')");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();

go("../my_bookings.php");
?>
