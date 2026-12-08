<p>Bonjour <?= esc($nom) ?>,</p>
<p>Le DS prévu le <?= esc($ancienDs['date_ds']) ?> a été modifié.</p>
<p><b>Nouveaux détails de l'examen :</b><br>
   Date : <?= esc($nouveauDs['date_ds']) ?><br>
   Type : <?= esc($nouveauDs['type_exam']) ?><br>
   Durée : <?= esc($nouveauDs['duree_minutes']) ?> minutes</p>
<p><a href="<?= base_url('ds/detail/' . $nouveauDs['id']) ?>">Voir le DS</a></p>

<?php if (empty($absents)): ?>
    <p>Aucun étudiant absent.</p>
<?php else: ?>
    <p>Les participants aux rattrapages sont :</p>
    <ul>
        <?php foreach ($absents as $nomAbsent): ?>
            <li><?= esc($nomAbsent) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>Cordialement,<br>L'équipe MySGRDS.</p>
