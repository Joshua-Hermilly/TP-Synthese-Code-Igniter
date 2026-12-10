<?php use App\Enums\Etat; use App\Enums\TypeExam; ?>
<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>rattrapage<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Liste des Rattrapages
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/rattrapage.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Rattrapage
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">

    <?= view('layouts/filters', ['action' => 'rattrapage']) ?>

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
                        <?php
                        $lien = base_url('rattrapage/detail/' . $rattrapage['id_rattrapage']);

                        switch ($rattrapage['etat'])
                        {
                            case 'PREVU':
                                $etatTexte = 'Prévu';
                                $etatClass = 'etat-prevu';
                                break;
                            case 'REFUSE':
                                $etatTexte = 'Annulé';
                                $etatClass = 'etat-refuse';
                                break;
                            case 'TERMINE':
                                $etatTexte = 'Terminé';
                                $etatClass = 'etat-termine';
                                break;
                            case 'EN ATTENTE':
                            default:
                                $etatTexte = 'En attente';
                                $etatClass = 'etat-en-attente';
                                break;
                        }
                        ?>
                        <tr class="ligne-cliquable">
                            <td><a href="<?= $lien ?>"><?= esc($rattrapage['code_ressource']) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(strtoupper($rattrapage['enseignant_nom']) . ' ' . ucfirst($rattrapage['enseignant_prenom'])) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(date('d/m/Y', strtotime($rattrapage['date_ds']))) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(date('d/m/Y', strtotime($rattrapage['date_rattrapage']))) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(substr($rattrapage['heure_debut'], 0, 5)) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc($rattrapage['duree_formatee']) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc($rattrapage['salle']) ?></a></td>
                            <td><a href="<?= $lien ?>"><?= esc(TypeExam::from($rattrapage['type_exam'])->libelle()) ?></a></td>
                            <td>
                                <a href="<?= $lien ?>">
                                    <span class="etat-badge <?= $etatClass ?>"><?= esc($etatTexte) ?></span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($rattrapagesList ?? []); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 8; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">Aucun rattrapage trouvé</td>
                    </tr>
                <?php endif; ?>
                

            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        <?= $pager->links('default', 'default_full') ?>
    </div>
</div>

<?= $this->endSection() ?>

