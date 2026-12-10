<?php
// la capsule est ouverte si sa date est arrivée
$ouverte = strtotime($capsule['date_ouverture']) <= time();

// dates au format français
$creation = date('d/m/Y', strtotime($capsule['date_creation']));
$ouverture = date('d/m/Y', strtotime($capsule['date_ouverture']));
?>
    <div class="conteneur">
      <!-- Lien pour revenir à la liste de toutes les capsules -->
      <a class="retour" href="index.php?page=mur">← Retour au mur</a>

      <!-- la classe detail_xxx donne la mise en page et la couleur du thème -->
      <article class="detail_<?= classeTheme($capsule['nom_theme']) ?>">
        <p><span class="statut"><?= $ouverte ? 'Ouverte' : 'Scellée' ?></span> · <span class="theme"><?= htmlspecialchars($capsule['nom_theme']) ?></span></p>

        <h1><?= htmlspecialchars($capsule['titre']) ?></h1>

        <dl class="infos">
          <div><dt>Auteur</dt><dd><?= htmlspecialchars($capsule['auteur']) ?></dd></div>
          <div><dt>Destinataire</dt><dd><?= htmlspecialchars($capsule['destinataire']) ?></dd></div>
          <div><dt>Date de création</dt><dd><?= $creation ?></dd></div>
          <div><dt><?= $ouverte ? 'Ouverte le' : "Date d'ouverture" ?></dt><dd><?= $ouverture ?></dd></div>
        </dl>

        <?php if ($ouverte) : ?>
          <section class="lettre">
            <h2>Message</h2>
            <blockquote><p><?= htmlspecialchars($capsule['message']) ?></p></blockquote>
          </section>
        <?php else : ?>
          <!-- capsule scellée : on n'affiche jamais le message -->
          <section class="coffre">
            <h2>Cette capsule est scellée</h2>
            <p>Ouverture <strong class="compteur"><?= tempsRestant($capsule['date_ouverture']) ?></strong></p>
            <p>Le message sera visible le <?= $ouverture ?>.</p>
          </section>
        <?php endif; ?>
      </article>
    </div>
