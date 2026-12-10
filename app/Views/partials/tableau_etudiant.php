<div class="students-table-container">
    <table class="students-table">
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Classe</th>
                <?php foreach ($colonnes as $colonne): ?>
                    <th><?= esc(ucfirst($colonne)) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($etudiants)): ?>
                <?php foreach ($etudiants as $etudiant): ?>
                    <tr>
                        <td><?= esc($etudiant['id']) ?></td>
                        <td><?= esc(strtoupper($etudiant['nom'])) ?></td>
                        <td><?= esc(ucfirst($etudiant['prenom'])) ?></td>
                        <td><?= esc($etudiant['classe'] ?? '') ?></td>

                        <?php foreach ($colonnes as $colonne): ?>
                            <?php if ($colonne === 'email'): ?>
                                <td><?= esc($etudiant['email'] ?? '') ?></td>
                            <?php elseif ($colonne === 'absence'): ?>
                                <td><?= $etudiant['justifie'] ? 'Justifié' : 'Non justifié' ?></td>
                            <?php elseif ($colonne === 'rattrapage'): ?>
                                <td><input type="checkbox" checked disabled></td>
                            <?php elseif ($colonne === 'actions'): ?>
                                <td>
                                    <a href="<?= site_url('eleves/modifier/' . $etudiant['id']) ?>">Modifier</a>
                                    <?= form_open('eleves/supprimer/' . $etudiant['id'], ['style' => 'display: inline;', 'onsubmit' => 'return confirm("Supprimer cet élève et ses absences ?");']) ?>
                                        <button type="submit">Supprimer</button>
                                    <?= form_close() ?>
                                </td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>

                <?php for ($i = count($etudiants); $i < 10; $i++): ?>
                    <tr class="empty-row">
                        <?php for ($j = 0; $j < 4 + count($colonnes); $j++): ?>
                            <td></td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= 4 + count($colonnes) ?>" class="no-data">Aucun élève trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <?= $pager->links('default', 'default_full') ?>
    </div>
</div>