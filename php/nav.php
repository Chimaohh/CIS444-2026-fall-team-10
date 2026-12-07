<?php
// Shared header + menu. Set $current before including ("home", "bookings", ...)
$role = $_SESSION["role"] ?? "";
function navLink($href, $label, $key, $current)
{
   $class = ($key == $current) ? ' class="current"' : '';
   echo "<a href=\"$href\"$class>$label</a>\n      ";
}
?>
  <header>
    <a href="index.php" class="logo"><img src="images/logo.svg" alt="QUEUE logo">QUEUE</a>
    <nav>
      <?php
      navLink("index.php", "Home", "home", $current);
      if ($role == "customer") navLink("my_bookings.php", "My Bookings", "bookings", $current);
      if ($role == "owner")    navLink("owner.php", "Dashboard", "owner", $current);
      if ($role == "admin")    navLink("admin.php", "Admin", "admin", $current);
      if ($role == "")
         navLink("login.html", "Log In", "login", $current);
      else
         navLink("php/logout.php", "Log Out (" . h($_SESSION["name"]) . ")", "logout", $current);
      ?>
    </nav>
  </header>
