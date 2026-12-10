<?php

//render(), page404(), classeTheme(), tempsRestant()

// charger la vue demandée puis l'insère dans layout.php
function render(string $vue, array $donnees = [])
{
    extract($donnees);

    ob_start();
    require __DIR__ . '/../views/' . $vue . '.php';
    $contenu = ob_get_clean();

    require __DIR__ . '/../views/layout.php';
}

function page404(): void
{
    http_response_code(404);
    render('erreur404', ['title' => 'Introuvable']);
}

// la classe SCSS qui correspond à chaque thème
function classeTheme(string $nom): string
{
    return match ($nom) {
        'Souvenir' => 'souvenir',
        'Objectif' => 'objectif',
        'Humour'   => 'humour',
        'Défi'     => 'defi',
    };
}

// temps lisible : "dans 1 an", "dans 3 mois", "dans 12 jours"
function tempsRestant(string $dateOuverture): string
{
    // différence entre midi le jour d'ouverture et aujourd'hui à minuit (midi évite de perdre un jour au changement d'heure)
    $secondes = strtotime($dateOuverture . ' 12:00') - strtotime(date('Y-m-d'));
    $jours = (int) ($secondes / 86400); // 86400 secondes dans une journée

    if ($jours >= 365) {
        $ans = (int) ($jours / 365);
        return 'dans ' . $ans . ($ans > 1 ? ' ans' : ' an');
    }

    if ($jours >= 30) {
        return 'dans ' . (int) ($jours / 30) . ' mois';
    }

    return 'dans ' . $jours . ($jours > 1 ? ' jours' : ' jour');
}
