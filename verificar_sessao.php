<?php
// Incluído no topo das páginas restritas.
// A página define $tipoExigido ('cliente' ou 'funcionario') ANTES do require.

session_start();

header("Cache-control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$paginasLogin = [
    'cliente'     => 'login_cliente.php',
    'funcionario' => 'login_funcionario.php',
];

if (!isset($tipoExigido) || !isset($paginasLogin[$tipoExigido])) {
    $tipoExigido = 'cliente'; // padrão caso a página esqueça de definir
}

// Não está logado, ou está logado como outro tipo de usuário
if (!isset($_SESSION['nome']) || ($_SESSION['tipo'] ?? '') !== $tipoExigido) {
    header("Location: " . $paginasLogin[$tipoExigido]);
    exit();
}