<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuario = usuario_logado();
$usuarioId = (int) ($usuario['id'] ?? 0);
$flash = obter_flash();

$crianca = null;
$atividade = null;
$passos = [];
$passoAtual = null;
$total = 0;
$concluidas = 0;
$erroCarregamento = '';

try {
    $crianca = resolver_crianca_selecionada($usuarioId, $_GET['crianca_id'] ?? null);
    if ($crianca) {
        $criancaId = (int) $crianca['id'];
        $resumo = buscar_resumo_atividades_crianca($criancaId);
        $total = (int) $resumo['total'];
        $concluidas = (int) $resumo['concluidas'];

        $atividade = buscar_proxima_atividade_pendente($criancaId);
        if ($atividade) {
            $passos = buscar_micro_passos_atividade((int) $atividade['id']);
            $passoAtual = garantir_passo_atual((int) $atividade['id']);
            if (!$passoAtual && $passos) {
                $passoAtual = $passos[0];
            }
        }
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar modo criança: ' . $e->getMessage());
    $erroCarregamento = 'Não foi possível carregar a rotina. Tente novamente.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modo criança - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="cabecalho">
    <div class="cabecalho__interno">
      <span class="marca">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Modo criança</span>
        </span>
      </span>
      <div class="usuario-area">
        <div>
          <span class="usuario-nome"><?php echo e($crianca['nome'] ?? ($usuario['nome'] ?? 'Usuário')); ?></span>
          <span class="usuario-papel">Acesso protegido</span>
        </div>
        <a class="botao botao--secundario botao--pequeno" href="<?php echo e(url_base('/painel.php' . ($crianca ? '?crianca_id=' . (int) $crianca['id'] : ''))); ?>">Sair do modo criança</a>
      </div>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 760px;">
      <?php if ($flash): ?>
        <div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>">
          <?php echo e($flash['mensagem']); ?>
        </div>
      <?php endif; ?>
      <?php if ($erroCarregamento !== ''): ?>
        <div class="mensagem mensagem--erro" role="alert"><?php echo e($erroCarregamento); ?></div>
      <?php endif; ?>

      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">Próxima atividade</p>
          <h1 id="titulo" class="titulo-pagina">Modo criança</h1>
          <p class="texto-suave" style="margin-top:-8px; margin-bottom: 18px;">
            <?php echo e((string) $concluidas); ?> de <?php echo e((string) $total); ?> concluídas.
          </p>

          <?php if (!$crianca): ?>
            <p class="subtitulo-pagina">Nenhuma criança cadastrada. Peça a um adulto para preparar a rotina.</p>
            <a class="botao botao--primario" href="<?php echo e(url_base('/painel.php')); ?>">Voltar ao painel</a>

          <?php elseif (!$atividade): ?>
            <?php if ($total === 0): ?>
              <p class="subtitulo-pagina">Nenhuma atividade cadastrada. Peça a um adulto para preparar a rotina.</p>
            <?php else: ?>
              <p class="subtitulo-pagina">Tudo concluído.</p>
            <?php endif; ?>
            <a class="botao botao--primario" href="<?php echo e(url_base('/painel.php?crianca_id=' . (int) $crianca['id'])); ?>">Sair do modo criança</a>

          <?php else: ?>
            <?php
              $totalPassos = count($passos);
              $indiceAtual = 0;
              foreach ($passos as $idx => $p) {
                  if ($passoAtual && (int) $p['id'] === (int) $passoAtual['id']) {
                      $indiceAtual = $idx;
                      break;
                  }
              }
              $numeroPasso = $totalPassos > 0 ? ($indiceAtual + 1) : 0;
              $duracao = (int) ($passoAtual['duracao_segundos'] ?? 0);
              $min = str_pad((string) intdiv(max(0, $duracao), 60), 2, '0', STR_PAD_LEFT);
              $seg = str_pad((string) (max(0, $duracao) % 60), 2, '0', STR_PAD_LEFT);
            ?>
            <div style="display:flex; gap:14px; align-items:flex-start; margin-bottom: 18px;">
              <div style="width:56px; height:56px; border-radius:14px; background:#dbeafe; display:flex; align-items:center; justify-content:center; font-size:1.7rem; flex:0 0 56px;" aria-hidden="true"><?php echo e((string) $atividade['icone']); ?></div>
              <div>
                <h2 style="margin:0 0 6px; font-size:1.6rem; line-height:1.2;"><?php echo e((string) $atividade['titulo']); ?></h2>
                <p class="texto-suave" style="margin:0;">Passo <?php echo e((string) $numeroPasso); ?> de <?php echo e((string) $totalPassos); ?></p>
              </div>
            </div>

            <div class="cartao" style="box-shadow:none; background:#f8f9fb;">
              <div class="cartao__corpo">
                <p style="margin:0 0 8px; font-weight:700; color:#52606d;">Agora</p>
                <p style="margin:0 0 18px; font-size:1.5rem; line-height:1.3; font-weight:700;"><?php echo e((string) ($passoAtual['texto'] ?? 'Sem micro-passo cadastrado.')); ?></p>

                <div style="background:#dbeafe; border-radius:16px; padding:24px; text-align:center; margin-bottom: 18px;">
                  <p style="margin:0 0 8px; font-weight:700; color:#1e3a8a;">Tempo</p>
                  <p id="timer" style="margin:0; font-size:clamp(2.5rem, 8vw, 4rem); line-height:1; font-weight:800; color:#1e3a8a; font-variant-numeric: tabular-nums;"><?php echo e($min . ':' . $seg); ?></p>
                </div>

                <button type="button" class="botao botao--primario botao--bloco" id="btn-comecar" <?php echo $passoAtual ? '' : 'disabled'; ?>>Começar</button>
                <p class="campo__ajuda" id="status-timer" aria-live="polite" style="margin-top:12px;">Toque em “Começar” para iniciar o tempo. (Demonstração visual sem salvar conclusão automática nesta etapa.)</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

  <?php if ($atividade && $passoAtual): ?>
  <script>
    (function () {
      var btn = document.getElementById('btn-comecar');
      var timerEl = document.getElementById('timer');
      var status = document.getElementById('status-timer');
      if (!btn || !timerEl) return;

      var total = <?php echo (int) ($passoAtual['duracao_segundos'] ?? 0); ?>;
      var restante = total;
      var intervalo = null;
      var fim = 0;

      function render(segundos) {
        var s = Math.max(0, Math.floor(segundos));
        var mm = String(Math.floor(s / 60)).padStart(2, '0');
        var ss = String(s % 60).padStart(2, '0');
        timerEl.textContent = mm + ':' + ss;
      }

      function parar() {
        if (intervalo) {
          clearInterval(intervalo);
          intervalo = null;
        }
      }

      btn.addEventListener('click', function () {
        if (intervalo) return;
        restante = total;
        fim = Date.now() + (restante * 1000);
        btn.disabled = true;
        btn.textContent = 'Em andamento';
        if (status) status.textContent = 'Tempo em andamento.';
        render(restante);

        intervalo = setInterval(function () {
          var faltam = Math.ceil((fim - Date.now()) / 1000);
          if (faltam <= 0) {
            render(0);
            parar();
            btn.textContent = 'Concluído';
            if (status) status.textContent = 'Tempo concluído. (A gravação automática do passo será implementada nas próximas fases.)';
            return;
          }
          render(faltam);
        }, 250);
      });
    })();
  </script>
  <?php endif; ?>
</body>
</html>
