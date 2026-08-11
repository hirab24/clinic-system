<?php
require '../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $id = intval($_POST['appointment_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

$filter = $_GET['status'] ?? 'all';
$sql = "
    SELECT a.*, d.name AS doctor_name
    FROM appointments a JOIN doctors d ON d.id = a.doctor_id
";
$params = [];
if ($filter !== 'all') {
    $sql .= " WHERE a.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointments — Willowbrook Clinic</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/clinic-system/css/style.css">
</head>
<body>

<div class="admin-shell">
  <?php include '_sidebar.php'; ?>

  <main class="admin-main">
    <h1>Appointments</h1>
    <p class="sub">All bookings across every doctor.</p>

    <div class="filter-row" style="max-width:500px;">
      <?php foreach (['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $key => $label): ?>
        <a href="appointments.php?status=<?php echo $key; ?>" class="btn <?php echo $filter === $key ? 'btn-teal' : 'btn-outline'; ?>" style="padding:8px 14px; font-size:12px; color:<?php echo $filter === $key ? '#fff' : 'var(--teal)'; ?>; border-color:var(--line); background:<?php echo $filter === $key ? '' : 'var(--paper)'; ?>;"><?php echo $label; ?></a>
      <?php endforeach; ?>
    </div>

    <table class="admin-table" style="margin-top:20px;">
      <thead>
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Phone</th><th>Doctor</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($appointments)): ?>
          <tr><td colspan="6" style="text-align:center; color:var(--muted);">No appointments found.</td></tr>
        <?php else: foreach ($appointments as $a): ?>
          <tr>
            <td><?php echo date('M j, Y', strtotime($a['appointment_date'])); ?></td>
            <td><?php echo date('g:i A', strtotime($a['appointment_time'])); ?></td>
            <td><?php echo htmlspecialchars($a['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($a['patient_phone']); ?></td>
            <td><?php echo htmlspecialchars($a['doctor_name']); ?></td>
            <td>
              <form method="POST" action="appointments.php?status=<?php echo $filter; ?>">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                <select name="status" onchange="this.form.submit()" style="font-size:12px; padding:4px 6px; border-radius:4px; border:1px solid var(--line);">
                  <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $a['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </main>
</div>

</body>
</html>
