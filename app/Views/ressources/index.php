<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Ressources<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>ressources<?= $this->endSection(); ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Ressources
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/ds-index.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">

    <?php if (! empty($succes)): ?>
        <p><?= esc($succes) ?></p>
    <?php endif; ?>

    <!-- Section Ajout -->
    <div class="filters-section">
        <h2>Ajouter une ressource</h2>

        <?= form_open('ressources/ajouter', ['class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box">
                <?= form_input('code', set_value('code'), 'placeholder="Code (ex : R1.01)" maxlength="10" required') ?>
            </div>

            <div class="search-box">
                <?= form_input('nom', set_value('nom'), 'placeholder="Nom de la ressource" maxlength="100" required') ?>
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
        <?= form_open('ressources', ['method' => 'get', 'class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box">
                <input type="text" name="keyword" placeholder="Rechercher (code, nom, semestre)" value="<?= esc($filters['keyword'] ?? '') ?>">
            </div>

            <div class="filter-buttons">
                <a href="<?= site_url('ressources') ?>" class="btn-filter btn-reset">Retirer les filtres</a>
                <button type="submit" class="btn-filter btn-search">Rechercher</button>
            </div>
        </div>

        <?= form_close() ?>
    </div>

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Ressource</th>
                    <th>Semestre</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($ressources)): ?>
                    <?php foreach ($ressources as $ressource): ?>
                        <tr>
                            <td><?= esc($ressource['code_ressource']) ?></td>
                            <td><?= esc($ressource['nom_ressource']) ?></td>
                            <td><?= esc($ressource['semestre_code'] ?? '') ?></td>
                            <td>
                                <a href="<?= site_url('ressources/modifier/' . $ressource['code_ressource']) ?>">Modifier</a>
                                <a href="<?= site_url('ressources/supprimer/' . $ressource['code_ressource']) ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($ressources); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 4; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-data">Aucune ressource trouvée</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <?= $pager->links('default', 'default_full') ?>
    </div>
</div>

<?= $this->endSection(); ?>
