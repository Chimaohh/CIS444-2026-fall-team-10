<?php
// Business Dashboard - the logged-in owner's schedule, services and hours
require "php/config.php";
requireRole(["owner"], "");

$business = ownerBusiness($db);
$current = "owner";

if ($business) {
   $id = $business["business_id"];

   // upcoming appointments (today and later)
   $stmt = $db->prepare("SELECT a.appointment_id, a.date, a.time, a.status,
                                u.name AS customer, s.name AS service
                         FROM appointments a
                         JOIN users u ON a.customer_id = u.user_id
                         JOIN services s ON a.service_id = s.service_id
                         WHERE a.business_id = ? AND a.date >= ?
                         ORDER BY a.date, a.time");
   $today = date("Y-m-d");
   $stmt->bind_param("is", $id, $today);
   $stmt->execute();
   $appointments = $stmt->get_result();

   $stmt = $db->prepare("SELECT name, minutes, price FROM services WHERE business_id = ? ORDER BY name");
   $stmt->bind_param("i", $id);
   $stmt->execute();
   $services = $stmt->get_result();

   // current hours, to fill in the form (Mon = weekdays, Sat = Saturday)
   $stmt = $db->prepare("SELECT day, TIME_FORMAT(open_time, '%H:%i') AS open_time,
                                TIME_FORMAT(close_time, '%H:%i') AS close_time
                         FROM business_hours WHERE business_id = ?");
   $stmt->bind_param("i", $id);
   $stmt->execute();
   $hours = [];
   foreach ($stmt->get_result() as $hr)
      $hours[$hr["day"]] = $hr;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>QUEUE - Business Dashboard</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="role">BUSINESS OWNER VIEW</div>
<?php include "php/nav.php"; ?>

  <main>
<?php if (!$business) { ?>
    <!-- New owner: no business yet -->
    <h1>Set Up Your Business</h1>
    <form class="box" action="php/create_business.php" method="post">
      <label for="bizName">Business name</label>
      <input type="text" id="bizName" name="name" required>
      <label for="bizCategory">Category</label>
      <input type="text" id="bizCategory" name="category" placeholder="Barbershop, Restaurant, Fitness..." required>
      <label for="bizAddress">Address</label>
      <input type="text" id="bizAddress" name="address" required>
      <input type="submit" class="btn blue" value="Create Business">
      <p class="muted">An admin will approve your business before customers can see it.</p>
    </form>
<?php } else { ?>
    <h1><?= h($business["name"]) ?> - Upcoming Appointments</h1>
<?php if ($business["status"] != "approved") { ?>
    <p class="error">Your business is <?= h($business["status"]) ?>. Customers can't see it until an admin approves it.</p>
<?php } ?>

    <table>
      <tr><th scope="col">Date and Time</th><th scope="col">Customer</th><th scope="col">Service</th><th scope="col">Status</th><th scope="col"></th></tr>
<?php if ($appointments->num_rows == 0) { ?>
      <tr><td colspan="5" class="muted">No upcoming appointments.</td></tr>
<?php } ?>
<?php while ($a = $appointments->fetch_assoc()) { ?>
      <tr>
        <td><?= date("M j, g:i A", strtotime($a["date"] . " " . $a["time"])) ?></td>
        <td><?= h($a["customer"]) ?></td>
        <td><?= h($a["service"]) ?></td>
        <td class="status <?= $a["status"] ?>"><?= ucfirst($a["status"]) ?></td>
        <td>
<?php
   // which buttons to show for each status
   $buttons = [];
   if ($a["status"] == "pending")  $buttons = ["accepted" => "Accept", "declined" => "Decline"];
   if ($a["status"] == "accepted") $buttons = ["done" => "Done", "cancelled" => "Cancel"];
   foreach ($buttons as $status => $label) {
?>
          <form action="php/update_status.php" method="post">
            <input type="hidden" name="appointment_id" value="<?= $a["appointment_id"] ?>">
            <input type="hidden" name="status" value="<?= $status ?>">
            <input type="submit" class="btn<?= $status == "accepted" ? " blue" : "" ?>" value="<?= $label ?>">
          </form>
<?php } ?>
        </td>
      </tr>
<?php } ?>
    </table>

    <div class="row top">
      <form class="box grow" action="php/add_service.php" method="post" onsubmit="return addService()">
        <h2>My Services</h2>
        <table id="services">
          <tr><th scope="col">Service</th><th scope="col">Minutes</th><th scope="col">Price</th></tr>
<?php while ($s = $services->fetch_assoc()) { ?>
          <tr><td><?= h($s["name"]) ?></td><td><?= $s["minutes"] ?></td><td>$<?= number_format($s["price"], 2) ?></td></tr>
<?php } ?>
        </table>
        <label for="svcName">New service name</label>
        <input type="text" id="svcName" name="name">
        <label for="svcMinutes">Minutes</label>
        <input type="number" id="svcMinutes" name="minutes" min="5">
        <label for="svcPrice">Price ($)</label>
        <input type="number" id="svcPrice" name="price" min="0" step="0.01">
        <p class="error" id="serviceError"></p>
        <input type="submit" class="btn" value="Add Service">
      </form>

      <form class="box grow" action="php/update_hours.php" method="post" onsubmit="return saveHours()">
        <h2>Hours</h2>
        <table>
          <tr><th scope="col">Day</th><th scope="col">Open</th><th scope="col">Close</th></tr>
          <tr><td>Mon-Fri</td><td><input type="time" name="weekday_open" value="<?= $hours["Mon"]["open_time"] ?? "09:00" ?>" aria-label="Mon-Fri open"></td><td><input type="time" name="weekday_close" value="<?= $hours["Mon"]["close_time"] ?? "19:00" ?>" aria-label="Mon-Fri close"></td></tr>
          <tr><td>Sat</td><td><input type="time" name="sat_open" value="<?= $hours["Sat"]["open_time"] ?? "09:00" ?>" aria-label="Saturday open"></td><td><input type="time" name="sat_close" value="<?= $hours["Sat"]["close_time"] ?? "17:00" ?>" aria-label="Saturday close"></td></tr>
          <tr><td>Sun</td><td colspan="2">Closed</td></tr>
        </table>
        <input type="submit" class="btn" value="Save Hours">
      </form>
    </div>
<?php } ?>
  </main>

  <footer>QUEUE - CIS 444 Group 10 - Clemens, Delacruz, Dollete, Ohaechesi</footer>
</body>
</html>
