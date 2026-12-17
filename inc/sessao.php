<?php
// Tem de ser carregado antes de qualquer HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}

$temSessao = isset($_SESSION['utilizador_id']);

// Guarda o utilizador na sessão e leva-o para a lista
function iniciarSessao(int $id, string $nome): void
{
    session_regenerate_id(true);
    $_SESSION['utilizador_id'] = $id;
    $_SESSION['nome'] = $nome;
    header('Location: minhalista.php');
    exit;
}
