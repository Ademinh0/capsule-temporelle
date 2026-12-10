<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AccueilController;
use App\Controllers\CapsuleController;

date_default_timezone_set('Europe/Paris'); // sinon PHP est à l'heure UTC et "aujourd'hui" peut être faux la nuit

$accueilController = new AccueilController();
$capsuleController = new CapsuleController();

// On récupère la page demandée, sinon on affiche l'accueil.
$page = $_GET['page'] ?? 'accueil';

// Point d'entrée unique : match() appelle le bon contrôleur.
match ($page) {
    'accueil' => $accueilController->index(),
    'mur'     => $capsuleController->index(),  // le mur et ses filtres
    'detail'  => $capsuleController->show(),   // une seule capsule
    'creer'   => $capsuleController->create(), // formulaire de création
    default   => page404(),
};
