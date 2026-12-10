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

<div class="ds-index-container">

    <?php if (! empty($succes)): ?>
        <div class="alert alert-success"><?= esc($succes) ?></div>
    <?php endif; ?>

    <!-- Section Import -->
    <div class="filters-section">
        <h2>Importer des élèves</h2>

        <?= form_open_multipart('eleves/importer', ['class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box" style="max-width: 600px;">
                <?= form_upload('fichier', '', 'id="fichier" accept=".csv" required') ?>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-filter btn-search">Importer</button>
            </div>
        </div>

        <?= form_close() ?>
    </div>

    <?php if (! empty($resultat)): ?>
        <div class="alert bg-white border border-black text-start">
            <strong>Résultat de l'import :</strong> <?= (int) $resultat['total'] ?> ligne(s) lue(s) dans le fichier.
            <ul class="mb-0">
                <li><?= (int) $resultat['ajoutes'  ] ?> ajoutée(s)</li>
                <li><?= (int) $resultat['doublons' ] ?> doublon(s) ignoré(s)</li>
                <li><?= (int) $resultat['sansEmail'] ?> sans email</li>
            </ul>

            <?php if (empty($resultat['invalides'])): ?>
                <p class="mb-0">Toutes les lignes ont été traitées sans erreur.</p>
            <?php else: ?>
                <table class="table table-sm mt-2 mb-0">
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

    <!-- Section Ajout -->
    <div class="filters-section">
        <h2>Ajouter un élève</h2>

        <?= form_open('eleves/ajouter', ['class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box">
                <?= form_input('code', set_value('code'), 'placeholder="Identifiant" maxlength="10" required') ?>
            </div>

            <div class="search-box">
                <?= form_input('nom', set_value('nom'), 'placeholder="Nom" maxlength="100" required') ?>
            </div>

            <div class="search-box">
                <?= form_input('prenom', set_value('prenom'), 'placeholder="Prénom" maxlength="100" required') ?>
            </div>

            <div class="search-box">
                <?= form_input(['type' => 'email', 'name' => 'email', 'value' => set_value('email'), 'placeholder' => 'Email', 'maxlength' => '100', 'required' => 'required']) ?>
            </div>

            <div class="dropdown-filters">
                <?= form_dropdown('semestre', ['' => 'Semestre'] + $semestres, set_value('semestre'), ['class' => 'filter-select', 'required' => 'required']) ?>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-filter btn-search">Ajouter</button>
            </div>
        </div>

        <?= form_close() ?>
    </div>

        <!-- Section Filtres -->
        <div class="filters-section">
            <?= form_open('eleves', ['method' => 'get', 'class' => 'filters-form']) ?>

            <div class="filters-row">
                <div class="search-box">
                    <input type="text" name="keyword" placeholder="Rechercher (nom, prénom, semestre)" value="<?= esc($filters['keyword'] ?? '') ?>">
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

<?= $this->endSection(); ?>
