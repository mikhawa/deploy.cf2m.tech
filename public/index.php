<?php
// Page d'accueil : présente les sites des stagiaires Web 2026 du CF2M
declare(strict_types=1);

/**
 * Les 13 stagiaires de la promotion.
 * Pour ajouter un site : remplir 'titre' et 'url' (et 'prenom' si besoin).
 * Une entrée sans 'url' s'affiche comme « en préparation ».
 */
$stagiaires = [
    ['prenom' => 'Julia', 'titre' => 'Souffle & Anche',  'url' => 'https://julia.cf2m.tech/', 'urlgithub' => 'https://github.com/julia-dm/TP-instruments-a-vent'],
    ['prenom' => 'Robin', 'titre' => "L'Âme & l'Archet", 'url' => 'https://robin.cf2m.tech/', 'urlgithub' => 'https://github.com/KukichaBXL/TP-Instrument-corde-frott-e'],
    ['prenom' => 'Laetitia', 'titre' => 'Maison Clavier', 'url' => 'https://laetitia.cf2m.tech/', 'urlgithub' => 'https://github.com/LaetitiaBraun/SymClaude'],
    ['prenom' => 'Irina', 'titre' => 'Souffle des Carpates', 'url' => 'https://irina.cf2m.tech/', 'urlgithub' => 'https://github.com/iren-savastre/TP-WEB2026-Symfony-With-Claude'],
    ['prenom' => 'Eiji', 'titre' => 'Médiator', 'url' => 'https://eiji.cf2m.tech/','urlgithub' =>'https://github.com/eiji-hbrs/Mediator'],
    ['prenom' => 'Raphaël', 'titre' => 'Sylphéa L\'art du souffle', 'url' => 'https://raphael.cf2m.tech/','urlgithub' =>'https://github.com/raphaeldebot/SymClaude-mika'],
    ['prenom' => 'Bruce', 'titre' => 'Maison Lutherie', 'url' => 'https://bruce.cf2m.tech/','urlgithub' =>'https://github.com/Bruce-Wuthrich/Instrument_TI'],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
];

// Les sites en ligne d'abord (triés par prénom), puis les places en préparation
$enLigne = array_values(array_filter($stagiaires, fn(array $s): bool => $s['url'] !== ''));
$enPreparation = array_values(array_filter($stagiaires, fn(array $s): bool => $s['url'] === ''));
usort($enLigne, fn(array $a, array $b): int => strcoll($a['prenom'], $b['prenom']));

$total = count($stagiaires);
$nbEnLigne = count($enLigne);

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function domaine(string $url): string
{
    return (string) parse_url($url, PHP_URL_HOST);
}

/**
 * Chemin de la miniature d'un site : public/img/miniatures/<sous-domaine>.png,
 * générée par scripts/miniatures.sh (capture d'écran avec Chromium).
 * Les sites des stagiaires interdisent l'affichage en iframe (X-Frame-Options), d'où une capture.
 * Renvoie null si la miniature n'a pas encore été générée.
 */
