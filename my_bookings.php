<?php
// My Bookings - the logged-in customer's appointments
require "php/config.php";
requireRole(["customer"], "");

$stmt = $db->prepare("SELECT a.appointment_id, b.name AS business, s.name AS service,
                             a.date, a.time, a.status
                      FROM appointments a
                      JOIN businesses b ON a.business_id = b.business_id
                      JOIN services s ON a.service_id = s.service_id
                      WHERE a.customer_id = ?
                      ORDER BY a.date, a.time");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$rows = $stmt->get_result();
$current = "bookings";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>QUEUE - My Bookings</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="role">CUSTOMER VIEW</div>
<?php include "php/nav.php"; ?>

  <main>
    <h1>My Bookings</h1>

    <table>
      <tr><th scope="col">Business</th><th scope="col">Service</th><th scope="col">Date and Time</th><th scope="col">Status</th><th scope="col"></th></tr>
<?php if ($rows->num_rows == 0) { ?>
      <tr><td colspan="5" class="muted">No bookings yet.</td></tr>
<?php } ?>
<?php while ($r = $rows->fetch_assoc()) { ?>
      <tr>
        <td><?= h($r["business"]) ?></td>
        <td><?= h($r["service"]) ?></td>
        <td><?= date("M j, g:i A", strtotime($r["date"] . " " . $r["time"])) ?></td>
        <td class="status <?= $r["status"] ?>"><?= ucfirst($r["status"]) ?></td>
        <td>
<?php if ($r["status"] == "pending" || $r["status"] == "accepted") { ?>
          <form action="php/cancel_booking.php" method="post" onsubmit="return confirm('Cancel this booking?')">
            <input type="hidden" name="appointment_id" value="<?= $r["appointment_id"] ?>">
            <input type="submit" class="btn" value="Cancel">
          </form>
<?php } ?>
        </td>
      </tr>
<?php } ?>
    </table>
    <a class="btn blue" href="index.php">Book Something New</a>
  </main>

  <footer>QUEUE - CIS 444 Group 10 - Clemens, Delacruz, Dollete, Ohaechesi</footer>
</body>
</html>
