c:\S5\MR ROJO\EXAMEN\kit-etudiant-bungalows\bungalows-nosy-be>php concurrence.php
(a) SANS VERROU
A voit : libre
B voit : libre
Réservations enregistrées : 2 (double réservation)

(b) AVEC BEGIN IMMEDIATE
A voit : libre
B refusé pendant que A est en cours : SQLSTATE[HY000]: General error: 5 database is locked
B réessaie après le COMMIT de A : refusé (occupé)
Réservations enregistrées : 1