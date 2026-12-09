<?php

use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */
// AuthController

$routes->get('/', 'AuthController::login');
$routes->get('connecter', 'AuthController::login');
$routes->post('connecter', 'AuthController::doLogin');

// Mot de passe oublié
$routes->get('mot-de-passe-oublie', 'AuthController::forgotPassword');
$routes->post('mot-de-passe-oublie', 'AuthController::doForgotPassword');

$routes->get('reinitialiser/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reinitialiser/(:segment)', 'AuthController::doResetPassword/$1');

// Utilisateurs connectes
$routes->group('', ['filter' => 'connexion'], function ($routes)
{
	$routes->get('deconnecter', 'AuthController::logout');

	// Profil
	$routes->group('profil', function ($routes)
	{
		$routes->get('', 'Profil::index');
		$routes->post('', 'Profil::update');
		$routes->get('modifier', 'Profil::edit');
		$routes->post('mettre-a-jour', 'Profil::update');
		$routes->get('modifier-mot-de-passe', 'Profil::change_password');
		$routes->post('sauvegarder', 'Profil::save_password');
		$routes->get('creer-enseignant', 'Profil::create_teacher');
		$routes->post('sauvegarder-enseignant', 'Profil::store_teacher');
		$routes->get('gestion-ressources', 'Profil::gestionRessources');
		$routes->post('update-ressources', 'Profil::updateRessources');
		$routes->get('getResourcesBySemester', 'Profil::getResourcesBySemester');
	});

	// DS
	$routes->group('ds', function ($routes)
	{
		$routes->get('', 'DS::index');
		$routes->get('detail/(:num)', 'DS::detail/$1');
		$routes->get('getResourcesBySemester', 'DS::getResourcesBySemester');
		$routes->get('getTeachersByResource', 'DS::getTeachersByResource');
		$routes->get('getStudentsBySemester', 'DS::getStudentsBySemester');

		$routes->group('', ['filter' => 'estDE'], function ($routes)
		{
			$routes->get('ajouter', 'DS::ajout');
			$routes->post('sauvegarder', 'DS::save');
			$routes->get('modifier/(:num)', 'DS::modifier/$1');
			$routes->post('modifier/(:num)', 'DS::update/$1');
		});

		$routes->group('', ['filter' => 'estENS'], function ($routes)
		{
			$routes->get('valider/(:num)', 'DS::validerRattrapage/$1');
			$routes->get('refuser/(:num)', 'DS::refuserRattrapage/$1');
		});
	});

	// Rattrapage
	$routes->group('rattrapage', function ($routes)
	{
		$routes->get('', 'RattrapageController::index');
		$routes->get('detail/(:num)', 'RattrapageController::detail/$1');

		$routes->group('', ['filter' => 'estENS'], function ($routes)
		{
			$routes->get('ajouter/(:num)', 'RattrapageController::ajout/$1');
			$routes->post('sauvegarder/(:num)', 'RattrapageController::save/$1');
			$routes->get('modifier/(:num)', 'RattrapageController::modifier/$1');
			$routes->post('modifier/(:num)', 'RattrapageController::update/$1');
			$routes->get('refuser/(:num)', 'RattrapageController::refuser/$1');
		});
	});
});


