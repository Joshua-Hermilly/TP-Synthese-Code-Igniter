<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Ressources<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>ressources<?= $this->endSection(); ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Ressources
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div>
        <!-- Section Filtres -->
        <div class="filters-section">
            <?= form_open('ressources', ['method' => 'get', 'class' => 'filters-form']) ?>

            <div class="filters-row">
                <div class="search-box">
                    <input type="text" name="keyword" placeholder="Rechercher" value="<?= esc($filters['keyword'] ?? '') ?>">
                </div>

                <div class="filter-buttons">
                    <a href="<?= site_url('ressources') ?>" class="btn-filter btn-reset">Retirer les filtres</a>
                    <button type="submit" class="btn-filter btn-search">Rechercher</button>
                </div>
            </div>

            <?= form_close() ?>
        </div>

        <!-- Section Tableau -->
       <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Ressources</th>
                    <th>Semestre</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ressources)): ?>
                    <?php foreach ($ressources as $ressource): ?>
                        <tr>
                            <td><?= esc($ressource['code'          ]) ?></td>
                            <td><?= esc($ressource['code_ressource']) ?></td>
                            <td><?= esc($ressource['nom_ressource' ]) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($ressources ?? []); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 8; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">Aucune ressource trouvée</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

		<div class="pagination-container">
			<?= $pager->links('default', 'default_full') ?>
		</div>
    </div>
</div>

<?= $this->endSection(); ?>