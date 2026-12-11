<?php

require_once __DIR__ . '/../includes/iniciar.php';

if (!metodo_post()) {
    http_response_code(405);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Método não permitido.';
    exit;
}

if (!validar_csrf($_POST['csrf_token'] ?? null)) {
    definir_flash('erro', 'Sua sessão expirou. Faça login novamente.');
    redirecionar(url_base('/login.php'));
}

sair_usuario();
definir_flash('sucesso', 'Você saiu do sistema.');
redirecionar(url_base('/login.php'));
