<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Modifier une salle<?= $this->endSection() ?>
<?= $this->section('navbarTitle') ?>MySGRDS | Modifier la salle <?= esc($salle['numero_salle']) ?><?= $this->endSection() ?>
<?= $this->section('backUrl') ?><?= site_url('salle') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
	<?php
	
		$retour  = ! empty($errors);
		$numero  = $retour ? old('numero_salle') : $salle['numero_salle'];
		$etage   = $retour ? old('etage')        : $salle['etage'];
		$type    = $retour ? old('type_salle')   : $salle['type_salle'];
		$machine = $retour ? old('a_machine')    : $salle['a_machine'];
	?>

	<?php if (! empty($errors)): ?>
		<div class="alert alert-danger">
			<ul class="mb-0">
				<?php foreach ($errors as $erreur): ?>
					<li><?= esc($erreur) ?></li>
				<?php endforeach ?>
			</ul>
		</div>
	<?php endif ?>

	<?= form_open('salle/modifier/' . $salle['id_salle'], ['class' => 'col-md-6']) ?>
		<div class="mb-3">
			<label for="numero_salle" class="form-label">Numéro</label>
			<input type="text" class="form-control" id="numero_salle" name="numero_salle" maxlength="10" required value="<?= esc($numero) ?>">
		</div>

		<div class="mb-3">
			<label for="etage" class="form-label">Étage</label>
			<input type="number" class="form-control" id="etage" name="etage" required value="<?= esc($etage) ?>">
		</div>

		<div class="mb-3">
			<label for="type_salle" class="form-label">Type</label>
			<input type="text" class="form-control" id="type_salle" name="type_salle" maxlength="5" required value="<?= esc($type) ?>">
		</div>

		<div class="form-check mb-3">
			<input type="checkbox" class="form-check-input" id="a_machine" name="a_machine" value="1" <?= $machine ? 'checked' : '' ?>>
			<label for="a_machine" class="form-check-label">Salle machine</label>
		</div>

		<button type="submit" class="btn btn-custom">Enregistrer</button>
		<a class="btn btn-outline-secondary" href="<?= site_url('salle') ?>">Annuler</a>
	<?= form_close() ?>
<?= $this->endSection() ?>