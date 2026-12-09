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

// Profil
$routes->get('profil', 'ProfilController::afficher');
$routes->post('profil', 'ProfilController::mettreAJour');

$routes->get('profil/modifier', 'ProfilController::modifier');
$routes->post('profil/mettre-a-jour', 'ProfilController::mettreAJour');

$routes->get('profil/modifier-mot-de-passe', 'ProfilController::modifierMotDePasse');
$routes->post('profil/sauvegarder', 'ProfilController::sauvegarderMotDePasse');

$routes->get('profil/creer-enseignant', 'ProfilController::creerEnseignant');
$routes->post('profil/sauvegarder-enseignant', 'ProfilController::sauvegarderEnseignant');

$routes->get('profil/gestion-ressources', 'ProfilController::gererRessources');
$routes->post('profil/update-ressources', 'ProfilController::mettreAJourRessources');
$routes->get('profil/getResourcesBySemester', 'ProfilController::getRessourcesParSemestre');

// Mot de passe oublié
$routes->get('mot-de-passe-oublie', 'Auth::forgotPassword');
$routes->post('mot-de-passe-oublie', 'Auth::doForgotPassword');

$routes->get('reinitialiser/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reinitialiser/(:segment)', 'Auth::doResetPassword/$1');

// DS
$routes->get('ds', 'DsController::index');
$routes->get('ds/ajouter', 'DsController::ajout');
$routes->post('ds/sauvegarder', 'DsController::save');
$routes->get('ds/detail/(:num)', 'DsController::detail/$1');
$routes->get('ds/valider/(:num)', 'DsController::validerRattrapage/$1');
$routes->get('ds/refuser/(:num)', 'DsController::refuserRattrapage/$1');
$routes->get('ds/modifier/(:num)', 'DsController::modifier/$1');
$routes->post('ds/modifier/(:num)', 'DsController::update/$1');
$routes->get('ds/getResourcesBySemester', 'DsController::getResourcesBySemester');
$routes->get('ds/getTeachersByResource', 'DsController::getTeachersByResource');
$routes->get('ds/getStudentsBySemester', 'DsController::getStudentsBySemester');


// Rattrapage
$routes->get('rattrapage', 'RattrapageController::index');
$routes->get('rattrapage/ajouter/(:num)', 'RattrapageController::ajout/$1');
$routes->post('rattrapage/sauvegarder/(:num)', 'RattrapageController::save/$1');
$routes->get('rattrapage/detail/(:num)', 'RattrapageController::detail/$1');
$routes->get('rattrapage/modifier/(:num)', 'RattrapageController::modifier/$1');
$routes->post('rattrapage/modifier/(:num)', 'RattrapageController::update/$1');
$routes->get('rattrapage/refuser/(:num)', 'RattrapageController::refuser/$1');

