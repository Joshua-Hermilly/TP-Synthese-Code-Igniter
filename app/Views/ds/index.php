<?php use App\Enums\Etat; use App\Enums\TypeExam; ?>
<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>ds<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Liste des DS
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/ds.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | DS
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">
    <div class="filters-section">
        <?php echo form_open('ds', ['method' => 'get', 'class' => 'filters-form']); ?>
        <div class="filters-row">
            <div class="search-box">
                <input type="text" name="keyword" placeholder="Rechercher" value="<?= esc($filters['keyword'] ?? '') ?>">
            </div>
            <div class="date-filters">
                <label>Debut :</label>
                <input type="date" name="date_debut" value="<?= esc($filters['date_debut'] ?? '') ?>">
            </div>
        </div>
        <div class="filters-row">
            <div class="dropdown-filters">
                <select name="resource" class="filter-select">
                    <option value="">Ressource</option>
                    <?php foreach ($resources as $code => $nom): ?>
                        <option value="<?= esc($code) ?>" <?= ($filters['resource'] ?? '') === $code ? 'selected' : '' ?>><?= esc($nom) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="semester" class="filter-select">
                    <option value="">Semestre</option>
                    <?php foreach ($semesters as $code => $label): ?>
                        <option value="<?= esc($code) ?>" <?= ($filters['semester'] ?? '') === $code ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>

                <?= form_dropdown(
                    'teacher',
                    ['' => 'Enseignant'] + array_column($teachers, 'nom_complet', 'code'),
                    $filters['teacher'] ?? '',
                    ['class' => 'filter-select']
                ) ?>
            </div>

            <div class="date-filters">
                <label>Fin :</label>
                <input type="date" name="date_fin" value="<?= esc($filters['date_fin'] ?? '') ?>">
            </div>
            <div class="filter-buttons">
                <a href="<?= base_url('ds') ?>" class="btn-filter btn-reset">Retirer les filtres</a>
                <button type="submit" class="btn-filter btn-search">Rechercher</button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Ressource</th>
                    <th>Enseignant</th>
                    <th>Date</th>
                    <th>Durée</th>
                    <th>Type</th>
                    <th>Nombre absences</th>
                    <th>État</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($dsList)): ?>
                    <?php foreach ($dsList as $ds): ?>
                        <?php
                        $lien = base_url('ds/detail/' . $ds['id_ds']);
                        $etat = Etat::tryFrom($ds['etat'] ?? '') ?? Etat::EN_ATTENTE;
                        ?>
                        <tr class="ligne-cliquable">
                            <td><a href="<?= $lien ?>"><?= esc($ds['code_ressource']) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(strtoupper($ds['enseignant_nom']) . ' ' . ucfirst($ds['enseignant_prenom'])) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(date('d/m/Y', strtotime($ds['date_ds']))) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc($ds['duree_formatee']) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(TypeExam::from($ds['type_exam'])->libelle()) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc($ds['nb_absences']) ?></a></td>
                            <td>
                                <a href="<?= $lien ?>">
                                    <span class="etat-badge <?= $etat->classeCss() ?>"><?= esc($etat->libelle()) ?></span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($dsList ?? []); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 7; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="no-data">Aucun DS trouvé</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

        <div class="pagination-container">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>