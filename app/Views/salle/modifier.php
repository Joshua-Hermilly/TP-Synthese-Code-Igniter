<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Modifier une salle<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>salle<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('salle') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Modifier une salle
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Modifier une salle</h2>
        <p class="subtitle">Salle : <?= esc($salle['numero_salle']) ?></p>
    </div>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $erreur): ?>
                    <li><?= esc($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= form_open('salle/modifier/' . $salle['id_salle'], ['class' => 'form-mdp']); ?>
    <?= form_hidden('_method', 'PUT') ?>

    <div class="form-group">
        <?= form_label('Numéro de salle', 'numero_salle', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'      => 'numero_salle',
            'id'        => 'numero_salle',
            'value'     => set_value('numero_salle', $salle['numero_salle']),
            'class'     => 'mdp-input',
            'maxlength' => '10',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Étage', 'etage', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'type'     => 'number',
            'name'     => 'etage',
            'id'       => 'etage',
            'value'    => set_value('etage', (string) $salle['etage']),
            'class'    => 'mdp-input',
            'required' => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_label('Type de salle', 'type_salle', ['class' => 'mdp-label']); ?>
        <?= form_input([
            'name'      => 'type_salle',
            'id'        => 'type_salle',
            'value'     => set_value('type_salle', $salle['type_salle']),
            'class'     => 'mdp-input',
            'maxlength' => '5',
            'required'  => 'required'
        ]); ?>
    </div>

    <div class="form-group">
        <?= form_checkbox('a_machine', '1', set_checkbox('a_machine', '1', (bool) $salle['a_machine']) !== '', ['id' => 'a_machine']); ?>
        <?= form_label('Salle machine', 'a_machine', ['class' => 'mdp-label']); ?>
    </div>

    <div class="form-buttons">
        <a href="<?= site_url('salle') ?>" class="btn-action btn-secondary">Annuler</a>

        <?= form_submit('modifier', 'Enregistrer', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>

</div>
<?= $this->endSection(); ?>