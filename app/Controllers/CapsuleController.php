<?php
namespace App\Controllers;

use App\Models\CapsuleModel;
use App\Models\ThemeModel;

class CapsuleController
{
    // Le mur des capsules avec ses deux filtres.
    public function index(): void
    {
        $capsuleModel = new CapsuleModel();

        $etat = $_GET['etat'] ?? '';
        $destinataire = trim($_GET['destinataire'] ?? '');

        // on appelle la bonne méthode selon l'état choisi
        if ($etat === 'ouverte') {
            $capsules = $capsuleModel->findOuvertes($destinataire);
        } elseif ($etat === 'scellee') {
            $capsules = $capsuleModel->findScellees($destinataire);
        } else {
            $capsules = $capsuleModel->findAll($destinataire);
        }

        render(
            'capsules/index',
            [
                'capsules' => $capsules,
                'etat' => $etat,
                'destinataire' => $destinataire,
                'title' => 'Le mur des capsules'
            ]
        );
    }

    // Une seule capsule.
    public function show(): void
    {
        $idCapsule = (int) ($_GET['id'] ?? 0);

        $capsuleModel = new CapsuleModel();
        $capsule = $capsuleModel->findById($idCapsule);

        // si le numéro n'existe pas on affiche la page 404
        if (!$capsule) {
            page404();
        } else {
            render(
                'capsules/detail',
                [
                    'capsule' => $capsule,
                    'title' => $capsule['titre']
                ]
            );
        }
    }

    // Affiche le formulaire et enregistre la capsule.
    public function create(): void
    {
        $themeModel = new ThemeModel();
        $themes = $themeModel->findAll();

        $erreur = '';

        // on récupère le formulaire (chaîne vide s'il n'a pas été envoyé)
        $titre = trim($_POST['titre'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        $destinataire = trim($_POST['destinataire'] ?? '');
        $idTheme = (int) ($_POST['id_theme'] ?? 0);
        $dateCreationInput = $_POST['date_creation'] ?? date('Y-m-d'); // aujourd'hui par défaut
        $dateInput = $_POST['date_ouverture'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // on transforme les dates en nombres pour pouvoir les comparer
            $dateCreation = strtotime($dateCreationInput);
            $dateOuverture = strtotime($dateInput);

            if ($titre === '' || $message === '' || $auteur === '' || $destinataire === '') {
                $erreur = "Le titre, le message, l'auteur et le destinataire sont obligatoires.";
            } elseif (!$themeModel->findById($idTheme)) {
                $erreur = 'Choisissez un thème.';
            } elseif ($dateCreation === false || date('Y-m-d', $dateCreation) !== $dateCreationInput) {
                $erreur = 'Choisissez une date de création valide.';
            } elseif ($dateOuverture === false || date('Y-m-d', $dateOuverture) !== $dateInput) {
                $erreur = "Choisissez une date d'ouverture valide.";
            } elseif ($dateOuverture <= $dateCreation) {
                $erreur = "La date d'ouverture doit être après la date de création.";
            } else {
                $capsuleModel = new CapsuleModel();
                $idCapsule = $capsuleModel->create($titre, $message, $auteur, $destinataire, $dateCreationInput, $dateInput, $idTheme);

                // redirection : recharger la page ne crée pas la capsule deux fois
                header('Location: index.php?page=detail&id=' . $idCapsule);
                exit;
            }
        }

        render(
            'capsules/form',
            [
                'themes' => $themes,
                'erreur' => $erreur,
                'titre' => $titre,
                'message' => $message,
                'auteur' => $auteur,
                'destinataire' => $destinataire,
                'idTheme' => $idTheme,
                'dateCreationInput' => $dateCreationInput,
                'dateInput' => $dateInput,
                'title' => 'Sceller une capsule'
            ]
        );
    }
}
