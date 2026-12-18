<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\AccueilController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$controller = new AccueilController();
Flight::route('GET /', [$controller, 'accueil']);
Flight::route('POST /devis', [$controller, 'devis']);
Flight::route('POST /rechercher-disponibilite', [$controller, 'rechercherDisponibilite']);
Flight::route('POST /reserver', [$controller, 'reserver']);
Flight::route('POST /annuler/@id', [$controller, 'annuler']);

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation

Flight::start();
