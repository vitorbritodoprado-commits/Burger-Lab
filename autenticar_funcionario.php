<?php
session_start();
include("conexao.php");

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$stmt = $conexao->prepare("SELECT * FROM funcionario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    session_regenerate_id(true);
    $_SESSION['nome'] = $usuario['nome'];
    $_SESSION['tipo'] = 'funcionario';

    header("Location: cardapio_funcionario.php");
    exit();
}

header("Location: login_funcionario.php?erro=login");
exit();