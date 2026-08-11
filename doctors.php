<?php
require 'config/db.php';
$pageTitle = 'Doctors';
include 'includes/header.php';

$doctors = $pdo->query("SELECT * FROM doctors ORDER BY name")->fetchAll();
$specializations = ['All'];
foreach ($doctors as $d) {
    if (!in_array($d['specialization'], $specializations)) $specializations[] = $d['specialization'];
}
?>

<section class="section" style="padding-top:56px;">
  <div class="section-head">
    <div class="eyebrow">Find the right fit</div>
    <h2>Our Doctors</h2>
    <p>Search by name or filter by specialization.</p>
  </div>

  <div class="filter-row">
    <input type="text" id="searchInput" placeholder="Search doctor name...">
    <select id="specFilter">
      <?php foreach ($specializations as $s): ?>
        <option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="grid" id="doctorGrid">
    <?php if (empty($doctors)): ?>
      <div class="empty-state" style="grid-column:1/-1;">
        <h3>No doctors listed yet</h3>
      </div>
    <?php else: foreach ($doctors as $d): ?>
      <div class="doctor-card" data-name="<?php echo htmlspecialchars(strtolower($d['name'])); ?>" data-spec="<?php echo htmlspecialchars($d['specialization']); ?>">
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

<script>
  const searchInput = document.getElementById('searchInput');
  const specFilter = document.getElementById('specFilter');
  const cards = document.querySelectorAll('#doctorGrid .doctor-card');

  function applyFilters(){
    const term = searchInput.value.trim().toLowerCase();
    const spec = specFilter.value;

    cards.forEach(card => {
      const matchesName = card.dataset.name.includes(term);
      const matchesSpec = spec === 'All' || card.dataset.spec === spec;
      card.style.display = (matchesName && matchesSpec) ? '' : 'none';
    });
  }

  searchInput.addEventListener('input', applyFilters);
  specFilter.addEventListener('change', applyFilters);
</script>
