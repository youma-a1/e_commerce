<?php
/**
 * Configuration de la base de données
 * 
 * IMPORTANT : En production, placez ce fichier HORS du dossier public
 * et protégez-le avec un fichier .htaccess
 */

// Configuration de la base de données
$servername = "localhost";
$dbname = "bdd_cpx";
$dbusername = "root";
$dbpassword = "";

// Empêcher l'accès direct à ce fichier
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die("Accès direct interdit");
}
?>