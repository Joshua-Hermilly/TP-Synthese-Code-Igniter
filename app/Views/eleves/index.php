<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Élèves<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>eleves<?= $this->endSection(); ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Élèves
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/ds-index.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/ds-detail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div>

    <div>
        <div>
            <h2>Importer des élèves</h2>
            <p>Importer un fichier CSV.</p>
        </div>

        <div>
            Le semestre et la classe des élèves importés sont à compléter ensuite, un élève sans semestre n'apparaît pas dans les listes de DS.
        </div>

        <?= form_open_multipart('eleves/importer') ?>

        <div>
            <?= form_label('Fichier CSV', 'fichier') ?>
            <?= form_upload('fichier', '', 'id="fichier" accept=".csv" required') ?>
        </div>

        <div>
            <a href="<?= site_url('rattrapage') ?>">Annuler</a>
            <?= form_submit('importer', 'Importer') ?>
        </div>

        <?= form_close() ?>
    </div>

    <?php if (! empty($succes)): ?>
        <p><?= esc($succes) ?></p>
    <?php endif; ?>

    <div>
        <h2>Ajouter un élève</h2>

        <?= form_open('eleves/ajouter') ?>

        <div>
            <?= form_label('Identifiant', 'code') ?>
            <?= form_input('code', set_value('code'), 'id="code" maxlength="10" required') ?>

            <?= form_label('Nom', 'nom') ?>
            <?= form_input('nom', set_value('nom'), 'id="nom" maxlength="100" required') ?>

            <?= form_label('Prénom', 'prenom') ?>
            <?= form_input('prenom', set_value('prenom'), 'id="prenom" maxlength="100" required') ?>

            <?= form_label('Email', 'email') ?>
            <?= form_input(['type' => 'email', 'name' => 'email', 'id' => 'email', 'value' => set_value('email'), 'maxlength' => '100', 'required' => 'required']) ?>

            <?= form_label('Semestre', 'semestre') ?>
            <?= form_dropdown('semestre', ['' => 'Choisir'] + $semestres, set_value('semestre'), ['id' => 'semestre', 'required' => 'required']) ?>

            <?= form_submit('ajouter', 'Ajouter') ?>
        </div>

        <?= form_close() ?>
    </div>

    <?php if (! empty($resultat)): ?>
        <div>
            <div>
                <h2>Résultat de l'import</h2>
                <p>
                    <?= (int) $resultat['total'] ?> ligne(s) lue(s) dans le fichier.
                </p>
            </div>

            <div>
                <span><?= (int) $resultat['ajoutes'  ] ?> ajoutée(s)</span>
                <span><?= (int) $resultat['doublons' ] ?> doublon(s) ignoré(s)</span>
                <span><?= (int) $resultat['sansEmail'] ?> sans email</span>
            </div>

            <?php if (empty($resultat['invalides'])): ?>
                <p>Toutes les lignes ont été traitées sans erreur.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Ligne</th>
                            <th>Motif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultat['invalides'] as $invalide): ?>
                            <tr>
                                <td><?= (int) $invalide['ligne'] ?></td>
                                <td><?= esc($invalide['raison']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="ds-index-container">
        <!-- Section Filtres -->
        <div class="filters-section">
            <?= form_open('eleves', ['method' => 'get', 'class' => 'filters-form']) ?>

            <div class="filters-row">
                <div class="search-box">
                    <input type="text" name="keyword" placeholder="Rechercher (nom, prénom, classe)" value="<?= esc($filters['keyword'] ?? '') ?>">
                </div>

                <div class="filter-buttons">
                    <a href="<?= site_url('eleves') ?>" class="btn-filter btn-reset">Retirer les filtres</a>
                    <button type="submit" class="btn-filter btn-search">Rechercher</button>
                </div>
            </div>

            <?= form_close() ?>
        </div>

        <!-- Section Tableau -->
        <div class="table-section">
            <?= view('partials/tableau_etudiant', [
                'etudiants' => $etudiants,
                'pager'     => $pager,
                'colonnes'  => ['email', 'actions'],
            ]) ?>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
