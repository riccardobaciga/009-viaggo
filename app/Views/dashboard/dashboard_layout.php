<?php echo $this->extend('layout')?>
<?php $this->setVar('hideFooter', true); ?>
<?php echo $this->section('content')?>

    <main>
      <?php echo $this->renderSection('dashboard_main')?>
    </main>

<!-- Footer fisso con bottone -->
<footer class="fixed-bottom bg-dark border-top py-2 px-3 d-flex justify-content-between align-items-center text-white">
  <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#entityCanvas" aria-controls="entityCanvas">
    <i class="fa-regular fa-square-caret-right"></i> admin
  </button>
  <span>© 2025 VIAGGO</span>
</footer>


<!-- Offcanvas sinistra -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="entityCanvas" aria-labelledby="entityCanvasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="entityCanvasLabel">Seleziona Attività</h5>
    <button type="button" data-bs-dismiss="offcanvas" aria-label="Chiudi"><i class="fa-regular fa-square-caret-left"></i></button>
  </div>
  <div class="offcanvas-body p-0">
    <div class="list-group list-group-flush w-100">
      <a class="button list-group-item list-group-item-action" href="<?php echo base_url('users') ?>" >
        <i class="fa-solid fa-users"></i> Utenti
      </a>
      <a class="button list-group-item list-group-item-action" href="<?php echo base_url('trips') ?>" >
        <i class="fa-solid fa-suitcase-rolling"></i> Gite
     </a>
      <a class="button list-group-item list-group-item-action" href="<?php echo base_url('tracks') ?>" >
        <i class="fa-solid fa-route"></i> Tracce
      </a>
    </div>
  </div>
</div>

<?php echo $this->endSection()?>
