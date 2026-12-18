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
$usuarioId = (int) (usuario_logado()['id'] ?? 0);

if ($id <= 0) {
    definir_flash('erro', 'Criança inválida.');
    redirecionar(url_base('/criancas.php'));
}

try {
    $crianca = buscar_crianca_por_id($id, $usuarioId);
    if (!$crianca) {
        definir_flash('erro', 'Criança não encontrada.');
        redirecionar(url_base('/criancas.php'));
    }

    $stmt = conexao()->prepare('DELETE FROM criancas WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $usuarioId]);

    definir_flash('sucesso', 'Criança excluída com sucesso.');
    redirecionar(url_base('/criancas.php'));
} catch (Throwable $e) {
    error_log('Erro ao excluir criança: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível excluir a criança. Tente novamente.');
    redirecionar(url_base('/crianca_ver.php?id=' . $id));
}
