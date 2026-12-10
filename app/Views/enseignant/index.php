<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Enseignants<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>enseignants<?= $this->endSection(); ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Enseignants
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/ds-index.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">

    <?php if (! empty($success)): ?>
        <p><?= esc($success) ?></p>
    <?php endif; ?>

    <div class="filters-section">
        <h2>Ajouter un enseignant</h2>
        <p>L'enseignant recevra un email pour définir son mot de passe.</p>

        <?= form_open('enseignants/ajouter', ['class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box">
                <?= form_input([
                    'name'        => 'username',
                    'value'       => set_value('username'),
                    'placeholder' => 'Code enseignant',
                    'maxlength'   => '10',
                    'required'    => 'required',
                ]) ?>
            </div>

            <div class="search-box">
                <?= form_input([
                    'name'        => 'nom',
                    'value'       => set_value('nom'),
                    'placeholder' => 'Nom',
                    'maxlength'   => '100',
                    'required'    => 'required',
                ]) ?>
            </div>

            <div class="search-box">
                <?= form_input([
                    'name'        => 'prenom',
                    'value'       => set_value('prenom'),
                    'placeholder' => 'Prénom',
                    'maxlength'   => '100',
                    'required'    => 'required',
                ]) ?>
            </div>

            <div class="search-box">
                <?= form_input([
                    'type'        => 'email',
                    'name'        => 'email',
                    'value'       => set_value('email'),
                    'placeholder' => 'Adresse email',
                    'maxlength'   => '100',
                    'required'    => 'required',
                ]) ?>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-filter btn-search">Ajouter</button>
            </div>
        </div>

        <?= form_close() ?>
    </div>

    <div class="filters-section">
        <?= form_open('enseignants', ['method' => 'get', 'class' => 'filters-form']) ?>

        <div class="filters-row">
            <div class="search-box">
                <input type="text" name="keyword" placeholder="Rechercher (code, nom, prénom, email)" value="<?= esc($filters['keyword'] ?? '') ?>">
            </div>

            <div class="filter-buttons">
                <a href="<?= site_url('enseignants') ?>" class="btn-filter btn-reset">Retirer les filtres</a>
                <button type="submit" class="btn-filter btn-search">Rechercher</button>
            </div>
        </div>

        <?= form_close() ?>
    </div>

    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($enseignants)): ?>
                    <?php foreach ($enseignants as $enseignant): ?>
                        <tr>
                            <td><?= esc($enseignant['code']) ?></td>
                            <td><?= esc($enseignant['nom']) ?></td>
                            <td><?= esc($enseignant['prenom']) ?></td>
                            <td><?= esc($enseignant['email']) ?></td>
                            <td>
                                <a href="<?= site_url('enseignants/modifier/' . rawurlencode($enseignant['code'])) ?>">Modifier</a>
                                <a href="<?= site_url('enseignants/supprimer/' . rawurlencode($enseignant['code'])) ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($enseignants); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 5; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">Aucun enseignant trouvé</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        <?= $pager->links('default', 'default_full') ?>
    </div>
</div>

<?= $this->endSection(); ?>
