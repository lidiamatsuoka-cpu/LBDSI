<?php

function buscar_criancas_usuario(int $usuarioId): array
{
    $sql = 'SELECT id, usuario_id, nome, criado_em
            FROM criancas
            WHERE usuario_id = ?
            ORDER BY nome, id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$usuarioId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_crianca_do_usuario(int $criancaId, int $usuarioId): ?array
{
    $sql = 'SELECT id, usuario_id, nome, criado_em
            FROM criancas
            WHERE id = ? AND usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$criancaId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function resolver_crianca_selecionada(int $usuarioId, $criancaIdSolicitada = null): ?array
{
    $criancas = buscar_criancas_usuario($usuarioId);
    if (!$criancas) {
        return null;
    }

    $idSolicitado = (int) ($criancaIdSolicitada ?? 0);
    if ($idSolicitado > 0) {
        foreach ($criancas as $crianca) {
            if ((int) $crianca['id'] === $idSolicitado) {
                return $crianca;
            }
        }
    }

    return $criancas[0];
}

function buscar_atividades_crianca(int $criancaId): array
{
    $sql = 'SELECT a.id, a.crianca_id, a.titulo, a.icone, a.ordem, a.concluida, a.passo_atual_id,
                   COUNT(mp.id) AS total_passos,
                   SUM(mp.concluido = 1) AS passos_concluidos
            FROM atividades a
            LEFT JOIN micro_passos mp ON mp.atividade_id = a.id
            WHERE a.crianca_id = ?
            GROUP BY a.id, a.crianca_id, a.titulo, a.icone, a.ordem, a.concluida, a.passo_atual_id, a.criado_em
            ORDER BY a.ordem, a.id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$criancaId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_resumo_atividades_crianca(int $criancaId): array
{
    $sql = 'SELECT COUNT(*) AS total, SUM(concluida = 1) AS concluidas
            FROM atividades
            WHERE crianca_id = ?';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$criancaId]);
    $linha = $stmt->fetch() ?: [];
    return [
        'total' => (int) ($linha['total'] ?? 0),
        'concluidas' => (int) ($linha['concluidas'] ?? 0),
    ];
}

function buscar_atividade_do_usuario(int $atividadeId, int $usuarioId): ?array
{
    $sql = 'SELECT a.*, c.usuario_id, c.nome AS crianca_nome
            FROM atividades a
            INNER JOIN criancas c ON c.id = a.crianca_id
            WHERE a.id = ? AND c.usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$atividadeId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_micro_passos_atividade(int $atividadeId): array
{
    $sql = 'SELECT id, atividade_id, ordem, texto, duracao_segundos, concluido
            FROM micro_passos
            WHERE atividade_id = ?
            ORDER BY ordem, id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$atividadeId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_proxima_atividade_pendente(int $criancaId): ?array
{
    $sql = 'SELECT a.*
            FROM atividades a
            WHERE a.crianca_id = ? AND a.concluida = 0
            ORDER BY a.ordem, a.id
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$criancaId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function garantir_passo_atual(int $atividadeId): ?array
{
    $pdo = conexao();
    $stmt = $pdo->prepare('SELECT id, passo_atual_id, concluida FROM atividades WHERE id = ? LIMIT 1');
    $stmt->execute([$atividadeId]);
    $atividade = $stmt->fetch();
    if (!$atividade || (int) $atividade['concluida'] === 1) {
        return null;
    }

    $passoAtualId = (int) ($atividade['passo_atual_id'] ?? 0);
    if ($passoAtualId > 0) {
        $stmt = $pdo->prepare('SELECT id, atividade_id, ordem, texto, duracao_segundos, concluido FROM micro_passos WHERE id = ? AND atividade_id = ? LIMIT 1');
        $stmt->execute([$passoAtualId, $atividadeId]);
        $passo = $stmt->fetch();
        if ($passo) {
            return $passo;
        }
    }

    $stmt = $pdo->prepare('SELECT id, atividade_id, ordem, texto, duracao_segundos, concluido FROM micro_passos WHERE atividade_id = ? AND concluido = 0 ORDER BY ordem, id LIMIT 1');
    $stmt->execute([$atividadeId]);
    $passo = $stmt->fetch();
    if (!$passo) {
        $stmt = $pdo->prepare('SELECT id, atividade_id, ordem, texto, duracao_segundos, concluido FROM micro_passos WHERE atividade_id = ? ORDER BY ordem, id LIMIT 1');
        $stmt->execute([$atividadeId]);
        $passo = $stmt->fetch();
    }

    if ($passo) {
        $upd = $pdo->prepare('UPDATE atividades SET passo_atual_id = ? WHERE id = ?');
        $upd->execute([(int) $passo['id'], $atividadeId]);
    }

    return $passo ?: null;
}

function icones_permitidos(): array
{
    return [
        '📚' => 'Estudo',
        '🪥' => 'Escovar os dentes',
        '🛁' => 'Banho',
        '🍽️' => 'Refeição',
        '🎒' => 'Mochila',
        '🧹' => 'Tarefa',
        '😴' => 'Dormir',
    ];
}

function icone_valido(string $icone): bool
{
    $icones = icones_permitidos();
    return array_key_exists($icone, $icones);
}

function buscar_usuarios(): array
{
    $sql = 'SELECT id, nome, email, telefone, papel, ativo, primeiro_acesso, criado_em
            FROM usuarios
            ORDER BY nome, id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute();
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_usuario_por_id(int $usuarioId): ?array
{
    $sql = 'SELECT id, nome, email, telefone, papel, ativo, primeiro_acesso, criado_em
            FROM usuarios
            WHERE id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_usuario_por_email(string $email): ?array
{
    $sql = 'SELECT id, nome, email, telefone, papel, ativo, primeiro_acesso, criado_em
            FROM usuarios
            WHERE email = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$email]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_crianca_por_id(int $criancaId, int $usuarioId): ?array
{
    $sql = 'SELECT c.id, c.usuario_id, c.nome, c.criado_em, u.nome AS usuario_nome
            FROM criancas c
            INNER JOIN usuarios u ON u.id = c.usuario_id
            WHERE c.id = ? AND c.usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$criancaId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_atividades_usuario(int $usuarioId): array
{
    $sql = 'SELECT a.id, a.crianca_id, a.titulo, a.icone, a.ordem, a.concluida, a.passo_atual_id, a.criado_em,
                   c.nome AS crianca_nome,
                   COUNT(mp.id) AS total_passos
            FROM atividades a
            INNER JOIN criancas c ON c.id = a.crianca_id
            LEFT JOIN micro_passos mp ON mp.atividade_id = a.id
            WHERE c.usuario_id = ?
            GROUP BY a.id, a.crianca_id, a.titulo, a.icone, a.ordem, a.concluida, a.passo_atual_id, a.criado_em, c.nome
            ORDER BY c.nome, a.ordem, a.id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$usuarioId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_atividade_por_id(int $atividadeId, int $usuarioId): ?array
{
    $sql = 'SELECT a.*, c.nome AS crianca_nome, c.usuario_id
            FROM atividades a
            INNER JOIN criancas c ON c.id = a.crianca_id
            WHERE a.id = ? AND c.usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$atividadeId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_micro_passos_usuario(int $usuarioId): array
{
    $sql = 'SELECT mp.id, mp.atividade_id, mp.ordem, mp.texto, mp.duracao_segundos, mp.concluido,
                   a.titulo AS atividade_titulo, c.nome AS crianca_nome
            FROM micro_passos mp
            INNER JOIN atividades a ON a.id = mp.atividade_id
            INNER JOIN criancas c ON c.id = a.crianca_id
            WHERE c.usuario_id = ?
            ORDER BY c.nome, a.ordem, a.id, mp.ordem, mp.id';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$usuarioId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_micro_passo_por_id(int $microPassoId, int $usuarioId): ?array
{
    $sql = 'SELECT mp.*, a.titulo AS atividade_titulo, c.nome AS crianca_nome, c.usuario_id
            FROM micro_passos mp
            INNER JOIN atividades a ON a.id = mp.atividade_id
            INNER JOIN criancas c ON c.id = a.crianca_id
            WHERE mp.id = ? AND c.usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$microPassoId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}

function buscar_registros_conclusao_usuario(int $usuarioId): array
{
    $sql = 'SELECT r.id, r.atividade_id, r.usuario_id, r.concluida_em,
                   a.titulo AS atividade_titulo, c.nome AS crianca_nome, u.nome AS usuario_nome
            FROM registros_conclusao_atividade r
            INNER JOIN atividades a ON a.id = r.atividade_id
            INNER JOIN criancas c ON c.id = a.crianca_id
            INNER JOIN usuarios u ON u.id = r.usuario_id
            WHERE c.usuario_id = ?
            ORDER BY r.concluida_em DESC, r.id DESC';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$usuarioId]);
    $linhas = $stmt->fetchAll();
    return is_array($linhas) ? $linhas : [];
}

function buscar_registro_conclusao_por_id(int $registroId, int $usuarioId): ?array
{
    $sql = 'SELECT r.*, a.titulo AS atividade_titulo, c.nome AS crianca_nome, c.usuario_id AS dono_id, u.nome AS usuario_nome
            FROM registros_conclusao_atividade r
            INNER JOIN atividades a ON a.id = r.atividade_id
            INNER JOIN criancas c ON c.id = a.crianca_id
            INNER JOIN usuarios u ON u.id = r.usuario_id
            WHERE r.id = ? AND c.usuario_id = ?
            LIMIT 1';
    $stmt = conexao()->prepare($sql);
    $stmt->execute([$registroId, $usuarioId]);
    $linha = $stmt->fetch();
    return $linha ?: null;
}
