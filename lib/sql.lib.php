

<?php
// Configuration de connexion a deplacer dans un endroit secure (pas vu en classe)
const HOTE = "db";
const UTIL = "teetim";
const MDP = "teetim";
const BD = "teetim";
// Librairie des fonctions d'integration su SGBDR
function connexion()
{
    $dsn = "mysql:host=" . HOTE . ";dbname=" . BD . ";charset=utf8mb4";
    $cnx = new PDO($dsn, UTIL, MDP, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ]);
    return $cnx;
}
/**
 * Execute une requete parametree.
 * @param PDO $cnx Objet de connexion PDO.
 * @param string $req Chaine de requete SQL.
 * @param array $params Tableau des valeurs a remplacer dans les parametres (par defaut : tableau vide).
 * @return object[] Tableau d'objets representants chaque enregistrement du jeu d'enregistrements 
 *                                                                correspond a la requete SELECT.
 */
function requete($cnx, $req, $params=[])
{
    $stmt = $cnx->prepare($req);
    if ($stmt === false) {
        return false;
    }
    $resultat = $stmt->execute($params);
    return $resultat ? $stmt : false;
}
/**
 * @param PDO //objet de connexion PDO
 * @param string $req Chaine de requete SQL de type INSERT.
 * @param array $params Tableau des valeurs a remplacer dans la commande INSERT.
 * @return int|false Identifiant auto-genere de la derniere ligne inseree, false si la requete echoue.
 */
function creer($cnx, $req, $params=[]) {
    $res = requete($cnx, $req, $params);
    return $res ? $cnx->lastInsertId() : false;
}

function lire($cnx, $req, $params=[]) {
    $res = requete($cnx, $req, $params);
    if($res===false){
        return[];
    }
    return $res->fetchAll();
}

function modifier() {}

function supprimer() {}
