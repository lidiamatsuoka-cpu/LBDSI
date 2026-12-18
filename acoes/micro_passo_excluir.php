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
if ($id <= 0) {
    definir_flash('erro', 'Micro-passo inválido.');
    redirecionar(url_base('/micro_passos.php'));
}

try {
    $passo = buscar_micro_passo_por_id($id, $usuarioId);
    if (!$passo) {
        definir_flash('erro', 'Micro-passo não encontrado.');
        redirecionar(url_base('/micro_passos.php'));
    }
    $stmt = conexao()->prepare('DELETE FROM micro_passos WHERE id = ?');
    $stmt->execute([$id]);
    definir_flash('sucesso', 'Micro-passo excluído com sucesso.');
    redirecionar(url_base('/micro_passos.php'));
} catch (Throwable $e) {
    error_log('Erro ao excluir micro-passo: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível excluir o micro-passo. Tente novamente.');
    redirecionar(url_base('/micro_passo_ver.php?id=' . $id));
}
