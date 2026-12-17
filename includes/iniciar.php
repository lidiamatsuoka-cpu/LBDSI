<?php

function url_base(string $caminho = ''): string
{
    $base = rtrim(str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    // Quando chamado de /acoes, sobe um nível para apontar para a raiz do app.
    if (substr($base, -6) === '/acoes') {
        $base = substr($base, 0, -6);
    }
    if ($base === '') {
        $base = '';
    }

    $caminho = '/' . ltrim($caminho, '/');
    if ($caminho === '/') {
        $caminho = '';
    }

    return $base . $caminho;
}

function iniciar_app(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $seguro = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $seguro,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/banco.php';

iniciar_app();
