<?= $this->extend('dashboard/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="container">

    <?php if (isset($is_list_view) && $is_list_view): ?>
        <div class="mb-3 d-flex justify-content-end">
            <button class="btn btn-success" onclick="openTrackModal(null)"> + Inserisci Nuova Traccia </button>
        </div>

        <?php if (!empty($tracks)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome Traccia</th>
                            <th>Link GPX</th>
                            <th>Data Creazione</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tracks as $t): ?>
                            <tr>
                                <td><?= esc($t['id']) ?></td>
                                <td><?= esc($t['track_name']) ?></td>
                                <td><a href="<?= base_url('tracks/gpx/') . esc($t['id']) ?>">Visualizza GPX</a></td>
                                
                                <td><?= esc($t['created_at']) ?></td>
                                <td class="text-center">
                                    <i class="fa-regular fa-pen-to-square text-primary"
                                       style="cursor: pointer;"
                                       title="Modifica/Visualizza"
                                       onclick="openTrackModal(<?= $t['id'] ?>, <?= htmlspecialchars(json_encode($t)) ?>)">
                                    </i>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Nessuna traccia trovata.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openTrackModal(trackId, initialData = {}) {
    const isNew = trackId === null || initialData.id === null;

    const fields = [
        { name: 'track_name', label: 'Nome Traccia', type: 'text', required: true },
        { name: 'gpx_link', label: 'Link GPX', type: 'url' },
        { name: 'id', label: 'ID', type: 'hidden' },
    ];

    let title;
    let onSubmitFunction;
    let currentData = isNew ? {} : initialData;

    if (!isNew) {
        title = `Modifica Traccia: ${currentData.track_name}`;
        onSubmitFunction = function(data) {
            const updateUrl = `<?= base_url('tracks/update/') ?>${currentData.id}`;
            sendForm(updateUrl, data);
        };

        const deleteButton = `<button type="button" class="btn btn-danger me-auto" onclick="confirmDelete(${currentData.id})">Cancella</button>`;
        document.querySelector('#dynamicModalForm .modal-footer').insertAdjacentHTML('afterbegin', deleteButton);
    } else {
        title = 'Inserisci Nuova Traccia';
        onSubmitFunction = function(data) {
            const createUrl = `<?= base_url('tracks/create') ?>`;
            sendForm(createUrl, data);
        };
    }

    openDynamicModal(title, fields, onSubmitFunction, currentData);
}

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

function confirmDelete(trackId) {
    if (confirm('Sei sicuro di voler cancellare questa traccia?')) {
        location.href = `<?= base_url('tracks/delete/') ?>${trackId}`;
    }
}

// Pulisce il pulsante di cancellazione quando la modale viene chiusa
const dynamicModal = document.getElementById('dynamicModal');
dynamicModal.addEventListener('hidden.bs.modal', function () {
    const deleteBtn = document.querySelector('#dynamicModalForm .modal-footer .btn-danger');
    if (deleteBtn) {
        deleteBtn.remove();
    }
});
</script>
<?= $this->endSection() ?>