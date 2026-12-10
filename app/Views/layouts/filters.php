<?php
$action    = $action ?? uri_string();
$filters   = $filters ?? [];
$resources = $resources ?? [];
$semesters = $semesters ?? [];
$teachers  = $teachers ?? [];
?>
<div class="filters-section">
    <?= form_open($action, ['method' => 'get', 'class' => 'filters-form']) ?>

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
            <?= form_dropdown(
                'resource',
                ['' => 'Ressource'] + $resources,
                $filters['resource'] ?? '',
                ['class' => 'filter-select']
            ) ?>

            <?= form_dropdown(
                'semester',
                ['' => 'Semestre'] + $semesters,
                $filters['semester'] ?? '',
                ['class' => 'filter-select']
            ) ?>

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
            <a href="<?= base_url($action) ?>" class="btn-filter btn-reset">Retirer les filtres</a>
            <button type="submit" class="btn-filter btn-search">Rechercher</button>
        </div>
    </div>

    <?= form_close() ?>
</div>