function miniature(string $url): ?string
{
    $nom = explode('.', domaine($url))[0];
    $chemin = 'img/miniatures/' . $nom . '.png';

    return is_file(__DIR__ . '/' . $chemin) ? '/' . $chemin : null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="img/logo.png" />
    <title>Stagiaires Web 2026 · CF2M</title>
    <meta name="description" content="Les sites réalisés par les <?= $total ?> stagiaires de la formation Web 2026 du CF2M.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=source-serif-4:400,400i,600&display=swap">
    <!-- ?v= : date de modification du fichier, pour contourner le cache nginx de 30 jours -->
    <link rel="stylesheet" href="/css/my.css?v=<?= bin2hex(random_bytes(8)) ?>">
</head>
<body>
    <header class="entete">
        <div class="contenu">
            <p class="entete__ecole"><a href="https://www.cf2m.be/" target="_blank" rel="noopener">CF2M</a>, stagiaires Web 2026</p>
            <h1>Les TFE de nos stagiaires Web Developer Full Stack 2026</h1>
            <div class="infos">
                <p>
                    Servi par PHP <?= e(PHP_VERSION) ?> et nginx, déployé avec Dokploy sur Ubuntu 24.04
                    (<a href="https://www.hostinger.com/vps-hosting?REFERRALCODE=1MICHAEL30" target="_blank" rel="noopener">VPS KVM 2 Hostinger</a>).
                </p>
                <hr>
                <p>
                    <a href="https://matomo.cf2m.tech/index.php?module=MultiSites&action=index&idSite=1&period=day&date=today" target="_blank" rel="noopener">Voir les statistiques de visite</a> (<b>Matomo</b>  | PHP | MySQL | Javascript)
                    <hr>
                    <a href="https://muffet.cf2m.tech/" target="_blank">Voir l'utilisation serveur</a> (<b>Muffet</b> | GO | Bash | log to JSON | JavaScript)
                    
                </p>
                <hr>
            </div>
            <p class="entete__texte">
                Chaque stagiaire a conçu, développé et mis en ligne ses propres sites.
                Voici leurs travaux, hébergés sur cf2m.tech.
            </p>
        </div>
    </header>

    <main class="sites">
        <div class="contenu">
            <h2 id="tp1">TFE 1 | Site e-commerce PHP/SQL complet sur les instruments de musique</h2>
            <h3>Stack Symfony 7.4 LTS, Doctrine, Symfony UX et EasyAdmin dans un environnement Docker en pilotant le projet avec Claude Code</h3>
            <p>Les apprenants Webdev 2026 du CF2m construisent, en pilotant Claude Code (voir le <a href="https://github.com/mikhawa/Cours-Claude-Code-novembre-2026/blob/main/README.md" target="_blank" rel="noopener">cours Claude Code de novembre 2026</a>), un site e-commerce factice d'instruments de musique en Symfony 7.4 LTS (voir le <a href="https://github.com/mikhawa/Symfony-7.4-LTS#menu-de-navigation" target="_blank" rel="noopener">cours Symfony-7.4-LTS de novembre 2026</a>).<br> Le site est un bac à sable : le code vise la qualité production, mais paiement, expédition et emails sont simulés. TFE du 30 novembre 2026 au 14 décembre 2026</p>
            <ul class="liste">
                <?php foreach ($enLigne as $s): ?>
                    <li>
                        <?php $image = miniature($s['url']); ?>
                        <div class="site site--en-ligne<?= $image !== null ? ' site--miniature' : '' ?>">
                            <?php if ($image !== null): ?>
                                <img class="site__miniature" src="<?= e($image) ?>"
                                     width="640" height="400" loading="lazy" alt="">
                            <?php endif; ?>
                            <a class="site__titre site__lien" href="<?= e($s['url']) ?>" target="_blank"><?= e($s['titre']) ?></a>
                            <span class="site__auteur">par <strong><?= e($s['prenom']) ?></strong></span>
                            <span class="site__description">Création d'un site d'e-commerce factice sur les instruments de musique en Symfony avec les agents Claudes et autres IA</span>
                            <span class="site__liens">
                                <span class="site__domaine">https://<?= e(domaine($s['url'])) ?></span>
                                <?php if (($s['urlgithub'] ?? '') !== ''): ?>
                                    <a class="site__github" href="<?= e($s['urlgithub']) ?>" target="_blank" rel="noopener">Code du projet <img src="img/github.png" alt='github' width="16" height="16" ></a>
                                <?php endif; ?>
                            </span>
                        </div>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($enPreparation as $s): ?>
                    <li>
                        <div class="site site--attente">
                            <span class="site__titre"><?= $s['titre'] !== '' ? e($s['titre']) : 'Site à venir' ?></span>
                            <span class="site__auteur"><?= $s['prenom'] !== '' ? 'par <strong>' . e($s['prenom']) . '</strong>' : 'Stagiaire de la promotion 2026' ?></span>
                            <span class="site__domaine">En préparation</span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <br>
            <hr>
            <p>
                Formateur en développement Web <a href="https://www.michaeljpitz.com/" target="_blank">Michaël J. Pitz</a> pour le <a href="https://www.cf2m.be/" target="_blank" rel="noopener">CF2M</a>,<br> Architecte Senior Full-Stack PHP/Symfony · JS · SQL | Tech Lead & AI Engineering
            </p>
        </div>
    </main>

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
