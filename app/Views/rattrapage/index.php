<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>salle<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Liste des salles
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Salles
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $estDE = (session()->get('fonction') === 'DE'); ?>

<div class="ds-index-container">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Étage</th>
                    <th>Type</th>
                    <th>Machines</th>
                    <?php if ($estDE): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($salles)): ?>
                    <?php foreach ($salles as $salle): ?>
                        <tr>
                            <td><?= esc($salle['numero_salle']) ?></td>
                            <td><?= esc($salle['etage']) ?></td>
                            <td><?= esc($salle['type_salle']) ?></td>
                            <td><?= $salle['a_machine'] ? 'Oui' : 'Non' ?></td>
                            <?php if ($estDE): ?>
                                <td>
                                    <a class="btn btn-custom btn-sm" href="<?= base_url('salle/modifier/' . $salle['id_salle']) ?>">Modifier</a>

                                    <?= form_open('salle/supprimer/' . $salle['id_salle'], [
                                        'class'    => 'd-inline',
                                        'onsubmit' => "return confirm('Supprimer cette salle ?');",
                                    ]) ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                    <?= form_close() ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $estDE ? 5 : 4 ?>" class="no-data">Aucune salle trouvée</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
