<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<?php
  // Defensive default for $doctors
  $doctors = $doctors ?? [];
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Book New Appointment</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Appointment Details</h3>
      </div>
      <div class="card-body">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=createAppointment">
          <?php $csrf = CSRF::generateToken(); ?>
          <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
          
          <div class="form-group">
            <label for="doctor_id">Doctor</label>
            <select class="form-control" id="doctor_id" name="doctor_id" required>
              <option value="">Select a Doctor</option>
              <?php foreach ($doctors as $doctor): ?>
                <option value="<?= htmlspecialchars($doctor['id']) ?>" data-available-days="<?= htmlspecialchars($doctor['available_days']) ?>">
                  <?= htmlspecialchars($doctor['doctor_name']) ?> (<?= htmlspecialchars($doctor['specialization']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <small class="form-text text-muted" id="availableDaysHint">Select a doctor to see their available days.</small>
          </div>
          
          <div class="form-group">
            <label for="appt_date">Preferred Date</label>
            <input type="date" class="form-control" id="appt_date" name="appt_date" required>
          </div>
          
          <div class="form-group">
            <label for="appt_time">Preferred Time</label>
            <select class="form-control" id="appt_time" name="appt_time" required>
              <option value="">Select a Time</option>
              <?php 
                $timeSlots = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00'];
                foreach ($timeSlots as $slot):
              ?>
                <option value="<?= $slot ?>"><?= formatTime($slot) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label for="reason">Reason for Appointment</label>
            <textarea class="form-control" id="reason" name="reason" rows="3"></textarea>
          </div>
          
          <button type="submit" class="btn btn-primary">Book Appointment</button>
        </form>
      </div>
    </div>
  </section>
</div>


<script type="text/javascript">
  document.getElementById('doctor_id').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var availableDays = selectedOption.getAttribute('data-available-days');
    var hintElement = document.getElementById('availableDaysHint');
    if (availableDays) {
      hintElement.textContent = 'Doctor is available on: ' + availableDays;
    } else {
      hintElement.textContent = 'Select a doctor to see their available days.';
    }
  });
</script>


<?php require __DIR__ . '/../partials/footer.php'; ?>