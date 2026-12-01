<?php
session_start();
include("conexao.php");

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$stmt = $conexao->prepare("SELECT * FROM cliente WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    session_regenerate_id(true);
    $_SESSION['nome'] = $usuario['nome'];
    $_SESSION['tipo'] = 'cliente';

    header("Location: cardapio_cliente.php");
    exit();
}

header("Location: login_cliente.php?erro=login");
exit();