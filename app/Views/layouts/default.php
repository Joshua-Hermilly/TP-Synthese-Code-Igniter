<?php
    use App\Models\EnseignantModel;

    $session       = session();
    $userFirstName = '';
    $userName      = '';
    $photoUrl      = $session->get('photo');

    if ($session->get('connected'))
    {
        $model = new EnseignantModel();
        $user  = $model->find($session->get('code'));

        if ($user)
        {
            $userFirstName = $user['prenom'];
            $userName      = $user['nom'];

            if (empty($photoUrl) && !empty($user['photo']))
            {
                $photoUrl = $user['photo'];
                $session->set('photo', $photoUrl);
            }
        }
    }

    helper('profil');
    $finalUrl = url_photo_profil($photoUrl);

    $uri      = service('uri');
    $segment1 = '';
    if ($uri->getTotalSegments() > 0)
    {
        $segment1 = $uri->getSegment(1);
    }

    $role = $session->get('fonction');
?>

<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>MySGRDS | <?= $this->renderSection('title') ?></title>
	<meta name="description" content="Application MySGRDS" />
	<link rel="icon" href="<?= base_url('Logo.ico') ?>" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link href="<?= base_url('assets/css/default.css') ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/css/header.css') ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/css/footer.css') ?>" rel="stylesheet" />
	<?= $this->renderSection('styles') ?>
</head>

<body class="d-flex flex-column min-vh-100">
	<!-- Navbar -->
	<nav class="navbar navbar-expand-lg my-navbar">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="d-flex align-items-center">
				<?php $backUrl = $this->renderSection('backUrl'); ?>
				<?php if (!empty(trim($backUrl))): ?>
					<a class="btn btn-square me-2" href="<?= esc(trim($backUrl), 'attr') ?>"><span class="arrow-left">←</span></a>
				<?php endif; ?>
				<a class="btn btn-custom me-2 <?= ($segment1 == 'rattrapage') ? 'active' : '' ?>" href="<?= base_url('rattrapage') ?>">Rattrapage</a>
				<a class="btn btn-custom me-2 <?= ($segment1 == 'ds') ? 'active' : '' ?>" href="<?= base_url('ds') ?>">DS</a>
				<?php if ($role === 'DE'): ?>
					<?php
						$pagesGestion = [
							'eleves'      => ['libelle' => 'Élèves'     ],
							'ressources'  => ['libelle' => 'Ressources' ],
							'enseignants' => ['libelle' => 'Enseignants'],
							'salle'       => ['libelle' => 'Salles'     ],
						];
						$gestionActive = isset($pagesGestion[$segment1]);
					?>
					<!-- Menu Gestion : regroupe les pages réservées au directeur des études -->
					<div class="dropdown">
						<button class="btn btn-custom me-2 dropdown-toggle <?= $gestionActive ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
							Gestion<?= $gestionActive ? ' · ' . esc($pagesGestion[$segment1]['libelle']) : '' ?>
						</button>
						<ul class="dropdown-menu menu-gestion">
							<?php foreach ($pagesGestion as $page => $infos): ?>
								<li>
									<a class="dropdown-item <?= ($segment1 === $page) ? 'active' : '' ?>" href="<?= base_url($page) ?>">
										<?= esc($infos['libelle']) ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
			<div class="navbar-title">
				<?= $this->renderSection('navbarTitle') ?>
			</div>
			<?php $pageType = $this->renderSection('pageType'); ?>
			<?php $masquerBoutonAjout = trim((string) $this->renderSection('hideAddButton')) === 'true'; ?>
			<div class="d-flex align-items-center" style="gap: 15px;">
				<?php
					$actionsAjout = [
						'ds'         => ['url' => 'ds/ajouter'         , 'libelle' => 'un DS'],
						'salle'      => ['url' => 'salle/ajouter'      , 'libelle' => 'une salle'],
						'enseignants'=> ['url' => 'enseignants/ajouter', 'libelle' => 'un enseignant'],
						'eleves'     => ['url' => 'eleves/ajouter'     , 'libelle' => 'un élève'],
						'ressources' => ['url' => 'ressources/ajouter' , 'libelle' => 'une ressource'],
					];
				?>
				<?php if ($role === 'DE' && ! $masquerBoutonAjout && isset($actionsAjout[$pageType])): ?>
					<a class="btn btn-custom me-2" href="<?= base_url($actionsAjout[$pageType]['url']) ?>">
						+ Ajouter <?= esc($actionsAjout[$pageType]['libelle']) ?>
					</a>
				<?php endif; ?>

				<?php if ($userFirstName && $userName): ?>
					<div class="navbar-profile-name" style="font-weight:600; color:#222; font-family: 'Itim', cursive; line-height: 1.2; text-align: right;">
						<div><?= esc($userFirstName) ?></div>
						<div><?= esc($userName) ?></div>
					</div>
				<?php endif; ?>

				<a class="btn btn-custom-profile <?= ($segment1 == 'profil') ? 'active' : '' ?>" href="<?= base_url('profil') ?>">
					<img class="navbar-profile-img" src="<?= esc($finalUrl, 'attr') ?>" alt="Profil" />
				</a>
			</div>
		</div>
	</nav>
	
    <!-- Contenu principal -->
	<main class="container my-4 flex-grow-1">
		<?= $this->renderSection('content') ?>
	</main>

	<!-- Footer -->
	<footer class="footer-iae">
		<div class="container">
			<p class="mb-0">&copy; <?= date('Y') ?> MySGRDS</p>
		</div>
	</footer>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

	<?php if ($session->getFlashdata('error')): ?>
		<script>
			alert('<?= esc($session->getFlashdata('error'), 'js') ?>');
		</script>
	<?php endif; ?>

	<?= $this->renderSection('scripts') ?>

</body>

</html>
