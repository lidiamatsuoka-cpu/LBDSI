<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuario = usuario_logado();
$usuarioId = (int) ($usuario['id'] ?? 0);
$flash = obter_flash();
$nome = $usuario['nome'] ?? 'Usuário';
$papel = $usuario['papel'] ?? '';
$papelTexto = $papel === 'terapeuta' ? 'Terapeuta' : 'Responsável';

$criancas = [];
$criancaSelecionada = null;
$atividades = [];
$total = 0;
$concluidas = 0;
$erroCarregamento = '';
$excluirId = (int) ($_GET['excluir'] ?? 0);

try {
    $criancas = buscar_criancas_usuario($usuarioId);
    $criancaSelecionada = resolver_crianca_selecionada($usuarioId, $_GET['crianca_id'] ?? null);
    if ($criancaSelecionada) {
        $criancaId = (int) $criancaSelecionada['id'];
        $resumo = buscar_resumo_atividades_crianca($criancaId);
        $total = (int) $resumo['total'];
        $concluidas = (int) $resumo['concluidas'];
        $atividades = buscar_atividades_crianca($criancaId);
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar painel: ' . $e->getMessage());
    $erroCarregamento = 'Não foi possível carregar os dados do painel. Tente novamente.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="<?php echo e(url_base('/painel.php')); ?>" aria-label="Primeiro Passo - painel">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Painel do adulto</span>
        </span>
      </a>

            <nav class="nav-principal" aria-label="Navegação principal">
        <a href="<?php echo e(url_base('/painel.php')); ?>" aria-current="page">Painel</a>
        <a href="<?php echo e(url_base('/usuarios.php')); ?>">Usuários</a>
        <a href="<?php echo e(url_base('/criancas.php')); ?>">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Registros</a>
      </nav>

      <div class="usuario-area">
        <div>
          <span class="usuario-nome"><?php echo e($nome); ?></span>
          <span class="usuario-papel"><?php echo e($papelTexto); ?></span>
        </div>
        <form action="<?php echo e(url_base('/acoes/logout.php')); ?>" method="post">
          <?php echo campo_csrf(); ?>
          <button type="submit" class="botao botao--secundario botao--pequeno">Sair</button>
        </form>
      </div>
    </div>
  </header>

  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner">
      <?php if ($flash): ?>
        <div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>">
          <?php echo e($flash['mensagem']); ?>
        </div>
      <?php endif; ?>

      <?php if ($erroCarregamento !== ''): ?>
        <div class="mensagem mensagem--erro" role="alert"><?php echo e($erroCarregamento); ?></div>
      <?php endif; ?>

      <div class="painel-boasvindas">
        <p class="texto-suave mt-0" style="margin-bottom: 8px; font-weight: 600;">Acesso protegido</p>
        <h1 class="titulo-pagina">Olá, <?php echo e($nome); ?>.</h1>
        <p class="subtitulo-pagina">Este é o painel recebido após o login. Aqui você organiza a rotina e abre o modo criança.</p>
      </div>

      <div class="painel-grade">
        <section class="cartao" aria-labelledby="titulo-crianca">
          <div class="cartao__corpo cartao-acao">
            <h2 id="titulo-crianca">Criança</h2>
            <?php if ($criancaSelecionada): ?>
              <p class="texto-suave" style="margin-top:0;">Rotina de: <strong><?php echo e((string) $criancaSelecionada['nome']); ?></strong></p>
            <?php else: ?>
              <p class="texto-suave" style="margin-top:0;">Nenhuma criança cadastrada. Cadastre uma criança para começar a montar a rotina.</p>
            <?php endif; ?>

            <?php if (count($criancas) > 1): ?>
              <form method="get" action="<?php echo e(url_base('/painel.php')); ?>" style="margin-bottom: 16px;">
                <div class="campo" style="margin-bottom: 10px;">
                  <label for="crianca_id">Selecionar criança</label>
                  <select id="crianca_id" name="crianca_id">
                    <?php foreach ($criancas as $crianca): ?>
                      <option value="<?php echo e((string) $crianca['id']); ?>" <?php echo ((int) $crianca['id'] === (int) ($criancaSelecionada['id'] ?? 0)) ? 'selected' : ''; ?>>
                        <?php echo e((string) $crianca['nome']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <button type="submit" class="botao botao--secundario botao--pequeno">Ver rotina</button>
              </form>
            <?php endif; ?>

            <form action="<?php echo e(url_base('/acoes/crianca_salvar.php')); ?>" method="post">
              <?php echo campo_csrf(); ?>
              <input type="hidden" name="redirect" value="painel">
              <div class="campo" style="margin-bottom: 10px;">
                <label for="nome">Nome da criança <span class="obrigatorio">*</span></label>
                <input id="nome" name="nome" type="text" maxlength="120" required aria-required="true" placeholder="Ex.: Lucas">
              </div>
              <button type="submit" class="botao botao--secundario">Cadastrar criança</button>
            </form>
          </div>
        </section>

        <section class="cartao" aria-labelledby="titulo-resumo">
          <div class="cartao__corpo cartao-acao">
            <h2 id="titulo-resumo">Resumo da rotina</h2>
            <?php if ($criancaSelecionada): ?>
              <p><strong><?php echo e((string) $concluidas); ?> de <?php echo e((string) $total); ?></strong> atividades concluídas.</p>
              <div style="height:10px; background:#efebe2; border-radius:999px; overflow:hidden; margin: 12px 0 16px;" aria-hidden="true">
                <div style="height:100%; width:<?php echo $total > 0 ? e((string) (int) round(($concluidas / $total) * 100)) : '0'; ?>%; background:#1d4ed8;"></div>
              </div>
              <p class="texto-suave" style="margin-bottom: 0;">
                <?php if ($total === 0): ?>
                  Nenhuma atividade cadastrada ainda. Crie a primeira atividade para começar.
                <?php else: ?>
                  O estado fica salvo no banco de dados desta conta.
                <?php endif; ?>
              </p>
            <?php else: ?>
              <p class="texto-suave mb-0">Cadastre uma criança para ver o resumo da rotina.</p>
            <?php endif; ?>
          </div>
        </section>
      </div>

      <section class="cartao" style="margin-top: 20px;" aria-labelledby="titulo-atividades">
        <div class="cartao__corpo">
          <div style="display:flex; justify-content:space-between; gap:16px; align-items:flex-start; flex-wrap:wrap; margin-bottom: 16px;">
            <div>
              <h2 id="titulo-atividades" class="mt-0" style="margin-bottom:6px; font-size:1.35rem;">Atividades</h2>
              <p class="texto-suave mb-0">Rotina cadastrada no banco de dados.</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <?php if ($criancaSelecionada): ?>
                <a class="botao botao--primario" href="<?php echo e(url_base('/modo_crianca.php?crianca_id=' . (int) $criancaSelecionada['id'])); ?>">Modo criança</a>
                <a class="botao botao--secundario" href="<?php echo e(url_base('/atividade_form.php?crianca_id=' . (int) $criancaSelecionada['id'])); ?>">Nova atividade</a>
              <?php endif; ?>
            </div>
          </div>

          <?php if (!$criancaSelecionada): ?>
            <p class="texto-suave mb-0">Cadastre uma criança para criar atividades.</p>
          <?php elseif (!$atividades): ?>
            <p class="texto-suave mb-0">Nenhuma atividade cadastrada. Crie a primeira atividade para começar.</p>
          <?php else: ?>
            <div style="display:grid; gap:14px;">
              <?php foreach ($atividades as $atividade): ?>
                <?php
                  $atividadeId = (int) $atividade['id'];
                  $estaConcluida = (int) $atividade['concluida'] === 1;
                  $totalPassos = (int) ($atividade['total_passos'] ?? 0);
                  $passosConcluidos = (int) ($atividade['passos_concluidos'] ?? 0);
                  $rotuloPassos = $totalPassos === 1 ? '1 micro-passo' : $totalPassos . ' micro-passos';
                  $confirmandoExclusao = ($excluirId === $atividadeId);
                ?>
                <article class="cartao" style="box-shadow:none;" aria-labelledby="atividade-<?php echo e((string) $atividadeId); ?>">
                  <div class="cartao__corpo" style="padding:18px;">
                    <div style="display:flex; gap:14px; align-items:flex-start; justify-content:space-between; flex-wrap:wrap;">
                      <div style="display:flex; gap:14px; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:10px; background:#dbeafe; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex:0 0 44px;" aria-hidden="true"><?php echo e((string) $atividade['icone']); ?></div>
                        <div>
                          <h3 id="atividade-<?php echo e((string) $atividadeId); ?>" style="margin:0 0 6px; font-size:1.1rem;"><?php echo e((string) $atividade['titulo']); ?></h3>
                          <p class="texto-suave" style="margin:0;">
                            <?php echo e($rotuloPassos); ?> ·
                            <span style="font-weight:700; color:<?php echo $estaConcluida ? '#1e40af' : '#52606d'; ?>;">
                              <?php echo $estaConcluida ? 'Concluída' : 'Pendente'; ?>
                            </span>
                            <?php if ($totalPassos > 0): ?>
                              · <?php echo e((string) $passosConcluidos); ?>/<?php echo e((string) $totalPassos); ?> passos
                            <?php endif; ?>
                          </p>
                        </div>
                      </div>
                      <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                        <a class="botao botao--secundario botao--pequeno" href="<?php echo e(url_base('/atividade_form.php?id=' . $atividadeId . '&crianca_id=' . (int) $criancaSelecionada['id'])); ?>">Editar</a>
                        <?php if (!$confirmandoExclusao): ?>
                          <a class="botao botao--secundario botao--pequeno" style="color:#9b2c2c; border-color:#e7caca;" href="<?php echo e(url_base('/painel.php?crianca_id=' . (int) $criancaSelecionada['id'] . '&excluir=' . $atividadeId . '#atividade-' . $atividadeId)); ?>">Excluir</a>
                        <?php endif; ?>
                      </div>
                    </div>

                    <?php if ($confirmandoExclusao): ?>
                      <div style="margin-top:14px; padding:14px; border:1px solid #f2caca; background:#fdecec; border-radius:10px;">
                        <p style="margin:0 0 6px; font-weight:700; color:#9b2c2c;">Excluir "<?php echo e((string) $atividade['titulo']); ?>"?</p>
                        <p style="margin:0 0 12px; color:#7a2222;">Os micro-passos também serão removidos. Esta ação não pode ser desfeita.</p>
                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                          <a class="botao botao--secundario botao--pequeno" href="<?php echo e(url_base('/painel.php?crianca_id=' . (int) $criancaSelecionada['id'] . '#atividade-' . $atividadeId)); ?>">Cancelar</a>
                          <form action="<?php echo e(url_base('/acoes/atividade_excluir.php')); ?>" method="post" style="margin:0;">
                            <?php echo campo_csrf(); ?>
                            <input type="hidden" name="id" value="<?php echo e((string) $atividadeId); ?>">
                            <input type="hidden" name="crianca_id" value="<?php echo e((string) $criancaSelecionada['id']); ?>">
                            <button type="submit" class="botao botao--primario botao--pequeno" style="background:#9b2c2c; border-color:#9b2c2c;">Excluir definitivamente</button>
                          </form>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

  <footer class="rodape">
    <div class="rodape__interno">
      <p class="mb-0 mt-0">Primeiro Passo · uso interno</p>
      <ul class="lista-links">
        <li><a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a></li>
        <li><a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a></li>
      </ul>
    </div>
  </footer>
</body>
</html>




