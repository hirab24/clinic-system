<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . ' — Willowbrook Clinic' : 'Willowbrook Clinic'; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/clinic-system/css/style.css">
</head>
<body>

<nav class="site-nav">
  <a href="/clinic-system/index.php" class="brand">Willowbrook <span>Clinic</span></a>
  <div class="nav-links">
    <a href="/clinic-system/index.php">Home</a>
    <a href="/clinic-system/doctors.php">Doctors</a>
    <a href="/clinic-system/book.php">Book Appointment</a>
    <a href="/clinic-system/my-appointments.php">My Appointments</a>
  </div>
</nav>
