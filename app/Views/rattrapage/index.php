<?php use App\Enums\Etat; use App\Enums\TypeExam; ?>
<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>rattrapage<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Liste des Rattrapages
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Rattrapage
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">
    <?= view('layouts/filters', ['action' => 'rattrapage']) ?>

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Ressource</th>
                    <th>Enseignant</th>
                    <th>Date DS</th>
                    <th>Date rattrapage</th>
                    <th>Horaire</th>
                    <th>Durée</th>
                    <th>Salle</th>
                    <th>Type</th>
                    <th>Etat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rattrapagesList)): ?>
                    <?php foreach ($rattrapagesList as $rattrapage): ?>
                        <?php $etat = Etat::tryFrom($rattrapage['etat'] ?? '') ?? Etat::EN_ATTENTE; ?>
                        <tr onclick="window.location='<?= base_url('rattrapage/detail/' . $rattrapage['id_rattrapage']) ?>'" style="cursor: pointer;">
                            <td><?= esc($rattrapage['code_ressource']) ?></td>
                            <td><?= esc(strtoupper($rattrapage['enseignant_nom']) . ' ' . ucfirst($rattrapage['enseignant_prenom'])) ?></td>
                            <td><?= esc(date('d/m/Y', strtotime($rattrapage['date_ds']))) ?></td>
                            <td><?= esc(date('d/m/Y', strtotime($rattrapage['date_rattrapage']))) ?></td>
                            <td><?= esc(substr($rattrapage['heure_debut'], 0, 5)) ?></td>
                            <td><?= esc($rattrapage['duree_formatee']) ?></td>
                            <td><?= esc($rattrapage['salle']) ?></td>
                            <td><?= esc(TypeExam::from($rattrapage['type_exam'])->libelle()) ?></td>
                            <td>
                                <span class="etat-badge <?= $etat->classeCss() ?>"><?= esc($etat->libelleRattrapage()) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($rattrapagesList ?? []); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 9; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-data">Aucun rattrapage trouvé</td>
                    </tr>
                <?php endif; ?>
                

            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <?= $pager->links('default', 'liens') ?>
    </div>
</div>

<?= $this->endSection() ?>

