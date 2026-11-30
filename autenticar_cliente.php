<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM cliente WHERE email = '$email'";

$resultado = mysqli_query($conexao, $sql);

$usuario = mysqli_fetch_assoc($resultado);

if ($usuario && password_verify($senha, $usuario['senha'])) {

    $_SESSION['nome'] = $usuario['nome'];

    header("Location: cadastro_cliente.php");
    exit();
} else {
    header("Location: login.php?erro=login");
    exit();
}