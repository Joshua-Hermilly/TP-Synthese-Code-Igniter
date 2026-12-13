<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('pageType') ?><?= esc($pageType) ?><?= $this->endSection() ?>
<?= $this->section('hideAddButton') ?>true<?= $this->endSection() ?>
<?= $this->section('backUrl') ?><?= site_url($backUrl) ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/profil.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/profil_modifier_mdp.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | <?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="auth-container compte-card mdp-card">
    <div class="mdp-header">
        <h2><?= esc($title) ?></h2>
        <?php if (! empty($description)): ?>
            <p class="subtitle"><?= esc($description) ?></p>
        <?php endif; ?>
    </div>

    <?= form_open($action, ['class' => 'form-mdp']); ?>
    <?php foreach ($fields as $field): ?>
        <div class="form-group">
            <?= form_label($field['label'], $field['name'], ['class' => 'mdp-label']); ?>

            <?php if (($field['type'] ?? 'text') === 'select'): ?>
                <?= form_dropdown(
                    $field['name'],
                    $field['options'],
                    set_value($field['name']),
                    ['id' => $field['name'], 'class' => 'mdp-input', 'required' => 'required']
                ); ?>
            <?php else: ?>
                <?php
                    $attributes = [
                        'name'     => $field['name'],
                        'id'       => $field['name'],
                        'value'    => set_value($field['name']),
                        'class'    => 'mdp-input',
                        'required' => 'required',
                    ];
                    foreach (['type', 'maxlength', 'placeholder'] as $attribute)
                    {
                        if (isset($field[$attribute]))
                        {
                            $attributes[$attribute] = (string) $field[$attribute];
                        }
                    }
                ?>
                <?= form_input($attributes); ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="form-buttons">
        <a href="<?= site_url($backUrl) ?>" class="btn-action btn-secondary">Annuler</a>
        <?= form_submit('ajouter', 'Ajouter', ['class' => 'btn-action btn-primary']); ?>
    </div>
    <?= form_close(); ?>
</div>
<?= $this->endSection(); ?>
