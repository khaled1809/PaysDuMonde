<?php
$nom = null;
$surface = null;
$n_habitants = null;
$erreur = ["nom" => null, "surface" => null, "n_habitants" => null];

function connecter(): ?PDO
{
    require_once('config.php');

    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];
    try {
        $dsn = DB_HOST . DB_NAME;
        $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $connection;
    } catch (PDOException $e) {
        echo "Connexion à MySQL impossible : ", $e->getMessage();
        return null;
    }
}
?>
