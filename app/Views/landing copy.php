<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
  <!-- Hero -->
  <div class="hero">
    <img src="<?= base_url('images/scritta.png') ?>" alt="viagGO Logo" class="img-fluid mb-4" style="max-width:90%;">
    <h1 class="display-4">Viaggiamo insieme</h1>
    <p class="lead mb-2">Condividi il viaggio, pianifica le tappe, crea ricordi</p>
    <p class="text-secondary fw-semibold">
      la piattaforma <span class="text-primary">opensource</span> per i viaggi di gruppo
    </p>
    <a href="/trip/create" class="btn btn-primary btn-lg mt-3 w-100">Inizia ora</a>
  </div>

  <!-- Divisore sezione -->
  <div class="section-divider">
    <h2>GITE</h2>
  </div>

  <!-- Gite recenti -->
  <div class="row">
    <div class="col-md-4">
      <div class="card mb-4">
        <img src="<?= base_url('images/dolomiti.jpg') ?>" class="card-img-top img-fluid" alt="Dolomiti">
        <div class="card-body">
          <h5 class="card-title">Dolomiti trekking</h5>
          <p class="card-text">Sentieri e rifugi mozzafiato</p>
          <a href="#" class="btn btn-primary">Duplica</a>
        </div>
      </div>
    </div>
    <!-- altre card -->
  </div>
  <!-- Divisore sezione -->
<div class="section-divider">
  <h2>COME FUNZIONA</h2>
</div>

<!-- Sezione step -->
<section class="row text-center my-5">
  <div class="col-md-4 mb-4">
    <img src="<?= base_url('images/ComeFunziona_1.png') ?>" alt="Crea gita" class="img-fluid mb-3">
    <h5 class="fw-bold text-secondary">1. Crea la gita</h5>
    <p>Definisci tappe, date e obiettivi. La mappa ti guida nella pianificazione.</p>
  </div>
  <div class="col-md-4 mb-4">
    <img src="<?= base_url('images/ComeFunziona_2.png') ?>" alt="Invita amici" class="img-fluid mb-3">
    <h5 class="fw-bold text-secondary">2. Invita gli amici</h5>
    <p>Condividi il link, raccogli conferme e costruisci il gruppo di viaggio.</p>
  </div>
  <div class="col-md-4 mb-4">
    <img src="<?= base_url('images/ComeFunziona_3.png') ?>" alt="Condividi spese" class="img-fluid mb-3">
    <h5 class="fw-bold text-secondary">3. Condividi e ricorda</h5>
    <p>Gestisci spese, tappe e diario. Tutto sincronizzato con la mappa.</p>
  </div>
</section>
<?= $this->endSection() ?>
