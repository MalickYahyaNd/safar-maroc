-- mes requêtes pour le site (je les teste dans phpMyAdmin)
USE agence_voyages;

-- 1. Liste : tous les voyages avec le nom de leur destination (jointure)
SELECT voyages.titre, destinations.nom AS destination, voyages.date_depart, voyages.prix
FROM voyages
INNER JOIN destinations ON voyages.destination_id = destinations.id
ORDER BY voyages.date_depart;

-- 2. Filtre : les voyages à moins de 800 DH qui ne sont pas encore partis
SELECT titre, prix, date_depart FROM voyages
WHERE prix < 800 AND date_depart > CURDATE()
ORDER BY prix;

-- 3. Recherche : les voyages dont le titre ou la description contient « désert »
SELECT titre FROM voyages
WHERE titre LIKE '%désert%' OR description LIKE '%désert%';

-- 4. Tri et limite : les 3 voyages les plus chers
SELECT titre, prix FROM voyages ORDER BY prix DESC LIMIT 3;

-- 5. Nombre de personnes inscrites pour chaque voyage
-- je mets LEFT JOIN pour avoir aussi les voyages sans réservation
SELECT voyages.titre, voyages.places, SUM(reservations.nb_personnes) AS inscrits
FROM voyages
LEFT JOIN reservations ON reservations.voyage_id = voyages.id
GROUP BY voyages.id
ORDER BY inscrits DESC;

-- 6. Statistique : nombre de voyages et prix moyen par destination
SELECT destinations.nom, COUNT(voyages.id) AS nb, ROUND(AVG(voyages.prix), 2) AS prix_moyen
FROM destinations
LEFT JOIN voyages ON voyages.destination_id = destinations.id
GROUP BY destinations.id
ORDER BY nb DESC, destinations.nom;

-- 7. Les réservations sans numéro de téléphone (IS NULL, jamais = NULL)
SELECT nom, email FROM reservations WHERE telephone IS NULL;

-- 8. Contrainte : MySQL refuse car le voyage 1 a des réservations
-- DELETE FROM voyages WHERE id = 1;

-- 9. Le compte admin
-- je donne le rôle admin à un compte (après son inscription sur le site)
UPDATE utilisateurs SET role = 'admin' WHERE email = 'sara.alami@example.com';

-- je remets ce compte en client
UPDATE utilisateurs SET role = 'client' WHERE email = 'sara.alami@example.com';

-- je change le mot de passe de l'admin : je colle le hash fait avec password_hash()
-- (dans le terminal : C:\xampp\php\php.exe -r "echo password_hash('MonNouveauMotDePasse1', PASSWORD_DEFAULT);")
-- UPDATE utilisateurs SET mot_de_passe = 'le_hash_ici' WHERE email = 'admin@example.com';

-- je vois les comptes et leur rôle
SELECT id, nom, email, role FROM utilisateurs;
