<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Gestion des ressources associées<?= $this->endSection() ?>

<?= $this->section('pageType'); ?>profil<?= $this->endSection(); ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Gestion des ressources
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/gestion-ressources.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h2>Gérer vos ressources associées</h2>

<?php if(session()->getFlashdata('message')): ?>
<div class="alert alert-success">
    <?= esc(session()->getFlashdata('message')) ?>
</div>
<?php endif; ?>

<?= form_open('profil/gestion-ressources', ['method' => 'get']) ?>
<div class="form-group">
    <?= form_label('Sélectionnez un semestre', 'semester-select') ?>
    <?= form_dropdown('semester', $semestres, $semestre, ['id' => 'semester-select', 'class' => 'form-select']) ?>
    <button type="submit" class="btn btn-secondary mt-2">Afficher les ressources</button>
</div>
<?= form_close() ?>

<?= form_open('profil/update-ressources') ?>
    <?= form_hidden('_method', 'PUT') ?>
    <?= form_hidden('semester', $semestre) ?>

    <ul id="resources-list">
        <?php if (empty($ressources)): ?>
            <li>Aucune ressource disponible pour ce semestre.</li>
        <?php else: ?>
            <?php $selection = (array) old('resources', $enseignantRessource); ?>
            <?php foreach ($ressources as $ressource): ?>
                <?php $code = $ressource['code_ressource']; ?>
                <li>
                    <label for="ressource_<?= esc($code, 'attr') ?>">
                        <?= form_checkbox('resources[]', $code, in_array($code, $selection, true), ['id' => 'ressource_' . $code]) ?>
                        <?= esc($code . ' - ' . $ressource['nom_ressource']) ?>
                    </label>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<?= $this->endSection() ?>
