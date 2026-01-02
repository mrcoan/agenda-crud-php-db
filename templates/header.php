<?php

require_once('config/db.php');
// include_once('data/contatos.php'); // dados mockados
include_once('config/helpers.php');
include_once('config/url.php');
global $BASE_URL;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP e DB</title>

    <link rel="stylesheet" href="<?= $BASE_URL ?>css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>

<body>
    <header>
        <img src="<?= $BASE_URL ?>assets/img/logo.png" alt="Agend de Contatos em PHP e DB">
        <h1>PHP e DB</h1>

        <nav id="navbar">
            <a href="<?= $BASE_URL ?>index.php"><img src="<?= $BASE_URL ?>assets/img/icons/contact.png" alt="Meus Contatos"></a>
            <a href="<?= $BASE_URL ?>criar.php"><img src="<?= $BASE_URL ?>assets/img/icons/add.png" alt="Criar Contato"></a>
        </nav>
    </header>