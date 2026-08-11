<?php
require 'config/db.php';
$pageTitle = 'My Appointments';

if (session_status() === PHP_SESSION_NONE) session_start();

// Cancel action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    $apptId = intval($_POST['appointment_id'] ?? 0);
    $phone = trim($_POST['phone_confirm'] ?? '');

    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND patient_phone = ?");
    $stmt->execute([$apptId, $phone]);

    header('Location: my-appointments.php?phone=' . urlencode($phone));
    exit;
}

include 'includes/header.php';

$phone = trim($_GET['phone'] ?? '');
$appointments = [];

if ($phone !== '') {
    $stmt = $pdo->prepare("
        SELECT a.*, d.name AS doctor_name, d.specialization
        FROM appointments a
        JOIN doctors d ON d.id = a.doctor_id
        WHERE a.patient_phone = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute([$phone]);
    $appointments = $stmt->fetchAll();
}
?>

<section class="section" style="padding-top:56px;">
  <div class="section-head" style="text-align:left;">
    <div class="eyebrow">Look It Up</div>
    <h2>My Appointments</h2>
  </div>

  <form method="GET" action="my-appointments.php" style="display:flex; gap:10px; max-width:420px; margin-bottom:36px;">
    <input type="text" name="phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phone); ?>" required
      style="flex:1; padding:12px 14px; border:1px solid var(--line); border-radius:8px;">
    <button type="submit" class="btn">Search</button>
  </form>

  <?php if ($phone !== ''): ?>
    <?php if (empty($appointments)): ?>
      <div class="empty-state">
        <h3>No appointments found</h3>
        <p>Double check the phone number, or book a new appointment.</p>
      </div>
    <?php else: foreach ($appointments as $a): ?>
      <div class="appt-card">
        <div class="appt-info">
          <h4><?php echo htmlspecialchars($a['doctor_name']); ?> — <?php echo htmlspecialchars($a['specialization']); ?></h4>
          <p><?php echo date('l, M j, Y', strtotime($a['appointment_date'])); ?> at <?php echo date('g:i A', strtotime($a['appointment_time'])); ?></p>
        </div>
        <div style="display:flex; align-items:center; gap:14px;">
          <span class="status-pill status-<?php echo htmlspecialchars($a['status']); ?>"><?php echo htmlspecialchars($a['status']); ?></span>
          <?php if (in_array($a['status'], ['pending', 'confirmed'])): ?>
            <form method="POST" action="my-appointments.php" onsubmit="return confirm('Cancel this appointment?');">
              <input type="hidden" name="action" value="cancel">
              <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
              <input type="hidden" name="phone_confirm" value="<?php echo htmlspecialchars($phone); ?>">
              <button type="submit" style="background:none; border:1px solid #e2b3a9; color:#a8402c; padding:7px 12px; border-radius:6px; font-size:12px; cursor:pointer;">Cancel</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; endif; ?>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
