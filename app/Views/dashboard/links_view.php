<?php echo $this->extend('dashboard/dashboard_layout')?>

<?php echo $this->section('content')?>

  <div class="row">
    <!-- Lista Sinistra -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-header bg-primary text-white">
          Partecipanti
        </div>
        <ul class="list-group list-group-flush">
          <?php foreach ($users as $user): ?>
            <li class="list-group-item">
              <div class="form-check">
                <input class="form-check-input user-toggle"
                    type="checkbox"
                    value="<?= $user['id'] ?>"
                    id="user-<?= $user['id'] ?>"
                    data-user-id="<?= $user['id'] ?>"
                    data-trip-id="<?= esc($tripId) ?>"
                    <?= $user['linked'] ? 'checked' : '' ?>
                    <?= $user['role'] == 'organizer' ? 'disabled' : '' ?>
                  >
                <label class="form-check-label" for="checkDefault">
                   <?php echo esc($user["username"] ?? 'N/A')?>
                </label>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Lista Destra -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-header bg-success text-white">
          Tracce
        </div>
        <ul class="list-group list-group-flush">
          <?php foreach ($tracks as $track): ?>
            <li class="list-group-item">
              <div class="form-check">
                <input class="form-check-input track-toggle"
                    type="checkbox"
                    value="<?= $track['id'] ?>"
                    id="track-<?= $track['id'] ?>"
                    data-track-id="<?= $track['id'] ?>"
                    data-trip-id="<?= esc($tripId) ?>"
                    <?= $track['linked'] ? 'checked' : '' ?>
                  >
                  <label class="form-check-label" for="checkDefault">
                   <?php echo esc($track['track_name'])?>
                </label>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
<form id="linkForm" method="GET" style="display:none;"></form>

<?php echo $this->endSection()?>

<?php echo $this->section('scripts')?>
<script>
document.querySelectorAll('.user-toggle').forEach(checkbox => {
  checkbox.addEventListener('change', function () {
    const userId = this.dataset.userId;
    const tripId = this.dataset.tripId;
    const isChecked = this.checked;

    const form = document.getElementById('linkForm');

    form.action = isChecked
      ? `/links/user/add/${tripId}/${userId}/participant`
      : `/links/user/remove/${tripId}/${userId}`;

    form.submit();
  });
});

document.querySelectorAll('.track-toggle').forEach(checkbox => {
  checkbox.addEventListener('change', function () {
    const trackId = this.dataset.trackId;
    const tripId = this.dataset.tripId;
    const isChecked = this.checked;

    const form = document.getElementById('linkForm');
    form.action = isChecked
      ? `/links/track/add/${tripId}/${trackId}`
      : `/links/track/remove/${tripId}/${trackId}`;
    form.submit();
  });
});
</script>


<?php echo $this->endSection()?>