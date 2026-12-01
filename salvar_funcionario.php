<?php
// Recebe os dados do cadastro de funcionário e salva no banco.
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro_funcionario.php");
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$senha = $_POST['senha'] ?? '';
$matricula = trim($_POST['matricula'] ?? '');
$nascimento = $_POST['nascimento'] ?? '';

if (
    $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $telefone === '' ||
    $senha === '' || $matricula === '' || $nascimento === ''
) {
    die("Preencha os campos corretamente.");
}

// Verifica se o email já existe
$stmt = $conexao->prepare("SELECT id FROM funcionario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: cadastro_funcionario.php?erro=email");
    exit();
}

$senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

// ATENÇÃO: confira se os nomes das colunas abaixo são iguais aos da sua tabela `funcionario`.
$stmt = $conexao->prepare(
    "INSERT INTO funcionario (nome, email, telefone, senha, número_de_matrícula, data_nascimento)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssssss", $nome, $email, $telefone, $senhaCriptografada, $matricula, $nascimento);

if (!$stmt->execute()) {
    die("Erro ao cadastrar: " . $stmt->error);
}

header("Location: login_funcionario.php");
exit();