<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="header">
    <div class="conteneur">
      <a class="logo" href="index.php">
        Capsule temporelle
      </a>
      <nav>
        <ul>
          <li><a href="index.php" class="lien_accueil">Accueil</a></li>
          <li><a href="index.php?page=mur" class="lien_mur">Le mur</a></li>
          <li><a href="index.php?page=creer" class="bouton_blanc lien_creer">Sceller une capsule</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <?=$contenu ?>
  </main>

  <footer class="footer">
    <div class="conteneur_colonnes">
      <div>
        <p class="titre">Capsule temporelle</p>
        <p>Écris un message à quelqu'un et choisis la date à laquelle il pourra l'ouvrir.</p>
      </div>
    </div>
    <div class="conteneur">
      <p class="copyright">© 2026 La Capsule temporelle · Projet pédagogique, données fictives</p>
    </div>
  </footer>
</body>
</html>
