<?php
    function validerPanier($cnx, $panier){
       return creer($cnx, "INSERT INTO panier VALUES (NULL, '$panier', NOW())", [$panier]);
    }
?>