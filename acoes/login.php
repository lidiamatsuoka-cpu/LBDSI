<?php

require_once __DIR__ . '/../includes/iniciar.php';

if (!metodo_post()) {
    http_response_code(405);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Método não permitido.';
    exit;
}

if (!validar_csrf($_POST['csrf_token'] ?? null)) {
    definir_flash('erro', 'Sua sessão expirou. Recarregue a página e tente novamente.');
    redirecionar(url_base('/login.php'));
}

$email = mb_strtolower(valor_post('email'));
$senha = (string) ($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
    definir_flash('erro', 'Informe seu e-mail e sua senha.');
    $_SESSION['login_email'] = $email;
    redirecionar(url_base('/login.php'));
}

try {
    $usuario = autenticar_usuario($email, $senha);
} catch (Throwable $e) {
    error_log('Erro no login: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível entrar agora. Tente novamente.');
    $_SESSION['login_email'] = $email;
    redirecionar(url_base('/login.php'));
}

if (!$usuario) {
    definir_flash('erro', 'E-mail ou senha inválidos.');
    $_SESSION['login_email'] = $email;
    redirecionar(url_base('/login.php'));
}

unset($_SESSION['login_email']);
entrar_usuario($usuario);
redirecionar(url_base('/painel.php'));
