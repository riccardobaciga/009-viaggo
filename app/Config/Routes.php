<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rotta predefinita
$routes->get('/', 'Home::index');

// Rotte per la Password Generator (immutate)
$routes->match(['get', 'post'], 'dashboard', 'DashboardController::index');

// Rotte per la Password Generator (immutate)
$routes->match(['get', 'post'], 'password', 'PasswordGenerator::index');

// Rotte UI per la gestione delle gite (TripController)
$routes->group('trips', function ($routes) {
    $routes->get('/', 'TripController::index');
    $routes->get('view/(:num)', 'TripController::show/$1');
    $routes->get('new', 'TripController::new');
    $routes->post('create', 'TripController::create');
    $routes->get('edit/(:num)', 'TripController::edit/$1');
    $routes->post('update/(:num)', 'TripController::update/$1');
    $routes->get('delete/(:num)', 'TripController::delete/$1');
});

// Rotte UI per la gestione delle gite (LinkController)
$routes->group('links', function ($routes) {
    // Vista principale per una gita
    $routes->get('trip/(:segment)', 'LinkController::index/$1');

    // 👥 Collegamento utenti alla gita
    $routes->get('user/add/(:segment)/(:segment)/(:segment)', 'LinkController::addUser/$1/$2/$3');
    $routes->get('user/remove/(:segment)/(:segment)', 'LinkController::removeUser/$1/$2');

    // 🗺️ Collegamento tracce alla gita
    $routes->get('track/add/(:segment)/(:segment)', 'LinkController::addTrack/$1/$2');
    $routes->get('track/remove/(:segment)/(:segment)', 'LinkController::removeTrack/$1/$2');

});

$routes->group('espenses', function ($routes) {
    $routes->get('trip/(:segment)', 'EspenseController::index/$1');
    // 💰 Collegamento spese alla gita
    $routes->get('add/(:segment)/(:segment)', 'EspenseController::addExpense/$1/$2');
    $routes->get('update/(:segment)/(:segment)', 'EspenseController::updateExpense/$1/$2');
    $routes->get('remove/(:segment)/(:segment)', 'EspenseController::removeExpense/$1/$2');
});

// Rotte UI per la gestione delle tracce (TrackController)
$routes->group('tracks', function ($routes) {
    $routes->get('/', 'TrackController::index');
    $routes->get('view/(:num)', 'TrackController::show/$1');
    $routes->get('new', 'TrackController::new');
    $routes->post('create', 'TrackController::create');
    $routes->get('edit/(:num)', 'TrackController::edit/$1');
    $routes->post('update/(:num)', 'TrackController::update/$1');
    $routes->get('delete/(:num)', 'TrackController::delete/$1');
    // visualizzazione GPX
    $routes->get('gpx/(:num)', 'TrackController::showGpx/$1');
});

// Rotte per gli ospiti (GuestController)
$routes->group('guest', function ($routes) {
                                                                  // Accesso iniziale tramite QR (solo nome)
    $routes->get('entra/(:num)', 'GuestController::showForm/$1'); // mostra form
    $routes->post('entra/(:num)', 'GuestController::entra/$1');   // gestisce accesso

    // Dashboard ospite
    $routes->get('dashboard/(:num)', 'GuestController::dashboard/$1');

                                                                   // Registrazione partendo da ospite
    $routes->get('registrati', 'GuestController::registratiForm'); // mostra form registrazione
    $routes->post('registrati', 'GuestController::registrati');    // gestisce registrazione
});

/*
personalizzate per l'autenticazione e l'amministrazione utenti

$routes->group('auth', ['namespace' => 'App\Controllers\Auth'], function($routes) {
    $routes->get('login', 'LoginController::index');
    $routes->post('login', 'LoginController::attemptLogin');
    $routes->get('logout', 'LoginController::logout');
    $routes->get('register', 'RegisterController::index');
    $routes->post('register', 'RegisterController::register');
    // altre rotte personalizzate
});
*/

// Rotte per l'amministrazione utenti (UserController)
$routes->group('users', ['namespace' => 'App\Controllers'], function ($routes) {
    // Ora tutte queste rotte puntano a App\Controllers\Admin\UserController
    $routes->get('/', 'UserController::index');
    $routes->get('create', 'UserController::create');
    $routes->post('store', 'UserController::store');
    $routes->get('edit/(:num)', 'UserController::edit/$1');
    $routes->post('update/(:num)', 'UserController::update/$1');

    $routes->post('delete/(:num)', 'UserController::delete/$1');
});

// Rotte di autenticazione fornite da Myth:Auth
service('auth')->routes($routes);
