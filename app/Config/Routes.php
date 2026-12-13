<?php

use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */
// AuthController
$routes->get ('/'        , 'AuthController::index');
$routes->get ('connecter', 'AuthController::index');
$routes->post('connecter', 'AuthController::login');

// Mot de passe oublié
$routes->get ('mot-de-passe-oublie'     , 'AuthController::forgotPassword');
$routes->post('mot-de-passe-oublie'     , 'AuthController::doForgotPassword');
$routes->get ('reinitialiser/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reinitialiser/(:segment)', 'AuthController::doResetPassword/$1');

// Utilisateurs connectes
$routes->group('', ['filter' => 'connexion'], function ($routes)
{
	$routes->get('deconnecter', 'AuthController::logout');

	$routes->group('profil', function ($routes)
	{
		// Profil
		$routes->get (''                      , 'ProfilController::afficher');
		$routes->put (''                      , 'ProfilController::mettreAJour');
    
		$routes->get ('modifier'              , 'ProfilController::modifier');
		$routes->put ('mettre-a-jour'         , 'ProfilController::mettreAJour');

		$routes->get ('modifier-mot-de-passe' , 'ProfilController::modifierMotDePasse');
		$routes->put ('sauvegarder'           , 'ProfilController::sauvegarderMotDePasse');

		$routes->get ('gestion-ressources'    , 'ProfilController::gererRessources');
		$routes->put ('update-ressources'     , 'ProfilController::mettreAJourRessources');
		$routes->get ('getResourcesBySemester', 'ProfilController::getRessourcesParSemestre');
	});

	$routes->group('ds', function ($routes)
	{
		// DS
		$routes->get (''             , 'DsController::index');
		$routes->get ('detail/(:num)', 'DsController::detail/$1');
		$routes->post('actualiser'   , 'DsController::actualiserAjout');


		$routes->group('', ['filter' => 'estDE'], function ($routes)
		{
			$routes->get ('ajouter'        , 'DsController::ajout');
			$routes->post('sauvegarder'    , 'DsController::save');
			$routes->get ('modifier/(:num)', 'DsController::modifier/$1');
			$routes->put ('modifier/(:num)', 'DsController::update/$1');
		});

		$routes->group('', ['filter' => 'estENS'], function ($routes)
		{
			$routes->get  ('valider/(:num)', 'DsController::validerRattrapage/$1');
			$routes->patch('refuser/(:num)', 'DsController::refuserRattrapage/$1');
		});
	});

	$routes->group('rattrapage', function ($routes)
	{
		// Rattrapage
		$routes->get('', 'RattrapageController::index');
		$routes->get('detail/(:num)', 'RattrapageController::detail/$1');

		$routes->group('', ['filter' => 'estENS'], function ($routes)
		{
			$routes->get  ('annuler/(:num)'    , 'RattrapageController::confirmerAnnulation/$1');
			$routes->get  ('ajouter/(:num)'    , 'RattrapageController::ajout/$1');
			$routes->post ('sauvegarder/(:num)', 'RattrapageController::save/$1');
			$routes->get  ('modifier/(:num)'   , 'RattrapageController::modifier/$1');
			$routes->put  ('modifier/(:num)'   , 'RattrapageController::update/$1');
			$routes->patch('refuser/(:num)'    , 'RattrapageController::refuser/$1');
		});
	});

	$routes->group('salle', function ($routes)
	{
		$routes->get('', 'SalleController::index');

		$routes->group('', ['filter' => 'estDE'], function ($routes)
		{
			$routes->get ('ajouter'           , 'SalleController::ajout');
			$routes->post('sauvegarder'       , 'SalleController::ajouterSalle');
   
			$routes->get ('modifier/(:num)'   , 'SalleController::modifier/$1');
			$routes->put ('modifier/(:num)'   , 'SalleController::modifierSalle/$1');

			$routes->delete('supprimer/(:num)', 'SalleController::supprimerSalle/$1');
		});
	});

	$routes->group('eleves', ['filter' => 'estDE'], function ($routes)
	{
		// Eleves
		$routes->get   (''                    , 'ElevesController::index');
		$routes->get   ('ajouter'             , 'ElevesController::ajout');
		$routes->post  ('importer'            , 'ElevesController::importer');
		$routes->post  ('ajouter'             , 'ElevesController::ajouter');
		$routes->get   ('modifier/(:segment)' , 'ElevesController::modifier/$1');
		$routes->put   ('modifier/(:segment)' , 'ElevesController::mettreAJour/$1');
		$routes->get   ('supprimer/(:segment)', 'ElevesController::confirmerSuppression/$1');
		$routes->delete('supprimer/(:segment)', 'ElevesController::supprimer/$1');
	});

	$routes->group('ressources', ['filter' => 'estDE'], function ($routes)
	{
		// Ressources
		$routes->get   (''                    , 'RessourcesController::index'         );
		$routes->get   ('ajouter'             , 'RessourcesController::ajout'          );
		$routes->post  ('ajouter'             , 'RessourcesController::ajouter'       );
		$routes->get   ('modifier/(:segment)' , 'RessourcesController::modifier/$1'   );
		$routes->put   ('modifier/(:segment)' , 'RessourcesController::mettreAJour/$1');
		$routes->get   ('supprimer/(:segment)', 'RessourcesController::confirmerSuppression/$1');
		$routes->delete('supprimer/(:segment)', 'RessourcesController::supprimer/$1'  );
	});

	$routes->group('enseignants', ['filter' => 'estDE'], function ($routes)
	{
		// Enseignants
		$routes->get   (''                    , 'EnseignantController::index'         );
		$routes->get   ('ajouter'             , 'EnseignantController::ajout'          );
		$routes->post  ('ajouter'             , 'EnseignantController::ajouter'       );
		$routes->get   ('modifier/(:segment)' , 'EnseignantController::modifier/$1'   );
		$routes->put   ('modifier/(:segment)' , 'EnseignantController::mettreAJour/$1');
		$routes->get   ('supprimer/(:segment)', 'EnseignantController::confirmerSuppression/$1');
		$routes->delete('supprimer/(:segment)', 'EnseignantController::supprimer/$1'  );
	});
});