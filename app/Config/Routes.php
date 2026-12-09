<?php

use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */
// Auth
$routes->get('/', 'Auth::login');
$routes->get('connecter', 'Auth::login');
$routes->post('connecter', 'Auth::doLogin');

$routes->get('deconnecter', 'Auth::logout');

// Profile
$routes->get('profil', 'Profil::index');
$routes->post('profil', 'Profil::update');

$routes->get('profil/modifier', 'Profil::edit');
$routes->post('profil/mettre-a-jour', 'Profil::update');

$routes->get('profil/modifier-mot-de-passe', 'Profil::change_password');
$routes->post('profil/sauvegarder', 'Profil::save_password');

$routes->get('profil/creer-enseignant', 'Profil::create_teacher');
$routes->post('profil/sauvegarder-enseignant', 'Profil::store_teacher');

$routes->get('profil/gestion-ressources', 'Profil::gestionRessources');
$routes->post('profil/update-ressources', 'Profil::updateRessources');
$routes->get('profil/getResourcesBySemester', 'Profil::getResourcesBySemester');


// Mot de passe oublié
$routes->get('mot-de-passe-oublie', 'Auth::forgotPassword');
$routes->post('mot-de-passe-oublie', 'Auth::doForgotPassword');

$routes->get('reinitialiser/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reinitialiser/(:segment)', 'Auth::doResetPassword/$1');

// DS
$routes->get('ds', 'DS::index');
$routes->get('ds/ajouter', 'DS::ajout');
$routes->post('ds/sauvegarder', 'DS::save');
$routes->get('ds/detail/(:num)', 'DS::detail/$1');
$routes->get('ds/valider/(:num)', 'DS::validerRattrapage/$1');
$routes->get('ds/refuser/(:num)', 'DS::refuserRattrapage/$1');
$routes->get('ds/modifier/(:num)', 'DS::modifier/$1');
$routes->post('ds/modifier/(:num)', 'DS::update/$1');
$routes->get('ds/getResourcesBySemester', 'DS::getResourcesBySemester');
$routes->get('ds/getTeachersByResource', 'DS::getTeachersByResource');
$routes->get('ds/getStudentsBySemester', 'DS::getStudentsBySemester');


// Rattrapage
$routes->get('rattrapage', 'RattrapageController::index');
$routes->get('rattrapage/ajouter/(:num)', 'RattrapageController::ajout/$1');
$routes->post('rattrapage/sauvegarder/(:num)', 'RattrapageController::save/$1');
$routes->get('rattrapage/detail/(:num)', 'RattrapageController::detail/$1');
$routes->get('rattrapage/modifier/(:num)', 'RattrapageController::modifier/$1');
$routes->post('rattrapage/modifier/(:num)', 'RattrapageController::update/$1');
$routes->get('rattrapage/annuler/(:num)', 'RattrapageController::confirmerAnnulation/$1');
$routes->post('rattrapage/refuser/(:num)', 'RattrapageController::refuser/$1');

