<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Controleur::index');
$routes->post('/','Controleur::index');
$routes->get('/connexion', "Controleur::connexion");
$routes->post('/connexion',"Controleur::connexion");
$routes->get('/fiche_frais','Controleur::fiche_frais');
$routes->post('/fiche_frais',"Controleur::fiche_frais");
$routes->get("/fiche-note-frais","Controleur::fiche_note_frais");
$routes->get("/frais-forfait","Controleur::frais_forfait");
$routes->get("/fiche-frais-for-frait","Controleur::fiche_frais_for_frait");
$routes->post("/fiche-frais-for-frait","Controleur::fiche_frais_for_frait");