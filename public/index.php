<?php
// Page de test : vérifie que nginx transmet bien les requêtes à PHP-FPM
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>deploy.cf2m.tech</title>
</head>
<body>
    <h1>deploy.cf2m.tech</h1>
    <p>PHP <?= htmlspecialchars(PHP_VERSION) ?> fonctionne derrière nginx.</p>
</body>
</html>
