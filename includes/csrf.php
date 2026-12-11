<?php

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function validar_csrf(?string $token): bool
{
    $tokenSessao = $_SESSION['csrf_token'] ?? '';
    if (!is_string($tokenSessao) || $tokenSessao === '' || !is_string($token) || $token === '') {
        return false;
    }

    return hash_equals($tokenSessao, $token);
}

function exigir_csrf_post(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !validar_csrf($token)) {
        if (empty($_SESSION['usuario_id'])) {
            definir_flash('erro', 'Sua sessão expirou. Faça login novamente.');
            redirecionar(url_base('/login.php'));
        }

        definir_flash('erro', 'Não foi possível confirmar a solicitação. Tente novamente.');
        redirecionar(url_base('/painel.php'));
    }
}
