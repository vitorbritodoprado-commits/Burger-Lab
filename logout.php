<?php
session_start();

// Descobre para qual login voltar antes de destruir a sessão
$destino = (($_SESSION['tipo'] ?? '') === 'funcionario')
    ? 'login_funcionario.php'
    : 'login_cliente.php';

$_SESSION = [];
session_destroy();

header("Location: " . $destino);
exit();
