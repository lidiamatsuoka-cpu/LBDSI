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

$usuarioId = (int) (usuario_logado()['id'] ?? 0);
$id = (int) ($_POST['id'] ?? 0);
$atividadeId = (int) ($_POST['atividade_id'] ?? 0);
$texto = valor_post('texto');
$ordem = (int) ($_POST['ordem'] ?? 0);
$duracao = (int) ($_POST['duracao_segundos'] ?? 0);
$concluido = isset($_POST['concluido']) ? 1 : 0;

$erros = [];
if ($atividadeId <= 0) {
    $erros[] = 'Selecione uma atividade válida.';
}
if ($texto === '') {
    $erros[] = 'Informe o texto do micro-passo.';
} elseif (mb_strlen($texto) > 255) {
    $erros[] = 'O texto deve ter no máximo 255 caracteres.';
}
if ($ordem < 0) {
    $erros[] = 'A ordem deve ser um número igual ou maior que zero.';
}
if ($duracao < 1 || $duracao > 3600) {
    $erros[] = 'A duração deve ser um número entre 1 e 3600 segundos.';
}

$destinoErro = url_base('/micro_passo_form.php' . ($id > 0 ? '?id=' . $id : ''));
if ($erros) {
    definir_flash('erro', implode(' ', array_unique($erros)));
    redirecionar($destinoErro);
}

try {
    $pdo = conexao();
    $atividade = buscar_atividade_por_id($atividadeId, $usuarioId);
    if (!$atividade) {
        definir_flash('erro', 'Atividade não encontrada.');
        redirecionar($destinoErro);
    }

    if ($id > 0) {
        $atual = buscar_micro_passo_por_id($id, $usuarioId);
        if (!$atual) {
            definir_flash('erro', 'Micro-passo não encontrado.');
            redirecionar(url_base('/micro_passos.php'));
        }
        $stmt = $pdo->prepare('UPDATE micro_passos SET atividade_id = ?, ordem = ?, texto = ?, duracao_segundos = ?, concluido = ? WHERE id = ?');
        $stmt->execute([$atividadeId, $ordem, $texto, $duracao, $concluido, $id]);
        definir_flash('sucesso', 'Micro-passo atualizado com sucesso.');
        redirecionar(url_base('/micro_passo_ver.php?id=' . $id));
    }

    $stmt = $pdo->prepare('INSERT INTO micro_passos (atividade_id, ordem, texto, duracao_segundos, concluido) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$atividadeId, $ordem, $texto, $duracao, $concluido]);
    $novoId = (int) $pdo->lastInsertId();
    definir_flash('sucesso', 'Micro-passo cadastrado com sucesso.');
    redirecionar(url_base('/micro_passo_ver.php?id=' . $novoId));
} catch (Throwable $e) {
    error_log('Erro ao salvar micro-passo: ' . $e->getMessage());
    $mensagem = 'Não foi possível salvar o micro-passo. Tente novamente.';
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        $mensagem = 'Já existe um micro-passo com essa ordem nesta atividade.';
    }
    definir_flash('erro', $mensagem);
    redirecionar($destinoErro);
}
