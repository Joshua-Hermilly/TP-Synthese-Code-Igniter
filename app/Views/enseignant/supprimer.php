<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Supprimer un enseignant<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>enseignants<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('enseignants') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Supprimer un enseignant
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $total = $dependances['ds'] + $dependances['absences'] + $dependances['rattrapages'] + $dependances['ressources']; ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Supprimer un enseignant</h2>
        <p class="subtitle"><?= esc($enseignant['nom'] . ' ' . $enseignant['prenom'] . ' (' . $enseignant['code'] . ')') ?></p>
    </div>

    <?php if ($total > 0): ?>
        <div class="alert bg-white border border-black text-start">
            <strong>Attention :</strong> les éléments suivants seront aussi supprimés :
            <ul class="mb-0">
                <li><?= esc($dependances['ds']) ?> DS</li>
                <li><?= esc($dependances['absences']) ?> absence(s)</li>
                <li><?= esc($dependances['rattrapages']) ?> rattrapage(s)</li>
                <li><?= esc($dependances['ressources']) ?> affectation(s) de ressource</li>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Aucun DS, rattrapage, absence ni affectation de ressource n'est lié à cet enseignant.
        </div>
    <?php endif; ?>

    <p class="subtitle">Cette action est définitive.</p>

    <?= form_open('enseignants/supprimer/' . rawurlencode($enseignant['code']), ['class' => 'form-mdp']) ?>
    <?= form_hidden('_method', 'DELETE') ?>

    <div class="form-buttons">
        <a href="<?= site_url('enseignants') ?>" class="btn-action btn-secondary">Annuler</a>
        <?= form_submit('supprimer', 'Supprimer', ['class' => 'btn-action btn-primary']) ?>
    </div>

    <?= form_close() ?>

</div>

<?= $this->endSection() ?>
