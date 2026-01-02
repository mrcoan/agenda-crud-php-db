<?php

include_once('templates/header.php');

$id = $_GET['id'];
$contato_encontrado = buscarContatoPeloId($pdo, $id);

?>

<div class="container">
    <h2>Editar Contato</h2>
    <hr>

    <div>
        <?php if (!$contato_encontrado): ?>
            <p>Contato não encontrado.</p>
        <?php else: ?>
            <form action="process/editar_contato.php?id=<?= $contato_encontrado['id'] ?>" method="post">
                <label for="nome">Nome: *</label>
                <input type="text" name="nome" value="<?= $contato_encontrado['nome'] ?>" required>

                <label for="telefone">Telefone: *</label>
                <input type="text" name="telefone" value="<?= $contato_encontrado['telefone'] ?>" required>

                <label for="descricao">Descrição:</label>
                <input type="text" name="descricao" value="<?= $contato_encontrado['descricao'] ?>">

                <small>* informações obrigatórias</small>

                <button type="submit" class="btn btn-editar">Atualizar</button>
            </form>
        <?php endif; ?>

        <a href="<?= $BASE_URL ?>index.php" class="btn btn-voltar">Voltar</a>

    </div>
</div>

</body>

</html>