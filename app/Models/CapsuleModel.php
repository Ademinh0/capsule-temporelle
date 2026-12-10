<?php
namespace App\Models;
use PDO;

class CapsuleModel
{
    // Récupère toutes les capsules d'un destinataire.
    // Grâce aux % autour du mot, une recherche vide affiche tout le monde.
    public function findAll(string $destinataire = ''): array
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'SELECT *
                FROM capsule c
                JOIN theme t ON c.id_theme = t.id_theme
                WHERE c.destinataire LIKE :destinataire
                ORDER BY c.date_ouverture ASC';

        $stmt = $pdo->prepare($sql);
        $mot = '%' . $destinataire . '%';
        $stmt->bindValue(':destinataire', $mot, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Les capsules ouvertes : la date d'ouverture est aujourd'hui ou avant.
    public function findOuvertes(string $destinataire = ''): array
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'SELECT *
                FROM capsule c
                JOIN theme t ON c.id_theme = t.id_theme
                WHERE c.destinataire LIKE :destinataire
                AND c.date_ouverture <= :aujourdhui
                ORDER BY c.date_ouverture ASC';

        $stmt = $pdo->prepare($sql);
        $mot = '%' . $destinataire . '%';
        $stmt->bindValue(':destinataire', $mot, PDO::PARAM_STR);
        $stmt->bindValue(':aujourdhui', date('Y-m-d'), PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Les capsules scellées : la date d'ouverture n'est pas encore arrivée.
    public function findScellees(string $destinataire = ''): array
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'SELECT *
                FROM capsule c
                JOIN theme t ON c.id_theme = t.id_theme
                WHERE c.destinataire LIKE :destinataire
                AND c.date_ouverture > :aujourdhui
                ORDER BY c.date_ouverture ASC';

        $stmt = $pdo->prepare($sql);
        $mot = '%' . $destinataire . '%';
        $stmt->bindValue(':destinataire', $mot, PDO::PARAM_STR);
        $stmt->bindValue(':aujourdhui', date('Y-m-d'), PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Une seule capsule, ou false si le numéro n'existe pas.
    public function findById(int $idCapsule)
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'SELECT *
                FROM capsule c
                JOIN theme t ON c.id_theme = t.id_theme
                WHERE c.id_capsule = :id_capsule';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_capsule', $idCapsule, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Enregistre une capsule et renvoie son numéro.
    public function create(string $titre, string $message, string $auteur, string $destinataire, string $dateCreation, string $dateOuverture, int $idTheme): int
    {
        $pdo = Database::getInstance()->getConnexion();

        $sql = 'INSERT INTO capsule (titre, message, auteur, destinataire, date_creation, date_ouverture, id_theme)
                VALUES (:titre, :message, :auteur, :destinataire, :date_creation, :date_ouverture, :id_theme)';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':message', $message, PDO::PARAM_STR);
        $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);
        $stmt->bindValue(':destinataire', $destinataire, PDO::PARAM_STR);
        $stmt->bindValue(':date_creation', $dateCreation, PDO::PARAM_STR);
        $stmt->bindValue(':date_ouverture', $dateOuverture, PDO::PARAM_STR);
        $stmt->bindValue(':id_theme', $idTheme, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $pdo->lastInsertId();
    }
}
