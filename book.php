<?php
require 'config/db.php';
$pageTitle = 'Book Appointment';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = intval($_POST['doctor_id'] ?? 0);
    $name = trim($_POST['patient_name'] ?? '');
    $phone = trim($_POST['patient_phone'] ?? '');
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';

    if (!$doctorId || $name === '' || $phone === '' || $date === '' || $time === '') {
        $error = 'Please fill in all fields and select a time slot.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO appointments (doctor_id, patient_name, patient_phone, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$doctorId, $name, $phone, $date, $time]);
            $success = true;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'That time slot was just booked by someone else. Please pick another.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}

include 'includes/header.php';

$doctors = $pdo->query("SELECT * FROM doctors ORDER BY name")->fetchAll();
$preselectedDoctor = intval($_GET['doctor_id'] ?? 0);
?>

<section class="section" style="padding-top:56px;">
  <div class="section-head" style="text-align:left;">
    <div class="eyebrow">Two Minutes To Book</div>
    <h2>Schedule Your Visit</h2>
  </div>

  <?php if ($success): ?>
    <div class="form-card" style="max-width:520px; margin:0 auto; text-align:center;">
      <h3 style="font-family:var(--display); font-size:22px; margin-bottom:10px; color:var(--teal);">Appointment requested</h3>
      <p style="color:var(--muted); margin-bottom:24px;">We've received your booking. You'll get a call to confirm. You can also check its status under "My Appointments" using your phone number.</p>
      <a href="my-appointments.php" class="btn">View my appointments</a>
    </div>
  <?php else: ?>

  <?php if ($error): ?>
    <div class="alert alert-error" style="max-width:900px; margin:0 auto 20px;"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="book-shell">
    <div class="form-card">
      <form method="POST" action="book.php" id="bookForm">
        <div class="field">
          <label for="doctor_id">Doctor</label>
          <select name="doctor_id" id="doctor_id" required>
            <option value="">Select a doctor</option>
            <?php foreach ($doctors as $d): ?>
              <option value="<?php echo $d['id']; ?>" <?php echo $preselectedDoctor === (int)$d['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($d['name']); ?> — <?php echo htmlspecialchars($d['specialization']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="appointment_date">Date</label>
          <input type="date" name="appointment_date" id="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="field">
          <label>Available time slots</label>
          <div class="slot-grid" id="slotGrid">
            <div class="slot-empty">Select a doctor and date to see open slots</div>
          </div>
          <input type="hidden" name="appointment_time" id="appointment_time" required>
        </div>

        <div class="field">
          <label for="patient_name">Your name</label>
          <input type="text" name="patient_name" id="patient_name" required>
        </div>

        <div class="field">
          <label for="patient_phone">Phone number</label>
          <input type="text" name="patient_phone" id="patient_phone" required>
        </div>

        <button type="submit" class="btn" style="width:100%;" id="submitBtn" disabled>Confirm appointment</button>
      </form>
    </div>

    <div class="side-info">
      <h3>How it works</h3>
      <p>1. Choose your doctor and a date.</p>
      <p>2. Pick any open time slot — grayed out ones are already taken.</p>
      <p>3. Add your details and confirm. We'll call to verify before your visit.</p>
      <p style="margin-top:24px; font-size:13px; color:var(--muted);">Need to cancel or check status later? Use the "My Appointments" page with the phone number you booked with.</p>
    </div>
  </div>

  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

<script>
  const doctorSelect = document.getElementById('doctor_id');
  const dateInput = document.getElementById('appointment_date');
  const slotGrid = document.getElementById('slotGrid');
  const timeInput = document.getElementById('appointment_time');
  const submitBtn = document.getElementById('submitBtn');

  function loadSlots(){
    const doctorId = doctorSelect.value;
    const date = dateInput.value;
    timeInput.value = '';
    submitBtn.disabled = true;

    if (!doctorId || !date){
      slotGrid.innerHTML = '<div class="slot-empty">Select a doctor and date to see open slots</div>';
      return;
    }

    slotGrid.innerHTML = '<div class="slot-loading">Loading available times...</div>';

    fetch(`get_slots.php?doctor_id=${doctorId}&date=${date}`)
      .then(res => res.json())
      .then(data => {
        if (!data.slots || data.slots.length === 0){
          slotGrid.innerHTML = `<div class="slot-empty">${data.message || 'No slots available on this day'}</div>`;
          return;
        }

        slotGrid.innerHTML = '';
        data.slots.forEach(slot => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'slot-btn' + (slot.taken ? ' taken' : '');
          btn.textContent = slot.label;
          btn.disabled = slot.taken;

          btn.addEventListener('click', () => {
            document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            timeInput.value = slot.time;
            submitBtn.disabled = false;
          });

          slotGrid.appendChild(btn);
        });
      })
      .catch(() => {
        slotGrid.innerHTML = '<div class="slot-empty">Could not load slots. Try again.</div>';
      });
  }

  doctorSelect.addEventListener('change', loadSlots);
  dateInput.addEventListener('change', loadSlots);

  if (doctorSelect.value) loadSlots();
</script>
