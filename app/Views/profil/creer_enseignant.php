<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Créer un enseignant<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>profil<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('profil') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Ajouter un enseignant
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Ajouter un enseignant</h2>
        <p class="subtitle">L'enseignant va recevoir un email pour définir son mot de passe.</p>
    </div>

    <?php if (isset($validation)): ?>
        <div class="alert alert-danger">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <?php helper('form'); ?>
    <?= form_open('profil/sauvegarder-enseignant', ['class' => 'form-mdp']); ?>

    <div class="form-group">
        <?= form_label('Nom', 'nom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'        => 'nom',
            'id'          => 'nom',
            'value'       => set_value('nom'),
            'class'       => 'mdp-input',
            'placeholder' => 'Nom',
            'required'    => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Prénom', 'prenom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'        => 'prenom',
            'id'          => 'prenom',
            'value'       => set_value('prenom'),
            'class'       => 'mdp-input',
            'placeholder' => 'Prénom',
            'required'    => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Email', 'email', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'type'        => 'email',
            'name'        => 'email',
            'id'          => 'email',
            'value'       => set_value('email'),
            'class'       => 'mdp-input',
            'placeholder' => 'email@univ.fr',
            'required'    => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Identifiant (code enseignant)', 'username', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'        => 'username',
            'id'          => 'username',
            'value'       => set_value('username'),
            'class'       => 'mdp-input',
            'placeholder' => 'Ex : de000001',
            'required'    => 'required'
        ]); ?>
    </div>

    <div class="form-buttons">
        <a href="<?= site_url('profil') ?>" class="btn-action btn-secondary">Annuler</a>

        <?= form_submit('creer', 'Créer l\'enseignant', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>

</div>
<?= $this->endSection(); ?>
