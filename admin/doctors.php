<?php
require '../config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$message = '';
$days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

// Add doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_doctor') {
    $name = trim($_POST['name'] ?? '');
    $spec = trim($_POST['specialization'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $fee = floatval($_POST['fee'] ?? 0);

    if ($name !== '' && $spec !== '') {
        $stmt = $pdo->prepare("INSERT INTO doctors (name, specialization, bio, consultation_fee) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $spec, $bio, $fee]);
        $message = 'Doctor added. Now set their weekly schedule below.';
    }
}

// Add schedule slot
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_schedule') {
    $doctorId = intval($_POST['doctor_id'] ?? 0);
    $day = intval($_POST['day_of_week'] ?? 0);
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    $slotMin = intval($_POST['slot_minutes'] ?? 30);

    if ($doctorId && $start && $end) {
        $stmt = $pdo->prepare("INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_minutes) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$doctorId, $day, $start, $end, $slotMin]);
        $message = 'Schedule slot added.';
    }
}

// Delete doctor
if (($_GET['delete_doctor'] ?? '') && ctype_digit($_GET['delete_doctor'])) {
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->execute([$_GET['delete_doctor']]);
    header('Location: doctors.php');
    exit;
}

// Delete schedule
if (($_GET['delete_schedule'] ?? '') && ctype_digit($_GET['delete_schedule'])) {
    $stmt = $pdo->prepare("DELETE FROM doctor_schedules WHERE id = ?");
    $stmt->execute([$_GET['delete_schedule']]);
    header('Location: doctors.php');
    exit;
}

$doctors = $pdo->query("SELECT * FROM doctors ORDER BY name")->fetchAll();

$schedulesByDoctor = [];
$scheduleRows = $pdo->query("SELECT * FROM doctor_schedules ORDER BY doctor_id, day_of_week, start_time")->fetchAll();
foreach ($scheduleRows as $row) {
    $schedulesByDoctor[$row['doctor_id']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Doctors — Willowbrook Clinic</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/clinic-system/css/style.css">
</head>
<body>

<div class="admin-shell">
  <?php include '_sidebar.php'; ?>

  <main class="admin-main">
    <h1>Doctors</h1>
    <p class="sub">Add doctors and set their weekly availability.</p>

    <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <h2 style="font-family:var(--display); font-size:18px; margin-bottom:14px; color:var(--teal);">Add a doctor</h2>
    <form method="POST" action="doctors.php" class="form-card" style="max-width:600px; margin-bottom:40px;">
      <input type="hidden" name="action" value="add_doctor">
      <div class="field"><label>Name</label><input type="text" name="name" required></div>
      <div class="field"><label>Specialization</label><input type="text" name="specialization" required></div>
      <div class="field"><label>Bio</label><textarea name="bio"></textarea></div>
      <div class="field"><label>Consultation fee ($)</label><input type="number" name="fee" step="0.01" min="0"></div>
      <button type="submit" class="btn">Add doctor</button>
    </form>

    <h2 style="font-family:var(--display); font-size:18px; margin-bottom:14px; color:var(--teal);">Current doctors & schedules</h2>

    <?php if (empty($doctors)): ?>
      <p style="color:var(--muted);">No doctors added yet.</p>
    <?php else: foreach ($doctors as $d): ?>
      <div class="form-card" style="margin-bottom:24px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px;">
          <div>
            <h3 style="font-family:var(--display); font-size:17px;"><?php echo htmlspecialchars($d['name']); ?></h3>
            <p style="color:var(--muted); font-size:13px;"><?php echo htmlspecialchars($d['specialization']); ?> &middot; $<?php echo number_format($d['consultation_fee'],2); ?></p>
          </div>
          <a href="doctors.php?delete_doctor=<?php echo $d['id']; ?>" onclick="return confirm('Delete this doctor and their schedule?');" style="color:#a8402c; font-size:12px;">Delete doctor</a>
        </div>

        <table class="admin-table" style="margin-bottom:16px;">
          <thead><tr><th>Day</th><th>Start</th><th>End</th><th>Slot length</th><th></th></tr></thead>
          <tbody>
            <?php if (empty($schedulesByDoctor[$d['id']])): ?>
              <tr><td colspan="5" style="color:var(--muted);">No schedule set yet.</td></tr>
            <?php else: foreach ($schedulesByDoctor[$d['id']] as $s): ?>
              <tr>
                <td><?php echo $days[$s['day_of_week']]; ?></td>
                <td><?php echo date('g:i A', strtotime($s['start_time'])); ?></td>
                <td><?php echo date('g:i A', strtotime($s['end_time'])); ?></td>
                <td><?php echo $s['slot_minutes']; ?> min</td>
                <td><a href="doctors.php?delete_schedule=<?php echo $s['id']; ?>" onclick="return confirm('Remove this slot?');" style="color:#a8402c; font-size:12px;">Remove</a></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>

        <form method="POST" action="doctors.php" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
          <input type="hidden" name="action" value="add_schedule">
          <input type="hidden" name="doctor_id" value="<?php echo $d['id']; ?>">
          <div class="field" style="margin:0;">
            <label>Day</label>
            <select name="day_of_week">
              <?php foreach ($days as $i => $dayName): ?>
                <option value="<?php echo $i; ?>"><?php echo $dayName; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field" style="margin:0;"><label>Start</label><input type="time" name="start_time" required></div>
          <div class="field" style="margin:0;"><label>End</label><input type="time" name="end_time" required></div>
          <div class="field" style="margin:0;"><label>Slot (min)</label><input type="number" name="slot_minutes" value="30" min="5" style="width:80px;"></div>
          <button type="submit" class="btn btn-teal" style="padding:11px 18px; font-size:13px;">Add slot</button>
        </form>
      </div>
    <?php endforeach; endif; ?>
  </main>
</div>

</body>
</html>
