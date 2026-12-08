<p>Bonjour <?= esc($prenom) ?>,</p>
<p>Un nouveau DS a été ajouté avec succès.</p>
<p><b>Détails de l'examen :</b><br>
   Date : <?= esc($ds['date_ds']) ?><br>
   Ressource : <?= esc($ds['ressource_code']) ?><br>
   Type : <?= esc($ds['type_exam']) ?><br>
   Durée : <?= esc($ds['duree_minutes']) ?> minutes</p>
<p><a href="<?= base_url('ds/detail/' . $ds['id']) ?>">Voir le DS</a></p>

<?php if (empty($absents)): ?>
    <p>Aucun étudiant absent.</p>
<?php else: ?>
    <p>Les participants aux rattrapages sont :</p>
    <ul>
        <?php foreach ($absents as $nom): ?>
            <li><?= esc($nom) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>Cordialement,<br>L'équipe MySGRDS.</p>