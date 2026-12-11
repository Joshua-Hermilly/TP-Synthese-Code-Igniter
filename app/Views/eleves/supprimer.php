<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Supprimer un élève<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>eleves<?= $this->endSection(); ?>

<?= $this->section('backUrl') ?><?= base_url('eleves') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Supprimer un élève
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="auth-container compte-card mdp-card">

    <div class="mdp-header">
        <h2>Supprimer un élève</h2>
        <p class="subtitle"><?= esc($etudiant['code_etudiant'] . ' - ' . strtoupper($etudiant['nom']) . ' ' . $etudiant['prenom']) ?></p>
    </div>

    <?php if ($dependances['absences'] > 0): ?>
        <div class="alert bg-white border border-black text-start">
            <strong>Attention :</strong> les éléments suivants seront aussi supprimés :
            <ul class="mb-0">
                <li><?= esc($dependances['absences']) ?> absence(s)</li>
                <li><?= esc($dependances['convocations']) ?> convocation(s) à un rattrapage</li>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Aucune absence n'est liée à cet élève.
        </div>
    <?php endif; ?>

    <p class="subtitle">Cette action est définitive.</p>

    <?= form_open('eleves/supprimer/' . $etudiant['code_etudiant'], ['class' => 'form-mdp']) ?>
    <?= form_hidden('_method', 'DELETE') ?>

    <div class="form-buttons">
        <a href="<?= site_url('eleves') ?>" class="btn-action btn-secondary">Annuler</a>

        <?= form_submit('supprimer', 'Supprimer', ['class' => 'btn-action btn-primary']) ?>
    </div>

    <?= form_close() ?>

</div>

<?= $this->endSection() ?>
