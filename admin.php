<?php
// Admin Panel - approve new businesses and manage users
require "php/config.php";
requireRole(["admin"], "");

$pending = $db->query("SELECT b.business_id, b.name, b.category, u.name AS owner
                       FROM businesses b JOIN users u ON b.owner_id = u.user_id
                       WHERE b.status = 'pending'
                       ORDER BY b.business_id");

$users = $db->query("SELECT user_id, name, email, role, status
                     FROM users WHERE role != 'admin'
                     ORDER BY role, name");
$current = "admin";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>QUEUE - Admin Panel</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="role">ADMIN VIEW</div>
<?php include "php/nav.php"; ?>

  <main>
    <h1>Admin Panel</h1>

    <h2>New Businesses Waiting for Approval</h2>
    <table>
      <tr><th scope="col">Business</th><th scope="col">Owner</th><th scope="col">Category</th><th scope="col"></th></tr>
<?php if ($pending->num_rows == 0) { ?>
      <tr><td colspan="4" class="muted">No businesses waiting.</td></tr>
<?php } ?>
<?php while ($b = $pending->fetch_assoc()) { ?>
      <tr>
        <td><?= h($b["name"]) ?></td>
        <td><?= h($b["owner"]) ?></td>
        <td><?= h($b["category"]) ?></td>
        <td>
          <form action="php/admin_action.php" method="post">
            <input type="hidden" name="business_id" value="<?= $b["business_id"] ?>">
            <input type="hidden" name="action" value="approve">
            <input type="submit" class="btn blue" value="Approve">
          </form>
          <form action="php/admin_action.php" method="post">
            <input type="hidden" name="business_id" value="<?= $b["business_id"] ?>">
            <input type="hidden" name="action" value="reject">
            <input type="submit" class="btn" value="Reject">
          </form>
        </td>
      </tr>
<?php } ?>
    </table>

    <h2>Users</h2>
    <table>
      <tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col"></th></tr>
<?php while ($u = $users->fetch_assoc()) { ?>
      <tr>
        <td><?= h($u["name"]) ?></td>
        <td><?= h($u["email"]) ?></td>
        <td><?= ucfirst($u["role"]) ?></td>
        <td class="status <?= $u["status"] ?>"><?= ucfirst($u["status"]) ?></td>
        <td>
          <form action="php/admin_action.php" method="post">
            <input type="hidden" name="user_id" value="<?= $u["user_id"] ?>">
            <input type="hidden" name="action" value="<?= $u["status"] == "active" ? "suspend" : "restore" ?>">
            <input type="submit" class="btn" value="<?= $u["status"] == "active" ? "Suspend" : "Restore" ?>">
          </form>
        </td>
      </tr>
<?php } ?>
    </table>
  </main>

  <footer>QUEUE - CIS 444 Group 10 - Clemens, Delacruz, Dollete, Ohaechesi</footer>
</body>
</html>
