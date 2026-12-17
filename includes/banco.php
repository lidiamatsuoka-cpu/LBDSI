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
