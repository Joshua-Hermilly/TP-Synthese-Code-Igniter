<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>rattrapage<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Annuler Rattrapage
<?= $this->endSection() ?>

<?= $this->section('backUrl') ?><?= base_url('rattrapage/modifier/' . $rattrapage['id_rattrapage']) ?><?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Annuler Rattrapage
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-detail.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/rattrapage.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="confirmation-card">
    <h2 class="section-title">Annuler ce rattrapage ?</h2>

    <p>
        <strong><?= esc($rattrapage['code_ressource'] . ' ' . $rattrapage['nom_ressource']) ?></strong><br>
        Le <?= esc(date('d/m/Y', strtotime($rattrapage['date_rattrapage']))) ?>
        à <?= esc(substr($rattrapage['heure_debut'], 0, 5)) ?>
        en salle <?= esc($rattrapage['salle']) ?>
    </p>

    <p>Cette action est définitive.</p>

    <?php echo form_open('rattrapage/refuser/' . $rattrapage['id_rattrapage']); ?>
    <?= form_hidden('_method', 'PATCH') ?>
    <div class="action-buttons">
        <a href="<?= base_url('rattrapage/modifier/' . $rattrapage['id_rattrapage']) ?>" class="btn-action btn-refuse" style="background-color: #6c757d; box-shadow: -4px -4px 0 #495057;">
            <span class="btn-icon">←</span> Non, revenir
        </a>
        <?php echo form_submit('submit', 'x Oui, annuler le rattrapage', 'class="btn-action btn-refuse" style="background-color: #dc3545; box-shadow: -4px -4px 0 #c82333;"'); ?>
    </div>
    <?php echo form_close(); ?>
</div>

<?= $this->endSection() ?>
