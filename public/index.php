<?php
// Page de test : vérifie que nginx transmet bien les requêtes à PHP-FPM
declare(strict_types=1);
for($i=1;$i<=100;$i++) {
    try {
        $hasard[] = bin2hex(random_bytes(128));
    } catch (\Random\RandomException $e) {
        die($e->getMessage());
    }
}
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
    <h2>100x bin2hex(random_bytes(64))</h2>
    <p><?php
        foreach($hasard as $h) {
            echo $h."<br>";
        }
        ?></p>
</body>
</html>
