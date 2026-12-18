-- Bonus B : la base refuse elle-même un chevauchement de réservations confirmées.
-- Périodes semi-ouvertes [arrivee, depart) : conflit si debut_existant < depart AND fin_existante > arrivee.
-- Usage : sqlite3 data/bungalows.sqlite < bonus-declencheur.sql

DROP TRIGGER IF EXISTS refuse_chevauchement;

CREATE TRIGGER refuse_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1 FROM reservation r
        WHERE r.id_bungalow = NEW.id_bungalow
          AND r.statut = 'CONFIRMEE'
          AND r.arrivee < NEW.depart
          AND r.depart > NEW.arrivee
    );
END;

-- Démonstration (à lancer à la main, après le déclencheur) :
--
-- 1. INSERT direct sur une période libre d'Ylang : accepté.
-- INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
-- VALUES (1, 'Essai', 'essai@exemple.mg', '2027-01-16', '2027-01-18', 2, 0, 'CONFIRMEE', 240000, 8000, 72000, '2026-12-18');
--
-- 2. INSERT direct qui chevauche Rasoa Miora (Ylang, 14 -> 16 janvier 2027) : refusé, erreur CHEVAUCHEMENT.
-- INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
-- VALUES (1, 'Essai', 'essai@exemple.mg', '2027-01-15', '2027-01-17', 2, 0, 'CONFIRMEE', 240000, 8000, 72000, '2026-12-18');
