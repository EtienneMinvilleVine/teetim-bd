<?php

/******************Librairie de code pour gerer le catalogue des produits */
function obtenirThemes($cnx) {
	return lire($cnx, "SELECT * FROM theme");
}

function obtenirProduits($cnx, $filtre, $tri) {
     // Comme le $tri n'est pas une valeur de donnees, on ne peut pas utiliser les placeholders(?)
     //Donc il faut s'assurer que cette variable ne contient rien d'autre qu'une valeur dans une liste de valeurs permises...

     $tri = in_array($tri, ["prix DESC", "prix ASC", "nom DESC", "nom ASC", "dac DESC", "ventes DESC"]) ? $tri : "RAND()";
     $clauseWhere = $filtre=="tous" ? "" : " WHERE thm_id=? ";
     $params = ($filtre=="tous") ? [] : [$filtre];
     return lire($cnx, "SELECT * FROM produit $clauseWhere ORDER BY $tri", $params);
}
