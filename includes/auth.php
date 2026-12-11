<?php

function usuario_logado(): ?array
{
    $id = $_SESSION['usuario_id'] ?? null;
    if (!$id) {
        return null;
    }

    return [
        'id' => (int) $id,
        'nome' => isset($_SESSION['usuario_nome']) ? (string) $_SESSION['usuario_nome'] : '',
        'email' => isset($_SESSION['usuario_email']) ? (string) $_SESSION['usuario_email'] : '',
        'papel' => isset($_SESSION['usuario_papel']) ? (string) $_SESSION['usuario_papel'] : '',
    ];
}

function esta_logado(): bool
{
    return usuario_logado() !== null;
}

function exigir_login(): void
{
    if (!esta_logado()) {
        definir_flash('erro', 'Faça login para continuar.');
        redirecionar(url_base('/login.php'));
    }
}

function entrar_usuario(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) ($usuario['id'] ?? 0);
    $_SESSION['usuario_nome'] = (string) ($usuario['nome'] ?? '');
    $_SESSION['usuario_email'] = (string) ($usuario['email'] ?? '');
    $_SESSION['usuario_papel'] = (string) ($usuario['papel'] ?? '');
}

function sair_usuario(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?? '/',
            $params['domain'] ?? '',
            (bool) ($params['secure'] ?? false),
            (bool) ($params['httponly'] ?? true)
        );
    }

    session_destroy();
}

function autenticar_usuario(string $email, string $senha): ?array
{
    $sql = 'SELECT id, nome, email, senha_hash, papel FROM usuarios WHERE email = ? LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario || !is_array($usuario)) {
        return null;
    }

    $hash = (string) ($usuario['senha_hash'] ?? '');
    if ($hash === '' || !password_verify($senha, $hash)) {
        return null;
    }

    return [
        'id' => (int) $usuario['id'],
        'nome' => (string) $usuario['nome'],
        'email' => (string) $usuario['email'],
        'papel' => (string) $usuario['papel'],
    ];
}
