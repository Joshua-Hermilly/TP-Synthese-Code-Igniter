<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Modifier un enseignant<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>enseignants<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('enseignants') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Modifier un enseignant
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Modifier un enseignant</h2>
        <p class="subtitle">Code : <?= esc($enseignant['code']) ?></p>
    </div>

    <?= form_open('enseignants/modifier/' . rawurlencode($enseignant['code']), ['class' => 'form-mdp']); ?>
    <?= form_hidden('_method', 'PUT') ?>

    <div class="form-group">
        <?= form_label('Nom', 'nom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'      => 'nom',
            'id'        => 'nom',
            'value'     => set_value('nom', $enseignant['nom']),
            'class'     => 'mdp-input',
            'maxlength' => '100',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Prénom', 'prenom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'      => 'prenom',
            'id'        => 'prenom',
            'value'     => set_value('prenom', $enseignant['prenom']),
            'class'     => 'mdp-input',
            'maxlength' => '100',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Email', 'email', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'type'      => 'email',
            'name'      => 'email',
            'id'        => 'email',
            'value'     => set_value('email', $enseignant['email']),
            'class'     => 'mdp-input',
            'maxlength' => '100',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-buttons">
        <a href="<?= site_url('enseignants') ?>" class="btn-action btn-secondary">Annuler</a>
        <?= form_submit('modifier', 'Enregistrer', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>

</div>
<?= $this->endSection(); ?>
