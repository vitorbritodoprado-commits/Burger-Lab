<?php
$tipoExigido = 'funcionario';
require_once "verificar_sessao.php";
require_once "conexao.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cardapio_funcionario.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID inválido.");
}

// Busca a imagem para apagar o arquivo depois
$stmt = $conexao->prepare("SELECT imagem FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();

if (!$produto) {
    die("Produto não encontrado.");
}

// Exclui o produto do banco
$stmt = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    die("Erro ao excluir produto: " . $stmt->error);
}

// Apaga o arquivo da pasta uploads (se a imagem for um arquivo)
if (!empty($produto["imagem"]) && preg_match('/\.(jpe?g|png|webp|gif)$/i', $produto["imagem"])) {
    $arquivo = "uploads/" . basename($produto["imagem"]);
    if (is_file($arquivo)) {
        unlink($arquivo);
    }
}

header("Location: cardapio_funcionario.php");
exit;