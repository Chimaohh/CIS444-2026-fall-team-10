<?php

require "config.php"; //db connection / session start


requireRole(["customer"]); // only customers can book appts

// retrieving form data
$customer = $_SESSION["user_id"];
$business = $_POST["business_id"] ?? "";
$service = $_POST["service_id"] ?? "";
$date = $_POST["date"] ?? "";
$time = $_POST["time"] ?? "";
$notes = $_POST["notes"] ?? "";

// retrieve and check form data
if (empty($business) || empty($service) ||
    empty($date) || empty($time)) {
    go("../book.php?business_id=" . (int)$business . "&error=invalid");
}

// time conversion (sql)
$time = date("H:i:s", strtotime($time));

// check if service belongs to corresponding approved business
$sql = "SELECT services.service_id
        FROM services
        JOIN businesses
        ON services.business_id = businesses.business_id
        WHERE services.service_id = ?
        AND businesses.business_id = ?
        AND businesses.status = 'approved'";

$stmt = $db->prepare($sql);
$stmt->bind_param("ii", $service, $business);
$stmt->execute();

if ($stmt->get_result()->num_rows == 0) {
    go("../book.php?business_id=" . (int)$business . "&error=service");
}

//put appt in db
$sql = "INSERT INTO appointments
        (customer_id, business_id, service_id,
         date, time, notes, status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending')";

$stmt = $db->prepare($sql);
$stmt->bind_param("iiisss",
    $customer, $business, $service,
    $date, $time, $notes);

$stmt->execute();

// redirect to customer to their appts
go("../my_bookings.php");
?>
