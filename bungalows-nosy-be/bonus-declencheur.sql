CREATE TRIGGER IF NOT EXISTS reservation_sans_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1 FROM reservation
        WHERE id_bungalow = NEW.id_bungalow
             AND statut = 'CONFIRMEE'
             AND arrivee < NEW.depart
             AND depart > NEW.arrivee
    );
END;
-- accepté
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, net, taxe, verse, cree_le)
VALUES (2, 'Rakoto Andrianina', 'rakoto@exemple.mg', '2027-04-05', '2027-04-08', 2, 540000, 12000, 162000, '2026-12-18');

-- refusé
INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, net, taxe, verse, cree_le)
VALUES (2, 'Rasoa Miora', 'rasoa@exemple.mg', '2027-04-07', '2027-04-10', 2, 540000, 12000, 162000, '2026-12-18');