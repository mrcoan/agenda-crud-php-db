<?php

include_once('../config/db.php');
include_once('../config/url.php');

$id = $_GET['id'];
$nome = $_POST['nome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$descricao = $_POST['descricao'];

$sql = "UPDATE contatos
    SET nome = :nome, telefone = :telefone, descricao = :descricao 
    WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':telefone', $telefone);
$stmt->bindParam(':descricao', $descricao);
$stmt->execute();

header("Location: {$BASE_URL}visualizar.php?id=$id");
exit();
