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

if ($id <= 0 || $atividadeId <= 0) {
    definir_flash('erro', 'Registro inválido.');
    redirecionar(url_base('/registros_conclusao.php'));
}

try {
    $registro = buscar_registro_conclusao_por_id($id, $usuarioId);
    if (!$registro) {
        definir_flash('erro', 'Registro não encontrado.');
        redirecionar(url_base('/registros_conclusao.php'));
    }

    $pdo = conexao();
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('DELETE FROM registros_conclusao_atividade WHERE id = ?');
    $stmt->execute([$id]);

    // Reabre a atividade (estado atual) mantendo os demais registros de histórico.
    $stmt = $pdo->prepare('UPDATE atividades SET concluida = 0, passo_atual_id = NULL WHERE id = ?');
    $stmt->execute([$atividadeId]);
    $stmt = $pdo->prepare('UPDATE micro_passos SET concluido = 0 WHERE atividade_id = ?');
    $stmt->execute([$atividadeId]);

    $pdo->commit();
    definir_flash('sucesso', 'Registro excluído e atividade reaberta.');
    redirecionar(url_base('/registros_conclusao.php'));
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erro ao excluir registro de conclusão: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível excluir o registro.');
    redirecionar(url_base('/registro_conclusao_ver.php?id=' . $id));
}
