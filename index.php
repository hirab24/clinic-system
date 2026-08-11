<?php
require 'config/db.php';
$pageTitle = 'Home';
include 'includes/header.php';

$doctors = $pdo->query("SELECT * FROM doctors ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>

<section class="hero">
  <div class="hero-inner">
    <div class="eyebrow">Now Booking Online</div>
    <h1>Healthcare that fits your schedule, not the other way around.</h1>
    <p>Pick a doctor, pick a time, and you're booked in under a minute. No calls, no waiting rooms until you're ready.</p>
    <a href="book.php" class="btn">Book an appointment</a>
  </div>
</section>

<section class="section">
  <div class="section-head">
    <div class="eyebrow">Our Specialists</div>
    <h2>Meet the doctors</h2>
    <p>A few of the people you might see next.</p>
  </div>

  <div class="grid">
    <?php if (empty($doctors)): ?>
      <div class="empty-state" style="grid-column:1/-1;">
        <h3>No doctors listed yet</h3>
        <p>Add doctors from the admin panel to show them here.</p>
      </div>
    <?php else: foreach ($doctors as $d): ?>
      <div class="doctor-card">
        <div class="doctor-photo">
          <?php if (!empty($d['photo'])): ?>
            <img src="images/<?php echo htmlspecialchars($d['photo']); ?>" alt="<?php echo htmlspecialchars($d['name']); ?>">
          <?php else: ?>
            <?php echo strtoupper(substr($d['name'], 0, 1)); ?>
          <?php endif; ?>
        </div>
        <div class="doctor-body">
          <span class="spec-tag"><?php echo htmlspecialchars($d['specialization']); ?></span>
          <h3><?php echo htmlspecialchars($d['name']); ?></h3>
          <p class="doctor-bio"><?php echo htmlspecialchars($d['bio']); ?></p>
          <div class="doctor-foot">
            <span class="fee">$<?php echo number_format($d['consultation_fee'], 2); ?></span>
            <a href="book.php?doctor_id=<?php echo $d['id']; ?>" class="btn btn-teal" style="padding:9px 16px; font-size:12px;">Book</a>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
