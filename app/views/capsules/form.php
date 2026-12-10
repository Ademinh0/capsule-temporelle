    <section class="creation">
      <div class="conteneur">
        <h1>Sceller une capsule</h1>
        <p>Écris ton message, choisis son destinataire et la date à laquelle il pourra être lu.</p>

        <!-- s'il y a une erreur on l'affiche, la saisie reste dans les champs -->
        <?php if ($erreur !== '') : ?>
          <p class="erreur"><?= $erreur ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?page=creer">
          <div class="champ">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" maxlength="100" value="<?= htmlspecialchars($titre) ?>" required>
          </div>

          <div class="champ">
            <label for="message">Message</label>
            <textarea id="message" name="message" maxlength="10000" required><?= htmlspecialchars($message) ?></textarea>
            <p class="aide">Il restera caché jusqu'à la date d'ouverture.</p>
          </div>

          <div class="ligne">
            <div class="champ">
              <label for="auteur">Auteur (prénom ou pseudo)</label>
              <input type="text" id="auteur" name="auteur" maxlength="50" value="<?= htmlspecialchars($auteur) ?>" required>
            </div>
            <div class="champ">
              <label for="destinataire">Destinataire</label>
              <input type="text" id="destinataire" name="destinataire" maxlength="50" value="<?= htmlspecialchars($destinataire) ?>" required>
            </div>
          </div>

          <fieldset>
            <legend>Thème</legend>
            <?php foreach ($themes as $theme) : ?>
              <div class="choix_<?= classeTheme($theme['nom_theme']) ?>">
                <input type="radio" id="theme-<?= (int) $theme['id_theme'] ?>" name="id_theme" value="<?= (int) $theme['id_theme'] ?>" <?= $idTheme === (int) $theme['id_theme'] ? 'checked' : '' ?> required>
                <label for="theme-<?= (int) $theme['id_theme'] ?>"><?= htmlspecialchars($theme['nom_theme']) ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>

          <div class="ligne">
            <div class="champ">
              <label for="date_creation">Date de création</label>
              <input type="date" id="date_creation" name="date_creation" value="<?= htmlspecialchars($dateCreationInput) ?>" required>
            </div>
            <div class="champ">
              <label for="date_ouverture">Date d'ouverture</label>
              <input type="date" id="date_ouverture" name="date_ouverture" value="<?= htmlspecialchars($dateInput) ?>" required>
            </div>
          </div>

          <button class="bouton" type="submit">Sceller la capsule</button>
        </form>
      </div>
    </section>
