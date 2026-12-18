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
$usuarioId = (int) (usuario_logado()['id'] ?? 0);
$redir = valor_post('redirect');
$destinoLista = url_base('/criancas.php');
$destinoErro = url_base('/crianca_form.php' . ($id > 0 ? '?id=' . $id : ''));

if ($nome === '') {
    definir_flash('erro', 'Informe o nome da criança.');
    redirecionar($redir === 'painel' ? url_base('/painel.php') : $destinoErro);
}
if (mb_strlen($nome) > 120) {
    definir_flash('erro', 'O nome da criança deve ter no máximo 120 caracteres.');
    redirecionar($redir === 'painel' ? url_base('/painel.php') : $destinoErro);
}

try {
    $pdo = conexao();
    if ($id > 0) {
        $atual = buscar_crianca_por_id($id, $usuarioId);
        if (!$atual) {
            definir_flash('erro', 'Criança não encontrada.');
            redirecionar($destinoLista);
        }
        $stmt = $pdo->prepare('UPDATE criancas SET nome = ? WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$nome, $id, $usuarioId]);
        definir_flash('sucesso', 'Criança atualizada com sucesso.');
        redirecionar($redir === 'painel' ? url_base('/painel.php?crianca_id=' . $id) : url_base('/crianca_ver.php?id=' . $id));
    }

    $stmt = $pdo->prepare('INSERT INTO criancas (usuario_id, nome) VALUES (?, ?)');
    $stmt->execute([$usuarioId, $nome]);
    $novoId = (int) $pdo->lastInsertId();
    definir_flash('sucesso', 'Criança cadastrada com sucesso.');
    redirecionar($redir === 'painel' ? url_base('/painel.php?crianca_id=' . $novoId) : url_base('/crianca_ver.php?id=' . $novoId));
} catch (Throwable $e) {
    error_log('Erro ao salvar criança: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível salvar a criança. Tente novamente.');
    redirecionar($redir === 'painel' ? url_base('/painel.php') : $destinoErro);
}
