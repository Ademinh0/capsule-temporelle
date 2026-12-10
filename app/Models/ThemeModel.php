<?php
namespace App\Models;
use PDO;

class ThemeModel
{
    // Les thèmes proposés dans le formulaire.
    public function findAll(): array
    {
        $pdo = Database::getInstance()->getConnexion();
        $sql = 'SELECT * FROM theme ORDER BY id_theme';

        return $pdo->query($sql)->fetchAll();
    }

    // Un thème, ou false s'il n'existe pas.
    public function findById(int $idTheme)
    {
        $pdo = Database::getInstance()->getConnexion();
        $sql = 'SELECT * FROM theme WHERE id_theme = :id_theme';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_theme', $idTheme, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }
}
