<?php

include_once('../config/db.php');
include_once('../config/url.php');

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$descricao = $_POST['descricao'];

$sql = "INSERT INTO contatos (nome, telefone, descricao)
    VALUES (:nome, :telefone, :descricao);";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':telefone', $telefone);
$stmt->bindParam(':descricao', $descricao);
$stmt->execute();

header("Location: {$BASE_URL}index.php");
exit();
