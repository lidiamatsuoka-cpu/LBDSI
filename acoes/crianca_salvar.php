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

$nome = valor_post('nome');
$usuarioId = (int) (usuario_logado()['id'] ?? 0);

if ($nome === '') {
    definir_flash('erro', 'Informe o nome da criança.');
    redirecionar(url_base('/painel.php'));
}
if (mb_strlen($nome) > 120) {
    definir_flash('erro', 'O nome da criança deve ter no máximo 120 caracteres.');
    redirecionar(url_base('/painel.php'));
}

try {
    $stmt = conexao()->prepare('INSERT INTO criancas (usuario_id, nome) VALUES (?, ?)');
    $stmt->execute([$usuarioId, $nome]);
    definir_flash('sucesso', 'Criança cadastrada com sucesso.');
} catch (Throwable $e) {
    error_log('Erro ao cadastrar criança: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível cadastrar a criança. Tente novamente.');
}

redirecionar(url_base('/painel.php'));
