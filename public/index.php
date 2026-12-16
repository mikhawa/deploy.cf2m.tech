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
    <p>Dokploy sur Ubuntu 24.04, <a href="https://www.hostinger.com/vps-hosting?REFERRALCODE=1MICHAEL30" target="_blank">kvm 2 Hostinger</a></p>
    <h2>Stagiaires Web 2026</h2>
    <p><a href="https://julia.cf2m.tech/" target="_blank">Souffle & Anche</a> Par Juilia</p>
    <p><a href="https://robin.cf2m.tech/" target="_blank">L'Âme & l'Archet</a> Par Robin</p>
    <hr>
    <p><a href="https://matomo.cf2m.tech/index.php?module=MultiSites&action=index&idSite=1&period=day&date=yesterday" target="_blank">Statistiques via</a> Matomo</p>
    <h2>100x bin2hex(random_bytes(128))</h2>
    <p><?php
        foreach($hasard as $h) {
            echo $h."<br>";
        }
        ?></p>
    <!-- Matomo -->
<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//matomo.cf2m.tech/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

</body>
</html>
