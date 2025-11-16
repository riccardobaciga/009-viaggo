<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Generatore Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">🔐 Generatore di Password compatibili con Shield CI4</h2>

    <form method="post">
        <div class="mb-3">
            <label for="password" class="form-label">Inserisci la password</label>
            <input type="text" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Genera</button>
    </form>

<?php if (isset($hashed)): ?>
    <div class="alert alert-success mt-4">
        <strong>Hash generato:</strong>
        <div class="input-group mt-2">
            <input type="text" class="form-control" id="generatedHash" value="<?= esc($hashed) ?>" readonly>
            <button class="btn btn-outline-secondary" type="button" onclick="copyHash()">📋 Copia</button>
        </div>
        <div id="copyFeedback" class="form-text text-success mt-1" style="display: none;">✅ Copiato negli appunti!</div>
    </div>
<?php endif; ?>

    <script>
        function copyHash() {
            const hashInput = document.getElementById('generatedHash');
            hashInput.select();
            hashInput.setSelectionRange(0, 99999); // Per dispositivi mobili

            navigator.clipboard.writeText(hashInput.value).then(() => {
                const feedback = document.getElementById('copyFeedback');
                feedback.style.display = 'block';
                setTimeout(() => {
                    feedback.style.display = 'none';
                }, 2000);
            });
        }
    </script>
</div>
</body>
</html>
