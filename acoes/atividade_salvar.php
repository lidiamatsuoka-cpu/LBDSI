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
$titulo = valor_post('titulo');
$icone = valor_post('icone');
$ordem = (int) ($_POST['ordem'] ?? 0);
$passoTextos = $_POST['passo_texto'] ?? [];
$passoDuracoes = $_POST['passo_duracao'] ?? [];

if (!is_array($passoTextos)) {
    $passoTextos = [];
}
if (!is_array($passoDuracoes)) {
    $passoDuracoes = [];
}

$erros = [];
if ($criancaId <= 0) {
    $erros[] = 'Selecione uma criança válida.';
}
if ($titulo === '') {
    $erros[] = 'Informe um título para a atividade.';
} elseif (mb_strlen($titulo) > 150) {
    $erros[] = 'O título deve ter no máximo 150 caracteres.';
}
if (!icone_valido($icone)) {
    $erros[] = 'Selecione um ícone válido.';
}
if ($ordem < 0) {
    $erros[] = 'A ordem deve ser um número igual ou maior que zero.';
}

$passos = [];
$totalLinhas = max(count($passoTextos), count($passoDuracoes));
for ($i = 0; $i < $totalLinhas; $i++) {
    $texto = isset($passoTextos[$i]) && is_string($passoTextos[$i]) ? trim($passoTextos[$i]) : '';
    $duracaoRaw = $passoDuracoes[$i] ?? '';
    $duracao = (int) $duracaoRaw;

    if ($texto === '' && ($duracaoRaw === '' || $duracaoRaw === null)) {
        continue; // ignora linha totalmente vazia
    }
    if ($texto === '') {
        $erros[] = 'Informe o texto de todos os micro-passos.';
    } elseif (mb_strlen($texto) > 255) {
        $erros[] = 'O texto do micro-passo deve ter no máximo 255 caracteres.';
    }
    if ($duracao < 1 || $duracao > 3600) {
        $erros[] = 'A duração deve ser um número entre 1 e 3600 segundos.';
    }
    $passos[] = [
        'texto' => $texto,
        'duracao_segundos' => $duracao,
    ];
}

if (count($passos) < 1) {
    $erros[] = 'Cadastre pelo menos um micro-passo.';
}

$destinoErro = url_base('/atividade_form.php' . ($criancaId > 0 ? '?crianca_id=' . $criancaId : '') . ($atividadeId > 0 ? ($criancaId > 0 ? '&' : '?') . 'id=' . $atividadeId : ''));

if ($erros) {
    definir_flash('erro', implode(' ', array_unique($erros)));
    redirecionar($destinoErro);
}

try {
    $pdo = conexao();
    $crianca = buscar_crianca_do_usuario($criancaId, $usuarioId);
    if (!$crianca) {
        definir_flash('erro', 'Criança não encontrada.');
        redirecionar(url_base('/painel.php'));
    }

    $pdo->beginTransaction();

    if ($atividadeId > 0) {
        $atividade = buscar_atividade_do_usuario($atividadeId, $usuarioId);
        if (!$atividade) {
            $pdo->rollBack();
            definir_flash('erro', 'Atividade não encontrada.');
            redirecionar(url_base('/painel.php'));
        }

        // Garante que a atividade pertence à criança selecionada.
        if ((int) $atividade['crianca_id'] !== $criancaId) {
            $pdo->rollBack();
            definir_flash('erro', 'Não foi possível salvar a atividade.');
            redirecionar(url_base('/painel.php'));
        }

        $stmt = $pdo->prepare('UPDATE atividades SET titulo = ?, icone = ?, ordem = ?, passo_atual_id = NULL, concluida = 0 WHERE id = ? AND crianca_id = ?');
        $stmt->execute([$titulo, $icone, $ordem, $atividadeId, $criancaId]);

        $stmt = $pdo->prepare('DELETE FROM micro_passos WHERE atividade_id = ?');
        $stmt->execute([$atividadeId]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO atividades (crianca_id, titulo, icone, ordem, concluida, passo_atual_id) VALUES (?, ?, ?, ?, 0, NULL)');
        $stmt->execute([$criancaId, $titulo, $icone, $ordem]);
        $atividadeId = (int) $pdo->lastInsertId();
    }

    $stmt = $pdo->prepare('INSERT INTO micro_passos (atividade_id, ordem, texto, duracao_segundos, concluido) VALUES (?, ?, ?, ?, 0)');
    foreach ($passos as $index => $passo) {
        $stmt->execute([$atividadeId, $index, $passo['texto'], $passo['duracao_segundos']]);
    }

    $pdo->commit();
    definir_flash('sucesso', 'Atividade salva com sucesso.');
    redirecionar(url_base('/painel.php?crianca_id=' . $criancaId));
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erro ao salvar atividade: ' . $e->getMessage());

    $mensagem = 'Não foi possível salvar a atividade. Tente novamente.';
    if ($e instanceof PDOException && $e->getCode() === '23000') {
        $mensagem = 'Já existe uma atividade com essa ordem para esta criança. Escolha outra ordem.';
    }
    definir_flash('erro', $mensagem);
    redirecionar($destinoErro);
}

