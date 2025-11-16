<?php echo $this->extend('dashboard/dashboard_layout')?>

<?php echo $this->section('content')?>
<div class="container">

<?php if (isset($is_list_view) && $is_list_view): ?>
    <div class="mb-3 d-flex justify-content-end">
      <button class="btn btn-success" onclick="openuserModal(null)">
        + Inserisci Nuova user
      </button>
    </div>

    <?php if (! empty($users)): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Gruppo</th>
                        <th style="width: 150px;">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <?php
                        // Recupera l'email principale (Identità)
                        $emailIdentity = $user->getEmailIdentity();
                        $email         = $emailIdentity ? $emailIdentity->secret : 'N/A';

                        // Recupera e formatta i gruppi
                        $groups     = $user->getGroups();
                        $groupNames = count($groups) > 0 ? implode(', ', $groups) : 'Nessun Gruppo';
                    ?>
                    <tr>
                        <td><?php echo esc($user->id)?></td>
                        <td><?php echo esc($user->username ?? 'N/A')?></td>
                        <td><?php echo esc($email)?></td>
                        <td><?php echo esc($groupNames)?></td>

                                <td class="text-center">
                                    <i class="fa-regular fa-pen-to-square text-primary"
                                       style="cursor: pointer;"
                                       title="Modifica/Visualizza"
                                       onclick="editUserModal(<?php echo htmlspecialchars(json_encode($user))?>)">
                                    </i>
                                </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Nessun utente trovato.</div>
    <?php endif; ?>
<?php endif; ?>
</div>

<?php echo $this->endSection()?>

<?php echo $this->section('scripts')?>
<script>

  function editUserModal(user) {
  openDynamicModal("Modifica Utente", [
    { name: "id", type: "hidden" },
    { name: "username", label: "Nome utente", required: true },
    { name: "email", label: "Email", type: "email", required: true },
    { name: "groups", label: "Gruppi (separati da virgola)" }
  ], function (data) {
    // Esegui POST via fetch
    fetch(`<?= base_url('users/update') ?>/${data.id}`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "<?= csrf_hash() ?>"
      },
      body: JSON.stringify(data)
    })
    .then(res => res.ok ? location.reload() : alert("Errore durante il salvataggio"))
    .catch(() => alert("Errore di rete"));
  }, user);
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
  function confirmDelete(userId) {
    if (confirm('Sei sicuro di voler cancellare questa user?')) {
      // Reindirizza alla rotta GET di eliminazione
      location.href = `<?php echo base_url('users/delete/')?>${userId}`;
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
<?php echo $this->endSection()?>