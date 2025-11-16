<?= $this->extend('dashboard/dashboard_layout') ?>
<?= $this->section('dashboard_main') ?>
<div class="hero">
    <h1 class="display-4"> <i class="fa-solid fa-suitcase-rolling"></i> - SPAZIO PERSONALE - <i class="fa-solid fa-route"></i></h1>
    <hr>
    <img src="http://localhost:8080/images/scritta.png" alt="viagGO Logo" class="img-fluid mb-4" style="max-width:90%;">
    <h1 class="display-4">Viaggiamo insieme</h1>
    <p class="lead mb-2">Condividi il viaggio, pianifica le tappe, crea ricordi</p>
    <p class="text-secondary fw-semibold">
      la piattaforma <span class="text-primary">opensource</span> per i viaggi di gruppo
    </p>
  </div>
<?= $this->endSection() ?>
