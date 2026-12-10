    <section>
      <div class="conteneur">
        <h1>Le mur des capsules</h1>
        <p>Les capsules sombres sont scellées : leur message est caché. Les capsules blanches sont ouvertes.</p>

        <!-- filtres en GET : ils restent dans l'URL, le champ caché indique la page -->
        <form class="filtres" action="index.php" method="get">
          <input type="hidden" name="page" value="mur">
          <div class="ligne">
            <div class="champ">
              <label for="etat">État</label>
              <!-- choisir un état envoie le formulaire tout de suite -->
              <select id="etat" name="etat" onchange="this.form.submit()">
                <option value="">Toutes</option>
                <option value="ouverte" <?= $etat === 'ouverte' ? 'selected' : '' ?>>Ouvertes</option>
                <option value="scellee" <?= $etat === 'scellee' ? 'selected' : '' ?>>Scellées</option>
              </select>
            </div>
            <div class="champ">
              <label for="destinataire">Destinataire</label>
              <input type="text" id="destinataire" name="destinataire" value="<?= htmlspecialchars($destinataire) ?>">
            </div>
          </div>
        </form>

        <?php if (empty($capsules)) : ?>
          <p>Aucune capsule ne correspond.</p>
        <?php endif; ?>

        <!-- htmlspecialchars : le texte d'un visiteur s'affiche, mais n'est jamais exécuté -->
        <ul class="grille">
          <?php foreach ($capsules as $capsule) : ?>
            <?php $ouverte = strtotime($capsule['date_ouverture']) <= time(); // la date est arrivée ? ?>
            <li>
              <article class="<?= $ouverte ? 'carte_' : 'carte_scellee_' ?><?= classeTheme($capsule['nom_theme']) ?>">
                <header class="haut">
                  <span class="statut"><?= $ouverte ? 'Ouverte' : 'Scellée' ?></span>
                  <span class="theme"><?= htmlspecialchars($capsule['nom_theme']) ?></span>
                </header>
                <h2><a href="index.php?page=detail&amp;id=<?= (int) $capsule['id_capsule'] ?>"><?= htmlspecialchars($capsule['titre']) ?></a></h2>
                <dl>
                  <div><dt>De</dt><dd><?= htmlspecialchars($capsule['auteur']) ?></dd></div>
                  <div><dt>Pour</dt><dd><?= htmlspecialchars($capsule['destinataire']) ?></dd></div>
                </dl>

                <?php if ($ouverte) : ?>
                  <blockquote><p><?= htmlspecialchars($capsule['message']) ?></p></blockquote>
                <?php else : ?>
                  <p>Ouverture <strong class="compteur"><?= tempsRestant($capsule['date_ouverture']) ?></strong></p>
                <?php endif; ?>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
