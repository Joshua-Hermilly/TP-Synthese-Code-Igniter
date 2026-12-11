<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Modifier une ressource<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>ressources<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('ressources') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Modifier une ressource
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Modifier une ressource</h2>
        <p class="subtitle">Code : <?= esc($ressource['code_ressource']) ?></p>
    </div>

    <?= form_open('ressources/modifier/' . $ressource['code_ressource'], ['class' => 'form-mdp']); ?>
    <?= form_hidden('_method', 'PUT') ?>

    <div class="form-group">
        <?= form_label('Nom', 'nom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'      => 'nom',
            'id'        => 'nom',
            'value'     => set_value('nom', $ressource['nom_ressource']),
            'class'     => 'mdp-input',
            'maxlength' => '100',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Semestre', 'semestre', ['class' => 'mdp-label']); ?>
        <?= form_dropdown(
            'semestre',
            ['' => 'Choisir un semestre'] + $semestres,
            set_value('semestre', (string) ($ressource['id_semestre'] ?? '')),
            ['id' => 'semestre', 'class' => 'mdp-input', 'required' => 'required']
        ); ?>
    </div>

    <div class="form-buttons">
        <a href="<?= site_url('ressources') ?>" class="btn-action btn-secondary">Annuler</a>

        <?= form_submit('modifier', 'Enregistrer', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>

</div>
<?= $this->endSection(); ?>
