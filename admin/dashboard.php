<?php
require '../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$today = date('Y-m-d');

$totalDoctors = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$todayCount = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status != 'cancelled'");
$todayCount->execute([$today]);
$todayCount = $todayCount->fetchColumn();

$pendingCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
$totalCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status != 'cancelled'")->fetchColumn();

$stmt = $pdo->prepare("
    SELECT a.*, d.name AS doctor_name
    FROM appointments a JOIN doctors d ON d.id = a.doctor_id
    WHERE a.appointment_date = ? AND a.status != 'cancelled'
    ORDER BY a.appointment_time
");
$stmt->execute([$today]);
$todayAppointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Willowbrook Clinic</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/clinic-system/css/style.css">
</head>
<body>

<div class="admin-shell">
  <?php include '_sidebar.php'; ?>

  <main class="admin-main">
    <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h1>
    <p class="sub">Here's what's happening today.</p>

    <div class="stat-row">
      <div class="stat-box"><div class="num"><?php echo $todayCount; ?></div><div class="lbl">Today's appointments</div></div>
      <div class="stat-box"><div class="num"><?php echo $pendingCount; ?></div><div class="lbl">Pending confirmation</div></div>
      <div class="stat-box"><div class="num"><?php echo $totalCount; ?></div><div class="lbl">Total active bookings</div></div>
      <div class="stat-box"><div class="num"><?php echo $totalDoctors; ?></div><div class="lbl">Doctors on staff</div></div>
    </div>

    <h2 style="font-family:var(--display); font-size:19px; margin-bottom:16px; color:var(--teal);">Today's schedule</h2>
    <table class="admin-table">
      <thead>
        <tr><th>Time</th><th>Patient</th><th>Phone</th><th>Doctor</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($todayAppointments)): ?>
          <tr><td colspan="5" style="text-align:center; color:var(--muted);">No appointments scheduled for today.</td></tr>
        <?php else: foreach ($todayAppointments as $a): ?>
          <tr>
            <td><?php echo date('g:i A', strtotime($a['appointment_time'])); ?></td>
            <td><?php echo htmlspecialchars($a['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($a['patient_phone']); ?></td>
            <td><?php echo htmlspecialchars($a['doctor_name']); ?></td>
            <td><span class="status-pill status-<?php echo htmlspecialchars($a['status']); ?>"><?php echo htmlspecialchars($a['status']); ?></span></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </main>
</div>

</body>
</html>
