<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Modifier un élève<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>eleves<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('eleves') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Modifier un élève
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Modifier un élève</h2>
        <p class="subtitle">Identifiant : <?= esc($etudiant['code_etudiant']) ?></p>
    </div>

    <?= form_open('eleves/modifier/' . $etudiant['code_etudiant'], ['class' => 'form-mdp']); ?>
    <?= form_hidden('_method', 'PUT') ?>

    <div class="form-group">
        <?= form_label('Nom', 'nom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'     => 'nom',
            'id'       => 'nom',
            'value'    => set_value('nom', $etudiant['nom']),
            'class'    => 'mdp-input',
            'required' => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Prénom', 'prenom', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'     => 'prenom',
            'id'       => 'prenom',
            'value'    => set_value('prenom', $etudiant['prenom']),
            'class'    => 'mdp-input',
            'required' => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Email', 'email', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'type'     => 'email',
            'name'     => 'email',
            'id'       => 'email',
            'value'    => set_value('email', $etudiant['email'] ?? ''),
            'class'    => 'mdp-input',
            'required' => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Semestre', 'semestre', ['class' => 'mdp-label']); ?>
        <?= form_dropdown(
            'semestre',
            ['' => 'Choisir un semestre'] + $semestres,
            set_value('semestre', (string) ($etudiant['id_semestre'] ?? '')),
            ['id' => 'semestre', 'class' => 'mdp-input', 'required' => 'required']
        ); ?>
    </div>

    <div class="form-buttons">
        <a href="<?= site_url('eleves') ?>" class="btn-action btn-secondary">Annuler</a>

        <?= form_submit('modifier', 'Enregistrer', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>

</div>
<?= $this->endSection(); ?>
