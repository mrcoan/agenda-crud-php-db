<?php

include_once('templates/header.php');

?>

<div class="container">

    <h2>Criar Contato</h2>
    <hr>
    <form action="process/criar_contato.php" method="post">
        <label for="nome">Nome: *</label>
        <input type="text" name="nome" placeholder="Nome completo" required>

        <label for="telefone">Telefone: *</label>
        <input type="text" name="telefone" placeholder="Telefone" required>

        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" placeholder="Breve descrição">

        <small>* informações obrigatórias</small>

        <button type="submit" class="btn btn-editar">Salvar</button>
    </form>

    <a href="<?= $BASE_URL ?>index.php" class="btn btn-voltar">Voltar</a>

</div>

</body>

</html>