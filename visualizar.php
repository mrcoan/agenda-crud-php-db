<?php

include_once('templates/header.php');

$id = $_GET['id'];
$contato_encontrado = buscarContatoPeloId($pdo, $id);

?>

<div class="container">

    <h2>Contato</h2>
    <hr>

    <div class="card-info">
        <?php if (!$contato_encontrado): ?>
            <p>Contato não encontrado.</p>
            <?php exit(); ?>
        <?php else: ?>
            <h3><?= $contato_encontrado['nome'] ?></h3>
            <div>
                <small><strong>ID:</strong> <?= $contato_encontrado['id'] ?></small>
                <small><strong>Descrição:</strong> <?= $contato_encontrado['descricao'] ?></small>
            </div>
            <p><strong>Telefone:</strong> <?= $contato_encontrado['telefone'] ?></p>
        <?php endif; ?>

        <div class="acoes">
            <a href="<?= $BASE_URL ?>editar.php?id=<?= $contato_encontrado['id'] ?>" class="btn btn-editar">Editar</a>
            <a href="<?= $BASE_URL ?>process/excluir_contato.php?id=<?= $contato_encontrado['id'] ?>" class="btn btn-excluir">Excluir</a>
        </div>

        <a href="<?= $BASE_URL ?>index.php" class="btn btn-voltar">Voltar</a>

    </div>

</div>

</body>

</html>