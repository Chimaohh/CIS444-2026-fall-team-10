<?php
// Book - customer picks a service, date and time at one business
require "php/config.php";
requireRole(["customer"], "");

$businessId = (int)($_GET["business_id"] ?? 0);

$stmt = $db->prepare("SELECT business_id, name, category, address
                      FROM businesses
                      WHERE business_id = ? AND status = 'approved'");
$stmt->bind_param("i", $businessId);
$stmt->execute();
$business = $stmt->get_result()->fetch_assoc();
if (!$business)
   go("index.php");

$stmt = $db->prepare("SELECT service_id, name, minutes, price
                      FROM services WHERE business_id = ? ORDER BY name");
$stmt->bind_param("i", $businessId);
$stmt->execute();
$services = $stmt->get_result();

$stmt = $db->prepare("SELECT day, open_time, close_time FROM business_hours
                      WHERE business_id = ? ORDER BY FIELD(day,'Mon','Tue','Wed','Thu','Fri','Sat','Sun')");
$stmt->bind_param("i", $businessId);
$stmt->execute();
$hours = [];
foreach ($stmt->get_result() as $hr)
   $hours[] = $hr["day"] . " " . date("g:i A", strtotime($hr["open_time"])) . "-" . date("g:i A", strtotime($hr["close_time"]));

$words = explode(" ", $business["name"]);
$badge = strtoupper(substr($words[0], 0, 1) . substr($words[1] ?? "", 0, 1));
$current = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>QUEUE - Book</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="role">CUSTOMER VIEW</div>
<?php include "php/nav.php"; ?>

  <main>
    <div class="box row">
      <div class="thumb"><?= h($badge) ?></div>
      <div class="grow">
        <h1><?= h($business["name"]) ?></h1>
        <p class="muted"><?= h($business["category"]) ?> - <?= h($business["address"]) ?><?= $hours ? " - " . h(implode(", ", $hours)) : "" ?></p>
      </div>
    </div>

    <form class="row top" action="php/book.php" method="post" onsubmit="return checkBooking()">
      <input type="hidden" name="business_id" value="<?= $business["business_id"] ?>">
      <input type="hidden" name="time" id="time">

      <div class="box grow">
        <label for="service">1. Service</label>
        <select id="service" name="service_id" onchange="updateSummary()">
          <option value="">Choose a service</option>
<?php while ($s = $services->fetch_assoc()) { ?>
          <option value="<?= $s["service_id"] ?>"><?= h($s["name"]) ?> - <?= $s["minutes"] ?> min - $<?= number_format($s["price"], 2) ?></option>
<?php } ?>
        </select>

        <label for="date">2. Date</label>
        <input type="date" id="date" name="date" min="<?= date("Y-m-d") ?>" onchange="updateSummary()">

        <label>3. Open times</label>
        <div>
          <button type="button" class="btn slot" onclick="pickTime(this)">9:00 AM</button>
          <button type="button" class="btn slot" onclick="pickTime(this)">10:00 AM</button>
          <button type="button" class="btn slot" onclick="pickTime(this)">11:30 AM</button>
          <button type="button" class="btn slot" onclick="pickTime(this)">1:00 PM</button>
          <button type="button" class="btn slot" onclick="pickTime(this)">3:30 PM</button>
          <button type="button" class="btn slot" onclick="pickTime(this)">5:00 PM</button>
        </div>

        <label for="notes">Notes (optional)</label>
        <textarea id="notes" name="notes" rows="3"></textarea>
      </div>

      <div class="box summary">
        <h2>Summary</h2>
        <p>Service: <span id="sumService">none</span></p>
        <p>Date: <span id="sumDate">none</span></p>
        <p>Time: <span id="sumTime">none</span></p>
        <p class="error" id="bookError"></p>
        <input type="submit" class="btn blue" value="Confirm Booking">
      </div>
    </form>
  </main>

  <footer>QUEUE - CIS 444 Group 10 - Clemens, Delacruz, Dollete, Ohaechesi</footer>
</body>
</html>
