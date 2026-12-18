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

$erros = [];
if ($atividadeId <= 0) {
    $erros[] = 'Selecione uma atividade válida.';
}
$destinoErro = url_base('/registro_conclusao_form.php' . ($id > 0 ? '?id=' . $id : ''));
if ($erros) {
    definir_flash('erro', implode(' ', $erros));
    redirecionar($destinoErro);
}

try {
    $pdo = conexao();
    $atividade = buscar_atividade_por_id($atividadeId, $usuarioId);
    if (!$atividade) {
        definir_flash('erro', 'Atividade não encontrada.');
        redirecionar($destinoErro);
    }

    $pdo->beginTransaction();

    if ($id > 0) {
        $atual = buscar_registro_conclusao_por_id($id, $usuarioId);
        if (!$atual) {
            $pdo->rollBack();
            definir_flash('erro', 'Registro não encontrado.');
            redirecionar(url_base('/registros_conclusao.php'));
        }
        $stmt = $pdo->prepare('UPDATE registros_conclusao_atividade SET atividade_id = ?, usuario_id = ? WHERE id = ?');
        $stmt->execute([$atividadeId, $usuarioId, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO registros_conclusao_atividade (atividade_id, usuario_id) VALUES (?, ?)');
        $stmt->execute([$atividadeId, $usuarioId]);
        $id = (int) $pdo->lastInsertId();
    }

    // Marca atividade como concluída (estado atual) e mantém histórico.
    $stmt = $pdo->prepare('UPDATE atividades SET concluida = 1, passo_atual_id = NULL WHERE id = ?');
    $stmt->execute([$atividadeId]);
    $stmt = $pdo->prepare('UPDATE micro_passos SET concluido = 1 WHERE atividade_id = ?');
    $stmt->execute([$atividadeId]);

    $pdo->commit();
    definir_flash('sucesso', 'Registro de conclusão salvo com sucesso.');
    redirecionar(url_base('/registro_conclusao_ver.php?id=' . $id));
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erro ao salvar registro de conclusão: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível salvar o registro de conclusão.');
    redirecionar($destinoErro);
}
