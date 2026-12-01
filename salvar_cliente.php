<?php
// Recebe os dados do cadastro de cliente e salva no banco.
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro_cliente.php");
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    die("Preencha os campos corretamente.");
}

// Verifica se o email já existe
$stmt = $conexao->prepare("SELECT id FROM cliente WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: cadastro_cliente.php?erro=email");
    exit();
}

// Nunca guardamos a senha em texto puro
$senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conexao->prepare("INSERT INTO cliente (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senhaCriptografada);

if (!$stmt->execute()) {
    die("Erro ao cadastrar: " . $stmt->error);
}

header("Location: login_cliente.php");
exit();