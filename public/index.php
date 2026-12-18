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
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
    ['prenom' => '', 'titre' => '', 'url' => '','urlgithub' =>''],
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
    <style>
        :root {
            --erable: #f4eee4;   /* fond : bois clair */
            --sciure: #e6dccb;   /* filets et survol */
            --chene: #9a7652;    /* bois moyen */
            --noyer: #3e2c20;    /* texte : bois sombre */
            --ecorce: #7a6656;   /* texte secondaire */
            --mousse: #56633f;   /* liens */
            --police: "Source Serif 4", Georgia, serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            margin: 0;
            font-family: var(--police);
            font-size: 1.125rem;
            line-height: 1.6;
            color: var(--noyer);
            background: var(--erable);
        }

        a { color: var(--mousse); text-underline-offset: 0.2em; text-decoration-thickness: 1px; }

        :focus-visible {
            outline: 2px solid var(--mousse);
            outline-offset: 3px;
        }

        .contenu {
            width: min(100% - 2.5rem, 52rem);
            margin-inline: auto;
        }

        /* En-tête */
        .entete {
            padding-block: clamp(3rem, 9vw, 6rem) clamp(2rem, 5vw, 3rem);
        }

        .entete__ecole {
            margin: 0 0 2.5rem;
            color: var(--ecorce);
            font-size: 1rem;
        }

        .entete h1 {
            margin: 0;
            font-weight: 400;
            font-size: clamp(2.25rem, 6vw, 3.75rem);
            line-height: 1.1;
            letter-spacing: -0.015em;
        }

        .entete__texte {
            max-width: 36rem;
            margin: 1.25rem 0 0;
            color: var(--ecorce);
        }

        /* Jauge : une latte par stagiaire, en chêne quand le site est en ligne */
        .jauge {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            font-size: 0.9375rem;
            color: var(--ecorce);
        }

        .jauge ol {
            display: flex;
            gap: 3px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .jauge li {
            width: 0.5rem;
            height: 1.25rem;
            background: var(--sciure);
        }

        .jauge li.pleine { background: var(--chene); }

        /* Liste des sites : une ligne par site, toute la ligne est cliquable */
        .sites {
            padding-block: 1rem clamp(3rem, 8vw, 5rem);
        }

        .sites h2 {
            margin: 0 0 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            color: var(--ecorce);
        }

        .liste {
            margin: 0;
            padding: 0;
            list-style: none;
            border-top: 1px solid var(--chene);
        }

        .liste li { border-bottom: 1px solid var(--sciure); }

        .site {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: baseline;
            gap: 0.125rem 2rem;
            padding: 1.1rem 0.75rem;
            margin-inline: -0.75rem;
            color: var(--noyer);
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        /* Site en ligne : le lien du titre couvre toute la ligne (pseudo-élément),
           ce qui permet d'ajouter le lien GitHub sans imbriquer deux liens */
        .site--en-ligne { position: relative; }

        .site__lien {
            color: inherit;
            text-decoration: none;
        }

        .site__lien::after {
            content: "";
            position: absolute;
            inset: 0;
        }

        .site__lien:focus-visible { outline: none; }

        .site__lien:focus-visible::after { outline: 2px solid var(--mousse); }

        /* Ligne avec miniature : miniature | textes | domaine */
        .site--miniature {
            grid-template-columns: 10rem 1fr auto;
            align-items: start;
            column-gap: 1.5rem;
        }

        .site--miniature > * { grid-column: 2; }

        .site__miniature {
            grid-column: 1;
            grid-row: 1 / span 3;
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            object-position: top;
            border: 1px solid var(--sciure);
            background: var(--sciure);
            transition: border-color 0.15s ease;
        }

        .site--en-ligne:hover .site__miniature,
        .site--en-ligne:has(.site__lien:focus-visible) .site__miniature { border-color: var(--chene); }

        .site--miniature .site__liens {
            grid-column: 3;
            grid-row: 1 / span 2;
        }

        /* Description : sur toute la largeur restante, sous le titre et le domaine */
        .site__description {
            grid-column: 1 / -1;
            margin-top: 0.35rem;
            color: var(--ecorce);
            font-size: 1rem;
            line-height: 1.5;
        }

        .site--miniature .site__auteur {
            grid-column: 2;
            grid-row: 2;
        }

        .site--miniature .site__description {
            grid-column: 2 / -1;
            grid-row: 3;
        }

        .site__titre {
            font-size: clamp(1.375rem, 3vw, 1.75rem);
            font-weight: 600;
            line-height: 1.2;
        }

        .site__auteur {
            grid-column: 1;
            color: var(--ecorce);
            font-size: 1rem;
            font-style: italic;
        }

        .site__auteur strong { font-weight: 400; }

        /* Colonne de droite : domaine du site et lien vers le code sur GitHub */
        .site__liens {
            grid-column: 2;
            grid-row: 1 / span 2;
            align-self: center;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }

        .site__domaine {
            font-size: 0.9375rem;
            color: var(--mousse);
            white-space: nowrap;
        }

        /* Au-dessus du lien qui couvre la ligne, pour rester cliquable */
        .site__github {
            position: relative;
            z-index: 1;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .site--en-ligne:hover,
        .site--en-ligne:has(.site__lien:focus-visible) { background: var(--sciure); }

        .site--en-ligne:hover .site__domaine,
        .site--en-ligne:has(.site__lien:focus-visible) .site__domaine { text-decoration: underline; }

        .site--attente .site__titre {
            color: var(--ecorce);
            font-weight: 400;
        }

        .site--attente .site__domaine { color: var(--ecorce); }

        /* Informations techniques sur l'hébergement, sous le titre */
        .infos {
            margin-top: 1rem;
            color: var(--ecorce);
            font-size: 0.9375rem;
            line-height: 1.5;
        }

        .infos p { margin: 0; }

        @media (max-width: 36rem) {
            .site { grid-template-columns: 1fr; }
            .site__liens { grid-column: 1; grid-row: auto; align-items: flex-start; }
            .site--miniature > *,
            .site--miniature .site__liens,
            .site--miniature .site__auteur,
            .site--miniature .site__description,
            .site__miniature { grid-column: 1; grid-row: auto; }
            .site__miniature { margin-bottom: 0.75rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .site, .site__miniature { transition: none; }
        }
    </style>
</head>
<body>
    <header class="entete">
        <div class="contenu">
            <p class="entete__ecole"><a href="https://www.cf2m.be/" target="_blank" rel="noopener">CF2M</a>, stagiaires Web 2026</p>
            <h1>Les TFE de nos stagiaires 2026</h1>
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
                Chaque stagiaire a conçu, développé et mis en ligne son propre site.
                Voici leurs travaux, hébergés sur cf2m.tech.
            </p>

        </div>
    </header>

    <main class="sites">
        <div class="contenu">
            <h2>Les sites</h2>
            <ul class="liste">
                <?php foreach ($enLigne as $s): ?>
                    <li>
                        <?php $image = miniature($s['url']); ?>
                        <div class="site site--en-ligne<?= $image !== null ? ' site--miniature' : '' ?>">
                            <?php if ($image !== null): ?>
                                <img class="site__miniature" src="<?= e($image) ?>"
                                     width="640" height="400" loading="lazy" alt="">
                            <?php endif; ?>
                            <a class="site__titre site__lien" href="<?= e($s['url']) ?>" target="_blank">Site -> <?= e($s['titre']) ?></a>
                            <span class="site__auteur">par <strong><?= e($s['prenom']) ?></strong></span>
                            <span class="site__description">Création d'un site d'e-commerce factice sur les instruments de musique en Symfony avec les agents Claudes et autres IA</span>
                            <span class="site__liens">
                                <span class="site__domaine"><?= e(domaine($s['url'])) ?></span>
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
