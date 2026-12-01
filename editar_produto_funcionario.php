<?php
$tipoExigido = 'funcionario';
require_once "verificar_sessao.php";
require_once "conexao.php";

require_once "imagem_produto.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Produto inválido.");
}

$stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();

if (!$produto) {
    die("Produto não encontrado.");
}

$categorias = ["Hambúrgueres", "Combos", "Batatas", "Bebidas", "Sobremesas"];
$urlImagem = urlImagemProduto($produto['imagem'] ?? '', $produto['id']);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="cardapio.css">
</head>

<body>

    <div class="form-container">

        <h1>Editar produto</h1>

        <form action="atualizar_produtos.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">

            <label>Nome do produto</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

            <label>Descrição</label>
            <textarea name="descricao"><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>

            <label>Preço</label>
            <input type="number" name="preco" step="0.01" min="0" value="<?= htmlspecialchars($produto['preco']) ?>"
                required>

            <label>Categoria</label>
            <select name="categoria" required>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($produto['categoria'] ?? '') === $cat ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Foto do produto (deixe vazio para manter a atual)</label>
            <?php if ($urlImagem): ?>
                <img class="preview" src="<?= htmlspecialchars($urlImagem) ?>" alt="Imagem atual">
            <?php endif; ?>
            <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp">

            <button type="submit" class="btn-adicionar">Salvar alterações</button>

            <a href="cardapio_funcionario.php" class="voltar">Voltar ao cardápio</a>

        </form>

    </div>

</body>

</html>