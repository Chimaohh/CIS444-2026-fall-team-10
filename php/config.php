<?php
// QUEUE - database settings (MAMP defaults) + shared helpers.
$host   = "localhost";
$user   = "root";
$pass   = "root";
$dbname = "queue_db";

// Pacific time, so "today" is correct on the Book page and Dashboard
date_default_timezone_set("America/Los_Angeles");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($host, $user, $pass, $dbname);
$db->set_charset("utf8mb4");

session_start();

function go($page)
{
   header("Location: " . $page);
   exit;
}

// $prefix is "../" for files inside php/ and "" for pages in the main folder
function homeFor($role, $prefix = "../")
{
   if ($role == "owner") return $prefix . "owner.php";
   if ($role == "admin") return $prefix . "admin.php";
   return $prefix . "my_bookings.php";
}

function requireRole($roles, $prefix = "../")
{
   if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["role"], $roles))
      go($prefix . "login.html?error=login");
}

// the business that belongs to the logged-in owner (or null)
function ownerBusiness($db)
{
   $stmt = $db->prepare("SELECT business_id, name, category, address, status
                         FROM businesses WHERE owner_id = ?");
   $stmt->bind_param("i", $_SESSION["user_id"]);
   $stmt->execute();
   return $stmt->get_result()->fetch_assoc();
}

// safe text for HTML
function h($text)
{
   return htmlspecialchars($text ?? "");
}
?>
