<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Ajouter une salle<?= $this->endSection() ?>
<?= $this->section('navbarTitle') ?>MySGRDS | Ajouter une salle<?= $this->endSection() ?>
<?= $this->section('backUrl') ?><?= site_url('salle') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
	<?php if (! empty($errors)): ?>
		<div class="alert alert-danger">
			<ul class="mb-0">
				<?php foreach ($errors as $erreur): ?>
					<li><?= esc($erreur) ?></li>
				<?php endforeach ?>
			</ul>
		</div>
	<?php endif ?>

	<?= form_open('salle/sauvegarder', ['class' => 'col-md-6']) ?>
		<div class="mb-3">
			<label for="numero_salle" class="form-label">Numéro</label>
			<input type="text" class="form-control" id="numero_salle" name="numero_salle" maxlength="10" required value="<?= esc(old('numero_salle')) ?>">
		</div>

		<div class="mb-3">
			<label for="etage" class="form-label">Étage</label>
			<input type="number" class="form-control" id="etage" name="etage" required value="<?= esc(old('etage')) ?>">
		</div>

		<div class="mb-3">
			<label for="type_salle" class="form-label">Type</label>
			<input type="text" class="form-control" id="type_salle" name="type_salle" maxlength="5" required value="<?= esc(old('type_salle')) ?>">
		</div>

		<div class="form-check mb-3">
			<input type="checkbox" class="form-check-input" id="a_machine" name="a_machine" value="1" <?= old('a_machine') ? 'checked' : '' ?>>
			<label for="a_machine" class="form-check-label">Salle machine</label>
		</div>

		<button type="submit" class="btn btn-custom">Ajouter</button>
		<a class="btn btn-outline-secondary" href="<?= site_url('salle') ?>">Annuler</a>
	<?= form_close() ?>
<?= $this->endSection() ?>
