<?php

include_once('templates/header.php');

$contatos = listarContatos($pdo);

?>

<div class="container">
    <h2>Meus Contatos</h2>
    <hr>

    <div class="cards">
        <?php if (empty($contatos)): ?>
            <p>
                Não há contatos na agenda.
                <a href="<?= $BASE_URL ?>criar.php">Adicione um novo contato aqui</a>
            </p>
        <?php else: ?>
            <?php foreach ($contatos as $contato): ?>
                <a href="<?= $BASE_URL ?>visualizar.php?id=<?= $contato['id'] ?>">
                    <article class="card">
                        <h3><?= htmlspecialchars($contato['nome']) ?></h3>
                        <small><?= htmlspecialchars($contato['descricao']) ?></small>
                    </article>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <small>Contatos salvos: <?= count($contatos) ?>.</small>

</div>

</body>

</html>