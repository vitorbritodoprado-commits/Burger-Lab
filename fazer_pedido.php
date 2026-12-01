<?php
$tipoExigido = 'cliente';
require_once "verificar_sessao.php";
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cardapio_cliente.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    die("Produto inválido.");
}

// Confere se o produto existe
$stmt = $conexao->prepare("SELECT id, nome FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();

if (!$produto) {
    die("Produto não encontrado.");
}

// Aqui entra a lógica do pedido (ex.: INSERT na tabela pedidos)
// Por enquanto, apenas confirma:
header("Location: cardapio_cliente.php?pedido=ok");
exit;