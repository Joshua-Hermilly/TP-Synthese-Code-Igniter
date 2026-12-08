<p>Bonjour <?= esc($etudiant['prenom']) ?> <?= esc($etudiant['nom']) ?>,</p>
<p>Le rattrapage initialement prévu a été modifié. Voici les nouveaux détails :</p>
<p><b>Détails du rattrapage :</b><br>
   Ressource : <?= esc($rattrapage['ressource']) ?><br>
   Date : <?= esc($rattrapage['date']) ?><br>
   Heure : <?= esc($rattrapage['heure']) ?><br>
   Durée : <?= esc($rattrapage['duree']) ?><br>
   Salle : <?= esc($rattrapage['salle']) ?><br>
   Type : <?= esc($rattrapage['type']) ?></p>
<p>Veuillez vous présenter à l'heure indiquée.</p>
<p>Cordialement,<br>L'équipe MySGRDS.</p>
