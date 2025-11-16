<?php

use CodeIgniter\Shield\Authentication\Passwords\Password;

require_once '../vendor/autoload.php'; // Assicurati che Shield sia installato via Composer

$hashedPassword = '';
$input = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['input'] ?? '';
    if (!empty($input)) {
        $passwordService = new Password();
        $hashedPassword = $passwordService->hash($input);
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Generatore Password Shield CI4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">🔐 Generatore di Password compatibili con Shield CI4</h2>
    <form method="post" class="mb-3">
        <div class="mb-3">
            <label for="input" class="form-label">Inserisci la stringa</label>
            <input type="text" class="form-control" id="input" name="input" value="<?= htmlspecialchars($input) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Genera Password</button>
    </form>

    <?php if ($hashedPassword): ?>
        <div class="alert alert-success">
            <strong>Password hash generato:</strong><br>
            <code><?= htmlspecialchars($hashedPassword) ?></code>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
