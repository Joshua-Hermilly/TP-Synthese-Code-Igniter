<?= $this->extend('layouts/default') ?>

<?= $this->section('pageType') ?>salle<?= $this->endSection() ?>

<?= $this->section('title') ?>
Liste des salles
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/ds-detail.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/salle-index.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Salles
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
    $estDE      = (session()->get('fonction') === 'DE');
    $nbColonnes = $estDE ? 5 : 4;
?>

<div class="ds-index-container">

    <?php if (session()->getFlashdata('success')): ?>
		<div class="alert alert-success alert-dismissible fade show" id="message-succes" role="alert">
			<?= esc(session()->getFlashdata('success')) ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
		</div>
	<?php endif; ?>

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Numéro de salle</th>
                    <th>Étage</th>
                    <th>Type de salle</th>
                    <th>Machines</th>
                    <?php if ($estDE): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($salles)): ?>

                    <?php foreach ($salles as $salle): ?>
                        <tr>
                            <td><?= esc($salle['numero_salle']) ?></td>
                            <td><?= esc($salle['etage']) ?></td>
                            <td><?= esc($salle['type_salle']) ?></td>
                            <td>
                                <?php if ($salle['a_machine']): ?>
                                    <span class="etat-badge etat-termine">Oui</span>
                                <?php else: ?>
                                    <span class="etat-badge etat-refuse">Non</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($estDE): ?>
								<td class="text-nowrap">
									<a href="<?= site_url('salle/modifier/' . $salle['id_salle']) ?>"
									class="btn btn-link btn-sm p-0 me-2 text-secondary text-decoration-none action-discrete"
									title="Modifier">Modifier</a>

									<?= form_open('salle/supprimer/' . $salle['id_salle'], [
										'class'    => 'd-inline',
										'onsubmit' => "return confirm('Supprimer cette salle ?');",
									]) ?>
										<?= form_hidden('_method', 'DELETE') ?>
										<button type="submit"
												class="btn btn-link btn-sm p-0 text-secondary text-decoration-none action-discrete action-supprimer"
												title="Supprimer">Supprimer</button>
									<?= form_close() ?>
								</td>
							<?php endif; ?>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($salles); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < $nbColonnes; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="<?= $nbColonnes ?>" class="no-data">
                            Aucune salle trouvée
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination-container">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
