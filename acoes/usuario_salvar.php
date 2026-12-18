<?php

require_once __DIR__ . '/../includes/iniciar.php';

if (!metodo_post()) {
    http_response_code(405);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Método não permitido.';
    exit;
}

exigir_login();
exigir_csrf_post();

$id = (int) ($_POST['id'] ?? 0);
$nome = valor_post('nome');
$email = mb_strtolower(valor_post('email'));
$telefone = valor_post('telefone');
$papel = valor_post('papel');
$ativo = isset($_POST['ativo']) ? 1 : 0;
$primeiroAcesso = isset($_POST['primeiro_acesso']) ? 1 : 0;
$senha = (string) ($_POST['senha'] ?? '');
$senhaConfirmacao = (string) ($_POST['senha_confirmacao'] ?? '');

$erros = [];
if ($nome === '') {
    $erros[] = 'Informe o nome.';
} elseif (mb_strlen($nome) > 120) {
    $erros[] = 'O nome deve ter no máximo 120 caracteres.';
}

if ($email === '') {
    $erros[] = 'Informe o e-mail.';
} elseif (mb_strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Informe um e-mail válido.';
}

if ($telefone !== '' && mb_strlen($telefone) > 20) {
    $erros[] = 'O telefone deve ter no máximo 20 caracteres.';
}

if (!in_array($papel, ['pai', 'terapeuta'], true)) {
    $erros[] = 'Selecione um papel válido.';
}

if ($id <= 0) {
    if (trim($senha) === '') {
        $erros[] = 'Informe a senha.';
    }
} else {
    // edição: senha opcional
}

if (trim($senha) !== '' || trim($senhaConfirmacao) !== '') {
    if (mb_strlen($senha) < 8) {
        $erros[] = 'A senha deve ter pelo menos 8 caracteres.';
    }
    if ($senha !== $senhaConfirmacao) {
        $erros[] = 'A confirmação da senha não confere.';
    }
}

$destinoErro = url_base('/usuario_form.php' . ($id > 0 ? '?id=' . $id : ''));
if ($erros) {
    definir_flash('erro', implode(' ', array_unique($erros)));
    $_SESSION['usuario_form'] = [
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'papel' => $papel,
        'ativo' => $ativo,
        'primeiro_acesso' => $primeiroAcesso,
    ];
    redirecionar($destinoErro);
}

try {
    $pdo = conexao();

    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ? LIMIT 1');
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        definir_flash('erro', 'Já existe um usuário com este e-mail.');
        $_SESSION['usuario_form'] = [
            'nome' => $nome,
            'email' => $email,
            'telefone' => $telefone,
            'papel' => $papel,
            'ativo' => $ativo,
            'primeiro_acesso' => $primeiroAcesso,
        ];
        redirecionar($destinoErro);
    }

    if ($id > 0) {
        $atual = buscar_usuario_por_id($id);
        if (!$atual) {
            definir_flash('erro', 'Usuário não encontrado.');
            redirecionar(url_base('/usuarios.php'));
        }

        if (trim($senha) !== '') {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, telefone = ?, papel = ?, ativo = ?, primeiro_acesso = ?, senha_hash = ? WHERE id = ?');
            $stmt->execute([$nome, $email, ($telefone !== '' ? $telefone : null), $papel, $ativo, $primeiroAcesso, $hash, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, telefone = ?, papel = ?, ativo = ?, primeiro_acesso = ? WHERE id = ?');
            $stmt->execute([$nome, $email, ($telefone !== '' ? $telefone : null), $papel, $ativo, $primeiroAcesso, $id]);
        }

        if ((int) (usuario_logado()['id'] ?? 0) === $id) {
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_papel'] = $papel;
        }

        definir_flash('sucesso', 'Usuário atualizado com sucesso.');
        redirecionar(url_base('/usuario_ver.php?id=' . $id));
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, telefone, senha_hash, papel, ativo, primeiro_acesso) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$nome, $email, ($telefone !== '' ? $telefone : null), $hash, $papel, $ativo, $primeiroAcesso]);
    $novoId = (int) $pdo->lastInsertId();

    definir_flash('sucesso', 'Usuário cadastrado com sucesso.');
    redirecionar(url_base('/usuario_ver.php?id=' . $novoId));
} catch (Throwable $e) {
    error_log('Erro ao salvar usuário: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível salvar o usuário. Tente novamente.');
    $_SESSION['usuario_form'] = [
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'papel' => $papel,
        'ativo' => $ativo,
        'primeiro_acesso' => $primeiroAcesso,
    ];
    redirecionar($destinoErro);
}


