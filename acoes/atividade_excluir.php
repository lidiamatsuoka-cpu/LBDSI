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
$atividadeId = (int) ($_POST['id'] ?? 0);
$criancaId = (int) ($_POST['crianca_id'] ?? 0);
$redir = valor_post('redirect');

if ($atividadeId <= 0) {
    definir_flash('erro', 'Atividade inválida.');
    redirecionar(url_base($redir === 'crud' ? '/atividades.php' : '/painel.php'));
}

try {
    $atividade = buscar_atividade_do_usuario($atividadeId, $usuarioId);
    if (!$atividade) {
        definir_flash('erro', 'Atividade não encontrada.');
        redirecionar(url_base($redir === 'crud' ? '/atividades.php' : '/painel.php'));
    }

    $criancaId = (int) $atividade['crianca_id'];
    $stmt = conexao()->prepare('DELETE FROM atividades WHERE id = ? AND crianca_id = ?');
    $stmt->execute([$atividadeId, $criancaId]);

    definir_flash('sucesso', 'Atividade excluída com sucesso.');
    redirecionar(url_base($redir === 'crud' ? '/atividades.php' : ('/painel.php?crianca_id=' . $criancaId)));
} catch (Throwable $e) {
    error_log('Erro ao excluir atividade: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível excluir a atividade. Tente novamente.');
    redirecionar(url_base($redir === 'crud' ? '/atividade_ver.php?id=' . $atividadeId : ('/painel.php' . ($criancaId > 0 ? '?crianca_id=' . $criancaId : ''))));
}
