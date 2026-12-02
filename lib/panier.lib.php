<?php
/**
 * Gere l'identifiant du panier dans la session de l'utilisateur.
 * @param object $cnx Objet de connexion BD.
 * @return int L'identifiant du panier.
 */
function validerPanierSession($cnx){
    if(!isset($_SESSION['idPanier'])){
        $idPanier = 0;
    // Si cookie
    if(isset($_COOKIE['teetim-panier'])){
        $numeroPanier = $_COOKIE['teetim-panier'];
        // Verifier que cette valeur se trouve dans la BD
        $idPanier = obtenirIdPanier($cnx, $numeroPanier);
    }

    if($idPanier===0){
        $numeroPanier = uniqid('teetim', true); //chaine de 29 caracteres
    setCookie('teetim-panier', $numeroPanier, time() + 365*24*60*60);
    $idPanier = creerPanier($cnx, $numeroPanier);
    }
    // Stocker le id du panier dans la *session utilisateur* (PHP)
    $_SESSION['idPanier'] = $idPanier;

    }
    
    return $idPanier;
    
}
    function ObtenirIdPanier($cnx, $numeroPanier) {
        $resultat = lire($cnx, "SELECT id FROM panier WHERE code = ?", [$numeroPanier]);
        if(count($resultat) > 0){
            return $resultat[0]->id;
        }
        return 0;
    }
    function creerPanier($cnx, $panier){
       return creer($cnx, "INSERT INTO panier VALUES (NULL, '$panier', NOW())", [$panier]);
    }
?>