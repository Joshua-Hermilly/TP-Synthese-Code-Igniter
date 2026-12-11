<?= $this->extend('layouts/default') ?>
<?= $this->section('pageType'); ?>rattrapage<?= $this->endSection(); ?>

<?= $this->section('title') ?>
Ajouter Rattrapage
<?= $this->endSection() ?>

<?= $this->section('backUrl') ?><?= base_url('ds/detail/' . $DSInformation['idDs']) ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/ds-ajout.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/rattrapage.css') ?>" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('navbarTitle') ?>
MySGRDS | Ajouter Rattrapage
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ds-ajout-container">
    <?php echo form_open('rattrapage/sauvegarder/' . $DSInformation['idDs']); ?>
    
    <div class="ds-ajout-layout">

        <div class="evaluation-section">
            <h2 class="section-title">Évaluation</h2>
            
            <div class="form-group">
                <label>Semestre</label>
                <div class="info-value"><?= esc($DSInformation['semester']) ?></div>
            </div>

            <div class="form-group">
                <label>Ressource</label>
                <div class="info-value info-value-long"><?= esc($DSInformation['resource']) ?></div>
            </div>

            <div class="form-group">
                <label>Professeur</label>
                <div class="info-value"><?= esc($DSInformation['teacher']) ?></div>
            </div>

            <div class="form-group">
                <label>Date du DS initial</label>
                <div class="info-value"><?= esc(date('d/m/Y', strtotime($DSInformation['date']))) ?></div>
            </div>

            <div class="form-group-row">
                <div class="form-group half">
                    <label for="date">Date</label>
                    <?php echo form_input([
                        'name' => 'date',
                        'id' => 'date',
                        'type' => 'date',
                        'class' => 'form-input',
                        'value' => set_value('date'),
                        'required' => true
                    ]); ?>
                    <?= validation_show_error('date') ?>
                </div>

                <div class="form-group half">
                    <label for="hour">Heure</label>
                    <?php echo form_input([
                        'name' => 'hour',
                        'id' => 'hour',
                        'type' => 'time',
                        'class' => 'form-input',
                        'value' => set_value('hour'),
                        'required' => true,
                        'placeholder' => '13:45'
                    ]); ?>
                    <?= validation_show_error('hour') ?>
                </div>
            </div>

            <div class="form-group-row">
                <div class="form-group half">
                    <label for="type">Type</label>
                    <?php echo form_dropdown('type', $types, set_value('type', $DSInformation['type']), 'class="form-select" id="type"'); ?>
                    <?= validation_show_error('type') ?>
                </div>

                <div class="form-group half">
                    <label for="room">Salle</label>
                    <?php echo form_dropdown(
                        'room',
                        ['' => 'Choisir une salle'] + $salles,
                        $salleChoisie ?? '',
                        'class="form-select" id="room" required'
                    ); ?>

                    <?php // Pas de JS : le bouton renvoie le formulaire pour afficher le type de la salle choisie ?>
                    <button type="submit" name="actualiser_salle" value="1" formnovalidate class="btn-recherche">Actualiser la salle</button>

                    <?php if ($typeSalle !== null): ?>
                        <div class="info-value">Type de salle : <?= esc($typeSalle) ?></div>
                    <?php endif; ?>

                    <?= validation_show_error('room') ?>
                </div>
            </div>

            <div class="form-group">
                <label for="duration">Durée de l'évaluation</label>
                <?php echo form_input([
                    'name' => 'duration',
                    'id' => 'duration',
                    'type' => 'time',
                    'class' => 'form-input',
                    'value' => set_value('duration'),
                    'required' => true,
                    'placeholder' => '01:30'
                ]); ?>
                <?= validation_show_error('duration') ?>
            </div>
        </div>


        <div class="students-section">
            <h2 class="section-title">Étudiants</h2>
            
            <div class="search-input-group form-recherche">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Rechercher un étudiant..."
                    id="student-search"
                    value="<?= esc($keyword ?? '') ?>"
                >
                <?php // La recherche passe par le formulaire principal : le contrôleur mémorise d'abord les cases cochées ?>
                <button type="submit" name="rechercher" value="1" formnovalidate class="btn-recherche">Rechercher</button>
            </div>

            <div class="students-table-container">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Identifiant</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Semestre</th>
                            <th>Absence</th>
                            <th>Rattrapage</th>
                        </tr>
                    </thead>
                    <tbody id="students-tbody">
                        <?php if (!empty($students)): ?>

                            <?php 
                            foreach ($students as $student): 
                                $sid = esc($student['id']);
                            ?>
                            <tr>
                                <td><?= esc($student['id']) ?></td>
                                <td><?= esc(strtoupper($student['nom'])) ?></td>
                                <td><?= esc(ucfirst($student['prenom'])) ?></td>
                                <td><?= esc($student['semestre'] ?? '') ?></td>
                                <td><?= $student['justifie'] ? 'Justifié' : 'Non justifié' ?></td>
                                <td>
                                    <?php echo form_hidden('affiches[]', $student['id']); ?>
                                    <?php echo form_checkbox("justify[{$sid}]", 'on', isset($selection[$student['id']])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                                
                            <?php for ($i = count($students ?? []); $i < 10; $i++): ?>
                                <tr class="empty-row">
                                    <?php for ($j = 0; $j < 6; $j++): ?>
                                        <td></td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endfor; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="no-data">Aucun élève trouvé</td>
                            </tr>
                        <?php endif; ?>


                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="submit-container">
        <?php echo form_submit('submit', '+ Ajouter le Rattrapage', 'class="btn-submit"'); ?>
    </div>
    
    <?php echo form_close(); ?>
</div>

<?= $this->endSection() ?>