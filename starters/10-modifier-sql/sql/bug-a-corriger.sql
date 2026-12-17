-- Objectif de ce fichier : passer le prix du Cahier (id 1) à 3.50, sans toucher aux autres produits.
-- Lancez-le, puis affichez tous les produits : le résultat est-il celui attendu ?
-- TODO 3 : corrigez cette requête pour qu'elle ne modifie que le Cahier.
UPDATE produits SET prix = 3.50;
