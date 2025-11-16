<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title><?php echo esc($title ?? "VIAGGO"); ?></title>
  <link rel="icon" type="image/x-icon" href="<?php echo base_url("images/logo.png"); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- awesomeIcon  icons -->
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <!-- Custom CSS (palette e stili extra) -->
  <link href="<?php echo base_url("css/custom.css"); ?>" rel="stylesheet">

</head>
<body>
  <header>
    <!-- Navbar comune -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo base_url("/"); ?>">
          <img src="<?php echo base_url("images/logo.png"); ?>" alt="Logo VIAGGO" height="24" class="me-2">
          viagGO
          <sub class="text-secondary p-1">Open source</sub>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <?php if (! auth()->loggedIn()): ?>
              <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Accedi</a></li>
            <?php else: ?>
              <?php if (auth()->user()->inGroup('admin')): ?>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
              <?php endif; ?>
              <li class="nav-item"><a class="nav-link" href="<?= base_url('trips') ?>">Gite</a></li>
              <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
            <?php endif; ?>
          </ul>

        </div>
      </div>
    </nav>
  </header>

  <main class="container mt-5 py-4">
    <?php if (! empty($breadcrumb)): ?>
        <nav aria-label="breadcrumb" class="mb-3">
          <ol class="breadcrumb">
            <?php foreach ($breadcrumb as $index => $item): ?>
              <?php
                  $icon  = $item['icon'] ?? '';
                  $label = $icon . ' ' . esc($item['label']);
              ?>
              <?php if (! empty($item['url']) && $index < count($breadcrumb) - 1): ?>
                <li class="breadcrumb-item">
                  <a href="<?php echo esc($item['url'])?>"><?php echo $label?></a>
                </li>
              <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $label?></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ol>
        </nav>
      <?php endif; ?>

    <?php if (isset($success) && $success !== null): ?>
      <div class="alert alert-success"><?php echo esc($success)?></div>
    <?php endif; ?>

    <?php if (isset($error) && $error !== null): ?>
      <div class="alert alert-danger"><?php echo esc($error)?></div>
    <?php endif; ?>

    <?php if (isset($message) && $message !== null): ?>
      <div class="alert alert-info"><?php echo esc($message)?></div>
    <?php endif; ?>
    <?php echo $this->renderSection("content"); ?>
  </main>

  <?php if (! isset($hideFooter) || ! $hideFooter): ?>
    <footer class="text-center text-muted py-4">
      © 2025 VIAGGO – la piattaforma opensource per i viaggi di gruppo
    </footer>
  <?php endif; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <div class="modal fade" id="dynamicModal" tabindex="-1" aria-labelledby="dynamicModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="dynamicModalForm">
      <div class="modal-header">
        <h5 class="modal-title" id="dynamicModalLabel">Modifica</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body" id="dynamicModalBody">
        <!-- Campi generati dinamicamente -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="submit" class="btn btn-primary">Salva</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openDynamicModal(title, fields, onSubmit, initialValues = {}) {
  const modal = new bootstrap.Modal(document.getElementById('dynamicModal'));
  const body = document.getElementById('dynamicModalBody');
  const form = document.getElementById('dynamicModalForm');
  const label = document.getElementById('dynamicModalLabel');

  label.textContent = title;
  body.innerHTML = '';

  fields.forEach(field => {
    const value = initialValues[field.name] ?? '';
    const wrapper = document.createElement('div');
    wrapper.className = 'mb-3';

    if (field.type === 'select' && Array.isArray(field.options)) {
      const options = field.options.map(opt => `<option value="${opt}" ${opt === value ? 'selected' : ''}>${opt}</option>`).join('');
      wrapper.innerHTML = `
        <label class="form-label">${field.label}</label>
        <select class="form-select" name="${field.name}" required>
          ${options}
        </select>
      `;
    } else if (field.type === 'hidden') {
      wrapper.innerHTML = `<input type="hidden" name="${field.name}" value="${value}">`;
    } else {
      wrapper.innerHTML = `
        <label class="form-label">${field.label}</label>
        <input type="${field.type || 'text'}" class="form-control" name="${field.name}" value="${value}" ${field.required ? 'required' : ''}>
      `;
    }

    body.appendChild(wrapper);
  });

  form.onsubmit = e => {
    e.preventDefault();
    const formData = new FormData(form);
    const data = {};
    for (const [key, val] of formData.entries()) {
      data[key] = val;
    }
    onSubmit(data);
    modal.hide();
  };

  modal.show();
}

</script>


  <?php echo $this->renderSection("scripts"); ?>


</body>
</html>
