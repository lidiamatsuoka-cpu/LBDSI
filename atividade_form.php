<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuario = usuario_logado();
$usuarioId = (int) ($usuario['id'] ?? 0);
$flash = obter_flash();

$criancaId = (int) ($_GET['crianca_id'] ?? 0);
$atividadeId = (int) ($_GET['id'] ?? 0);
$crianca = $criancaId > 0 ? buscar_crianca_do_usuario($criancaId, $usuarioId) : null;
if (!$crianca) {
    $crianca = resolver_crianca_selecionada($usuarioId);
    $criancaId = $crianca ? (int) $crianca['id'] : 0;
}

$atividade = null;
$passos = [['texto' => '', 'duracao_segundos' => 30]];
$tituloPagina = 'Nova atividade';
$erroCarregamento = '';

try {
    if ($atividadeId > 0) {
        $atividade = buscar_atividade_do_usuario($atividadeId, $usuarioId);
        if (!$atividade) {
            definir_flash('erro', 'Atividade não encontrada.');
            redirecionar(url_base('/painel.php'));
        }
        $criancaId = (int) $atividade['crianca_id'];
        $crianca = buscar_crianca_do_usuario($criancaId, $usuarioId);
        $passos = buscar_micro_passos_atividade($atividadeId);
        if (!$passos) {
            $passos = [['texto' => '', 'duracao_segundos' => 30]];
        }
        $tituloPagina = 'Editar atividade';
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar atividade: ' . $e->getMessage());
    $erroCarregamento = 'Não foi possível carregar a atividade.';
}

$icones = icones_permitidos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($tituloPagina); ?> - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="<?php echo e(url_base('/painel.php')); ?>">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Painel do adulto</span>
        </span>
      </a>
            <nav class="nav-principal" aria-label="Navegação principal">
        <a href="<?php echo e(url_base('/painel.php')); ?>">Painel</a>
        <a href="<?php echo e(url_base('/usuarios.php')); ?>">Usuários</a>
        <a href="<?php echo e(url_base('/criancas.php')); ?>">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>" aria-current="page">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Registros</a>
      </nav>
      <div class="usuario-area">
        <div>
          <span class="usuario-nome"><?php echo e($usuario['nome'] ?? 'Usuário'); ?></span>
          <span class="usuario-papel"><?php echo (($usuario['papel'] ?? '') === 'terapeuta') ? 'Terapeuta' : 'Responsável'; ?></span>
        </div>
        <form action="<?php echo e(url_base('/acoes/logout.php')); ?>" method="post">
          <?php echo campo_csrf(); ?>
          <button type="submit" class="botao botao--secundario botao--pequeno">Sair</button>
        </form>
      </div>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 860px;">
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
          <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">Rotina da criança</p>
          <h1 id="titulo" class="titulo-pagina"><?php echo e($tituloPagina); ?></h1>
          <p class="subtitulo-pagina">
            <?php if ($crianca): ?>
              Para: <strong><?php echo e((string) $crianca['nome']); ?></strong>. Preencha os dados e salve no banco.
            <?php else: ?>
              Cadastre uma criança no painel antes de criar atividades.
            <?php endif; ?>
          </p>

          <?php if ($crianca): ?>
            <form action="<?php echo e(url_base('/acoes/atividade_salvar.php')); ?>" method="post" novalidate>
              <?php echo campo_csrf(); ?>
              <input type="hidden" name="id" value="<?php echo e((string) ($atividade['id'] ?? 0)); ?>">
              <input type="hidden" name="crianca_id" value="<?php echo e((string) $criancaId); ?>">
              <input type="hidden" name="redirect" value="<?php echo e(valor_get('redirect') !== '' ? valor_get('redirect') : 'painel'); ?>">

              <div class="campo">
                <label for="titulo_atividade">Título da atividade <span class="obrigatorio">*</span></label>
                <input id="titulo_atividade" name="titulo" type="text" maxlength="150" required aria-required="true" value="<?php echo e((string) ($atividade['titulo'] ?? '')); ?>" placeholder="Ex.: Escovar os dentes">
              </div>

              <div class="campo">
                <label for="icone">Ícone <span class="obrigatorio">*</span></label>
                <select id="icone" name="icone" required aria-required="true">
                  <option value="" disabled <?php echo empty($atividade['icone']) ? 'selected' : ''; ?>>Selecione um ícone</option>
                  <?php foreach ($icones as $emoji => $rotulo): ?>
                    <option value="<?php echo e($emoji); ?>" <?php echo ((string) ($atividade['icone'] ?? '') === $emoji) ? 'selected' : ''; ?>>
                      <?php echo e($emoji . ' ' . $rotulo); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="campo">
                <label for="ordem">Ordem</label>
                <input id="ordem" name="ordem" type="number" min="0" step="1" value="<?php echo e((string) ($atividade['ordem'] ?? 0)); ?>">
                <p class="campo__ajuda">Número usado para ordenar a rotina (sem empate).</p>
              </div>

              <fieldset style="border:1px solid #d9d4c8; border-radius:12px; padding:16px; margin:0 0 18px;">
                <legend style="padding:0 8px; font-weight:700;">Micro-passos</legend>
                <p class="campo__ajuda" style="margin-top:0;">Cadastre pelo menos 1 micro-passo. Duração em segundos (1 a 3600).</p>

                <div id="lista-passos" style="display:grid; gap:12px;">
                  <?php foreach ($passos as $index => $passo): ?>
                    <div class="cartao passo-item" style="box-shadow:none;">
                      <div class="cartao__corpo" style="padding:14px;">
                        <p style="margin:0 0 10px; font-weight:700;">Passo <span class="passo-numero"><?php echo e((string) ($index + 1)); ?></span></p>
                        <div class="campo">
                          <label>Texto do passo <span class="obrigatorio">*</span></label>
                          <input name="passo_texto[]" type="text" maxlength="255" required aria-required="true" value="<?php echo e((string) ($passo['texto'] ?? '')); ?>" placeholder="Ex.: Pegar a escova">
                        </div>
                        <div class="campo" style="margin-bottom:0;">
                          <label>Duração (segundos) <span class="obrigatorio">*</span></label>
                          <input name="passo_duracao[]" type="number" min="1" max="3600" required aria-required="true" value="<?php echo e((string) ($passo['duracao_segundos'] ?? 30)); ?>">
                        </div>
                        <div style="margin-top:10px;">
                          <button type="button" class="botao botao--secundario botao--pequeno btn-remover-passo">Remover passo</button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div style="margin-top:12px;">
                  <button type="button" class="botao botao--secundario" id="btn-adicionar-passo">Adicionar micro-passo</button>
                </div>
              </fieldset>

              <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit" class="botao botao--primario">Salvar atividade</button>
                <a class="botao botao--secundario" href="<?php echo e(url_base((valor_get('redirect') === 'crud' ? '/atividades.php' : ('/painel.php' . ($criancaId > 0 ? '?crianca_id=' . $criancaId : ''))))); ?>">Cancelar</a>
              </div>
            </form>
          <?php else: ?>
            <a class="botao botao--primario" href="<?php echo e(url_base('/painel.php')); ?>">Voltar ao painel</a>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

  <script>
    (function () {
      var lista = document.getElementById('lista-passos');
      var btnAdd = document.getElementById('btn-adicionar-passo');
      if (!lista || !btnAdd) return;

      function renumerar() {
        var itens = lista.querySelectorAll('.passo-item');
        itens.forEach(function (item, idx) {
          var n = item.querySelector('.passo-numero');
          if (n) n.textContent = String(idx + 1);
          var btnRemover = item.querySelector('.btn-remover-passo');
          if (btnRemover) btnRemover.disabled = itens.length === 1;
        });
      }

      btnAdd.addEventListener('click', function () {
        var modelo = lista.querySelector('.passo-item');
        if (!modelo) return;
        var clone = modelo.cloneNode(true);
        clone.querySelectorAll('input').forEach(function (input) {
          if (input.name === 'passo_texto[]') input.value = '';
          if (input.name === 'passo_duracao[]') input.value = '30';
        });
        lista.appendChild(clone);
        renumerar();
        var primeiro = clone.querySelector('input[name="passo_texto[]"]');
        if (primeiro) primeiro.focus();
      });

      lista.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-remover-passo');
        if (!btn) return;
        var itens = lista.querySelectorAll('.passo-item');
        if (itens.length <= 1) return;
        var item = btn.closest('.passo-item');
        if (item) {
          item.remove();
          renumerar();
        }
      });

      renumerar();
    })();
  </script>
</body>
</html>


