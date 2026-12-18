<?php
declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponnibilite;
use Bungalows\Reservation;

const FICHIER = __DIR__ . '/data/concurrence.sqlite';

$saisie = [
    'id_bungalow' => 2,
    'nom_client'  => 'Rakoto Andrianina',
    'email'       => 'rakoto@exemple.mg',
    'arrivee'     => '2027-04-05',
    'depart'      => '2027-04-08',
    'adultes'     => 2,
    'enfants'     => 0,
];

function baseNeuve(): void
{
    if (file_exists(FICHIER)) {
        unlink(FICHIER);
    }
    $db = connexion();
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

function connexion(): PDO
{
    $db = new PDO('sqlite:' . FICHIER);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 1); 
    return $db;
}

function libre(PDO $db, array $s): bool
{
    return Disponnibilite::estLibre($db, $s['id_bungalow'], $s['arrivee'], $s['depart']);
}

function inserer(PDO $db, array $s): void
{
    $db->prepare(
        'INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
         VALUES (?, ?, ?, ?, ?, ?, ?, 540000, 12000, 162000, ?)'
    )->execute([...array_values($s), '2026-12-18']);
}

function compter(PDO $db, array $s): int
{
    $r = $db->prepare('SELECT COUNT(*) FROM reservation WHERE id_bungalow = ? AND arrivee = ?');
    $r->execute([$s['id_bungalow'], $s['arrivee']]);
    return (int) $r->fetchColumn();
}

echo "(a) SANS VERROU", PHP_EOL;
baseNeuve();
$a = connexion();
$b = connexion();
$libreA = libre($a, $saisie);
$libreB = libre($b, $saisie); 
echo 'A voit : ', $libreA ? 'libre' : 'occupé', PHP_EOL;
echo 'B voit : ', $libreB ? 'libre' : 'occupé', PHP_EOL;
if ($libreA) {
    inserer($a, $saisie);
}
if ($libreB) {
    inserer($b, $saisie);
}
echo 'Réservations enregistrées : ', compter($a, $saisie), ' (double réservation)', PHP_EOL, PHP_EOL;

$a = $b = null; 
echo "(b) AVEC BEGIN IMMEDIATE", PHP_EOL;
baseNeuve();
$a = connexion();
$b = connexion();
$a->exec('BEGIN IMMEDIATE'); 
echo 'A voit : ', libre($a, $saisie) ? 'libre' : 'occupé', PHP_EOL;
try {
    Reservation::enregistrer($b, $saisie, 540000, 12000, 162000, '2026-12-18');
    echo 'B a réservé : ERREUR', PHP_EOL;
} catch (PDOException $e) {
    echo 'B refusé pendant que A est en cours : ', $e->getMessage(), PHP_EOL;
}
inserer($a, $saisie);
$a->exec('COMMIT');
$ok = Reservation::enregistrer($b, $saisie, 540000, 12000, 162000, '2026-12-18');
echo 'B réessaie après le COMMIT de A : ', $ok ? 'accepté : ERREUR' : 'refusé (occupé)', PHP_EOL;
echo 'Réservations enregistrées : ', compter($a, $saisie), PHP_EOL;

$a = $b = $e = null;
unlink(FICHIER);