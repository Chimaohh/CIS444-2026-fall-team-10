
<?php

require "config.php"; // database connection and session

requireRole(["owner"]); // only owners can add services

// retrieve form data
$owner = $_SESSION["user_id"];
$name = trim($_POST["name"] ?? "");
$minutes = $_POST["minutes"] ?? "";
$price = $_POST["price"] ?? "";

// check form data
if (empty($name) || strlen($name) > 100 ||
    !is_numeric($minutes) || $minutes < 5 ||
    $minutes > 1440 || $minutes != (int)$minutes ||
    !is_numeric($price) || $price < 0 ||
    $price > 9999.99) {
    go("../owner.html?error=invalid");
}

// find the business belonging to the owner
$sql = "SELECT business_id FROM businesses
        WHERE owner_id = ?";

$stmt = $db->prepare($sql);
$stmt->bind_param("i", $owner);
$stmt->execute();

$result = $stmt->get_result();

// check if owner has exactly one business
if ($result->num_rows != 1) {
    go("../owner.html?error=business");
}

$row = $result->fetch_assoc();
$business = $row["business_id"];

// add service to database
$sql = "INSERT INTO services
        (business_id, name, minutes, price)
        VALUES (?, ?, ?, ?)";

$stmt = $db->prepare($sql);
$stmt->bind_param("isid", $business, $name, $minutes, $price);
$stmt->execute();

// redirect owner to dashboard
go("../owner.html");
?>
