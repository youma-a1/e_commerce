<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_insert'])) {

    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');


    if ($lastname === '' || $firstname === '' || $email === '' || $city === '') {
        die('Tous les champs sont requis.');
    }

    $db = Database::getInstance();
    $ok = $db->addMember($lastname, $firstname, $email, $city);


    header('Location: liste.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}