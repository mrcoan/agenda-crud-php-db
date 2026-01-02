<?php

function listarContatos($pdo)
{
    $sql = "SELECT * FROM contatos ORDER BY nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarContatoPeloId($pdo, $id)
{
    $sql = "SELECT * FROM contatos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

