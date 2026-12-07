<?php
// Home - lists approved businesses from the database
require "php/config.php";

$result = $db->query("SELECT business_id, name, category, address
                      FROM businesses
                      WHERE status = 'approved'
                      ORDER BY name");
$current = "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>QUEUE - Home</title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="role">PUBLIC VIEW</div>
<?php include "php/nav.php"; ?>

  <main>
    <h1>Book local businesses online</h1>
    <p class="muted">Find a barbershop, restaurant or gym and reserve an open time.</p>

    <form class="row" action="index.php" method="get" onsubmit="return searchBusinesses()">
      <input type="text" id="search" name="q" placeholder="Search a business or service" aria-label="Search" onkeyup="searchBusinesses()">
      <input type="submit" class="btn blue" value="Search">
    </form>

    <h2>Businesses</h2>
<?php while ($b = $result->fetch_assoc()) {
   // two-letter badge, e.g. "Fade Co. Barbershop" -> "FC"
   $words = explode(" ", $b["name"]);
   $badge = strtoupper(substr($words[0], 0, 1) . substr($words[1] ?? "", 0, 1));
?>
    <div class="box row business" data-name="<?= h(strtolower($b["name"] . " " . $b["category"])) ?>">
      <div class="thumb"><?= h($badge) ?></div>
      <div class="grow">
        <h3><?= h($b["name"]) ?></h3>
        <p class="muted"><?= h($b["category"]) ?> - <?= h($b["address"]) ?></p>
      </div>
      <a class="btn blue" href="book.php?business_id=<?= $b["business_id"] ?>">View and Book</a>
    </div>
<?php } ?>
    <p id="noResults" class="muted">No businesses match your search.</p>
  </main>

  <footer>QUEUE - CIS 444 Group 10 - Clemens, Delacruz, Dollete, Ohaechesi</footer>
</body>
</html>
