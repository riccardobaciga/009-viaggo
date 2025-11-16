<?= $this->extend('dashboard/dashboard_layout') ?>

<?= $this->section('content') ?>
<div class="container">


<?php if (isset($is_list_view) && $is_list_view): ?>
    <div class="mb-3 d-flex justify-content-end">
      <button class="btn btn-success" onclick="openTripModal(null)">
        + Inserisci Nuova Trip
      </button>
    </div>

    <?php if (!empty($trips)): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Data Inizio</th>
                    <th>Data Fine</th>
                    <th style="width: 30px;"></th> 
                    <th style="width: 30px;"></th> 
                    <th style="width: 30px;"></th> 
                  </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $t): ?>
                <tr>
                    <td><?= esc($t['id']) ?></td>
                    <td><?= esc($t['trip_name']) ?></td>
                    <td><?= esc($t['start_date']) ?></td>
                    <td><?= esc($t['end_date']) ?></td>
                    <td class="text-center">
                       <a href="<?= base_url('espenses/trip/') . esc($t['id']) ?>">
                        <i class="fa-solid fa-cash-register text-danger"
                           style="cursor: pointer;"
                           title="Modifica/Visualizza"
                           onclick="openTripModal(<?= $t['id'] ?>, <?= htmlspecialchars(json_encode($t)) ?>)">
                        </i>
                        </a>
                    </td>
                    <td class="text-center">
                       <a href="<?= base_url('links/trip/') . esc($t['id']) ?>">
                        <i class="fa-solid fa-link text-secondary"
                           style="cursor: pointer;"
                           title="Modifica/Visualizza"
                           onclick="openTripModal(<?= $t['id'] ?>, <?= htmlspecialchars(json_encode($t)) ?>)">
                        </i>
                      </a>
                    </td>
                    <td class="text-center">
                        <i class="fa-regular fa-pen-to-square text-primary"
                           style="cursor: pointer;"
                           title="Modifica/Visualizza"
                           onclick="openTripModal(<?= $t['id'] ?>, <?= htmlspecialchars(json_encode($t)) ?>)">
                        </i>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="alert alert-warning">Nessuna gita (trip) trovata.</div>
    <?php endif; ?>

<?php else: ?>
    <p>
        Caricamento dati per la modale. Usa il pulsante sotto per aprire la modale con i dati della Trip ID: **<?= $trip['id'] ?? 'NULL' ?>**.
    </p>
    <?php if (!empty($trip['id'])): ?>
        <button class="btn btn-primary" onclick="openTripModal(<?= (int)$trip['id'] ?>, <?= htmlspecialchars(json_encode($trip)) ?>)">
          Apri Modale Dettagli
        </button>
    <?php endif; ?>
<?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  
  // Funzione principale per preparare e aprire la modale
  // Accetta `initialData` per evitare una chiamata AJAX per ogni Modifica
  function openTripModal(tripId, initialData = {}) {
    
    // Se tripId è null o la Modale viene chiamata da `trips/view` senza ID
    const isNew = tripId === null || initialData.id === null;
    
    const fields = [
      { name: 'trip_name', label: 'Nome Trip', type: 'text', required: true },
      { name: 'description', label: 'Descrizione', type: 'text' },
      { name: 'start_date', label: 'Data Inizio', type: 'date' },
      { name: 'end_date', label: 'Data Fine', type: 'date' },
      { name: 'status', label: 'Stato', type: 'select', options: ['Pianificata', 'Attiva', 'Completata'] },
      { name: 'id', label: 'ID', type: 'hidden' }
    ];

    let title;
    let onSubmitFunction;
    let currentData = isNew ? {} : initialData;

    if (!isNew) {
      title = `Modifica Trip: ${currentData.trip_name}`;
      onSubmitFunction = function(data) {
        const updateUrl = `<?= base_url('trips/update/') ?>${currentData.id}`;
        sendForm(updateUrl, data);
      };
      // Aggiunge il bottone di cancellazione solo se stiamo modificando
      const deleteButton = `<button type="button" class="btn btn-danger me-auto" onclick="confirmDelete(${currentData.id})">Cancella</button>`;
      // Inserisce il pulsante nel footer della modale (prima del pulsante Annulla/Salva)
      document.querySelector('#dynamicModalForm .modal-footer').insertAdjacentHTML('afterbegin', deleteButton);
      
    } else {
      title = 'Inserisci Nuova Trip';
      onSubmitFunction = function(data) {
        const createUrl = `<?= base_url('trips/create') ?>`;
        sendForm(createUrl, data);
      };
    }
    
    // Chiama la funzione openDynamicModal dal layout.php
    openDynamicModal(title, fields, onSubmitFunction, currentData);
  }

  // Funzione per simulare l'invio del form tramite POST
  function sendForm(url, data) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    for (const key in data) {
        if (data.hasOwnProperty(key)) {
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = key;
            hiddenField.value = data[key];
            form.appendChild(hiddenField);
        }
    }
    document.body.appendChild(form);
    form.submit();
  }
  
  // Funzione per la cancellazione con conferma
  function confirmDelete(tripId) {
    if (confirm('Sei sicuro di voler cancellare questa trip?')) {
      // Reindirizza alla rotta GET di eliminazione
      location.href = `<?= base_url('trips/delete/') ?>${tripId}`;
    }
  }

  // Pulisci il pulsante di cancellazione quando la modale viene chiusa
  document.getElementById('dynamicModal').addEventListener('hidden.bs.modal', function () {
      const deleteBtn = document.querySelector('#dynamicModalForm .modal-footer .btn-danger');
      if (deleteBtn) {
          deleteBtn.remove();
      }
  });

</script>
<?= $this->endSection() ?>