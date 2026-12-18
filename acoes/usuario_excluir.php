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
if ($id <= 0) {
    definir_flash('erro', 'Usuário inválido.');
    redirecionar(url_base('/usuarios.php'));
}

try {
    $usuario = buscar_usuario_por_id($id);
    if (!$usuario) {
        definir_flash('erro', 'Usuário não encontrado.');
        redirecionar(url_base('/usuarios.php'));
    }

    $logadoId = (int) (usuario_logado()['id'] ?? 0);
    if ($id === $logadoId) {
        definir_flash('erro', 'Você não pode excluir o próprio usuário enquanto está logado.');
        redirecionar(url_base('/usuario_ver.php?id=' . $id));
    }

    $stmt = conexao()->prepare('DELETE FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);

    definir_flash('sucesso', 'Usuário excluído com sucesso.');
    redirecionar(url_base('/usuarios.php'));
} catch (Throwable $e) {
    error_log('Erro ao excluir usuário: ' . $e->getMessage());
    definir_flash('erro', 'Não foi possível excluir o usuário. Verifique se há registros vinculados.');
    redirecionar(url_base('/usuario_ver.php?id=' . $id));
}
