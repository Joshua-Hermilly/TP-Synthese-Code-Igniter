<?= $this->extend('layouts/default') ?>

<?= $this->section('pageType') ?>salle<?= $this->endSection() ?>

<?= $this->section('title') ?>
Liste des salles
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-index.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Salles
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-index-container">

    <!-- Section Tableau -->
    <div class="table-section">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Numéro de salle</th>
                    <th>Étage</th>
                    <th>Type de salle</th>
                    <th>Machines</th>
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
                                    <span class="etat-badge etat-termine">
                                        Oui
                                    </span>
                                <?php else: ?>
                                    <span class="etat-badge etat-refuse">
                                        Non
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php for ($i = count($salles); $i < 10; $i++): ?>
                        <tr class="empty-row">
                            <?php for ($j = 0; $j < 4; $j++): ?>
                                <td></td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-data">
                            Aucune salle trouvée
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>