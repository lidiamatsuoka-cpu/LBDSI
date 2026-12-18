<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$usuarioId = (int) ($usuarioLogado['id'] ?? 0);
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$confirmarExclusao = isset($_GET['excluir']) && $_GET['excluir'] === '1';
$atividade = null;
$passos = [];
$erro = '';

if ($id <= 0) {
    definir_flash('erro', 'Atividade inválida.');
    redirecionar(url_base('/atividades.php'));
}

try {
    $atividade = buscar_atividade_por_id($id, $usuarioId);
    if (!$atividade) {
        definir_flash('erro', 'Atividade não encontrada.');
        redirecionar(url_base('/atividades.php'));
    }
    $passos = buscar_micro_passos_atividade($id);
} catch (Throwable $e) {
    error_log('Erro ao carregar atividade: ' . $e->getMessage());
    $erro = 'Não foi possível carregar a atividade.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalhes da atividade - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
  <style>
    .topo-acoes { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom: 18px; }
    .acoes-inline { display:flex; gap:10px; flex-wrap:wrap; }
    .dl { display:grid; grid-template-columns: minmax(140px, 220px) 1fr; gap: 10px 16px; margin: 0; }
    .dl dt { font-weight: 700; color: #52606d; } .dl dd { margin: 0; color: #1f2933; }
    .lista-passos { margin: 0; padding-left: 20px; }
    .lista-passos li { margin-bottom: 8px; }
    @media (max-width: 640px) { .dl { grid-template-columns: 1fr; gap: 4px; } .dl dd { margin-bottom: 10px; } }
  </style>
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="<?php echo e(url_base('/painel.php')); ?>"><span class="marca__simbolo" aria-hidden="true">✓</span><span><span class="marca__nome">Primeiro Passo</span><span class="marca__sub">Painel do adulto</span></span></a>
      <nav class="nav-principal" aria-label="Navegação principal">
        <a href="<?php echo e(url_base('/painel.php')); ?>">Painel</a>
        <a href="<?php echo e(url_base('/usuarios.php')); ?>">Usuários</a>
        <a href="<?php echo e(url_base('/criancas.php')); ?>">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>" aria-current="page">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Registros</a>
      </nav>
      <div class="usuario-area">
        <div><span class="usuario-nome"><?php echo e($usuarioLogado['nome'] ?? 'Usuário'); ?></span><span class="usuario-papel"><?php echo (($usuarioLogado['papel'] ?? '') === 'terapeuta') ? 'Terapeuta' : 'Responsável'; ?></span></div>
        <form action="<?php echo e(url_base('/acoes/logout.php')); ?>" method="post"><?php echo campo_csrf(); ?><button type="submit" class="botao botao--secundario botao--pequeno">Sair</button></form>
      </div>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 860px;">
      <?php if ($flash): ?><div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>"><?php echo e($flash['mensagem']); ?></div><?php endif; ?>
      <?php if ($erro !== ''): ?><div class="mensagem mensagem--erro" role="alert"><?php echo e($erro); ?></div><?php endif; ?>

      <?php if ($atividade): ?>
        <div class="topo-acoes">
          <div>
            <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
            <h1 class="titulo-pagina" style="margin-bottom:6px;">Detalhes da atividade</h1>
            <p class="subtitulo-pagina mb-0">Informações cadastradas no banco de dados.</p>
          </div>
          <div class="acoes-inline">
            <a class="botao botao--secundario" href="<?php echo e(url_base('/atividades.php')); ?>">Voltar</a>
            <a class="botao botao--primario" href="<?php echo e(url_base('/atividade_form.php?id=' . (int) $atividade['id'] . '&crianca_id=' . (int) $atividade['crianca_id'])); ?>">Editar</a>
          </div>
        </div>

        <section class="cartao" aria-labelledby="dados">
          <div class="cartao__corpo">
            <h2 id="dados" class="mt-0" style="font-size:1.1rem;">Dados</h2>
            <dl class="dl">
              <dt>ID</dt><dd><?php echo e((string) $atividade['id']); ?></dd>
              <dt>Título</dt><dd><?php echo e((string) $atividade['titulo']); ?></dd>
              <dt>Ícone</dt><dd><?php echo e((string) $atividade['icone']); ?></dd>
              <dt>Criança</dt><dd><?php echo e((string) $atividade['crianca_nome']); ?></dd>
              <dt>Ordem</dt><dd><?php echo e((string) $atividade['ordem']); ?></dd>
              <dt>Status</dt><dd><?php echo ((int) $atividade['concluida'] === 1) ? 'Concluída' : 'Pendente'; ?></dd>
              <dt>Criado em</dt><dd><?php echo e((string) $atividade['criado_em']); ?></dd>
            </dl>
          </div>
        </section>

        <section class="cartao" style="margin-top:20px;" aria-labelledby="passos">
          <div class="cartao__corpo">
            <h2 id="passos" class="mt-0" style="font-size:1.1rem;">Micro-passos</h2>
            <?php if (!$passos): ?>
              <p class="texto-suave mb-0">Nenhum micro-passo cadastrado.</p>
            <?php else: ?>
              <ol class="lista-passos">
                <?php foreach ($passos as $p): ?>
                  <li><?php echo e((string) $p['texto']); ?> <span class="texto-suave">(<?php echo e((string) $p['duracao_segundos']); ?>s<?php echo ((int)$p['concluido']===1)?', concluído':''; ?>)</span></li>
                <?php endforeach; ?>
              </ol>
            <?php endif; ?>
          </div>
        </section>

        <section class="cartao" style="margin-top: 20px;" aria-labelledby="excluir">
          <div class="cartao__corpo">
            <h2 id="excluir" class="mt-0" style="font-size:1.1rem; color:#9b2c2c;">Excluir atividade</h2>
            <?php if ($confirmarExclusao): ?>
              <div style="padding:14px; border:1px solid #f2caca; background:#fdecec; border-radius:10px;">
                <p style="margin:0 0 6px; font-weight:700; color:#9b2c2c;">Excluir "<?php echo e((string) $atividade['titulo']); ?>"?</p>
                <p style="margin:0 0 12px; color:#7a2222;">Esta ação não pode ser desfeita. Os micro-passos vinculados também serão removidos.</p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                  <a class="botao botao--secundario" href="<?php echo e(url_base('/atividade_ver.php?id=' . (int) $atividade['id'])); ?>">Cancelar</a>
                  <form action="<?php echo e(url_base('/acoes/atividade_excluir.php')); ?>" method="post" style="margin:0;">
                    <?php echo campo_csrf(); ?>
                    <input type="hidden" name="id" value="<?php echo e((string) $atividade['id']); ?>">
                    <input type="hidden" name="crianca_id" value="<?php echo e((string) $atividade['crianca_id']); ?>">
                    <input type="hidden" name="redirect" value="crud">
                    <button type="submit" class="botao botao--primario" style="background:#9b2c2c; border-color:#9b2c2c;">Excluir definitivamente</button>
                  </form>
                </div>
              </div>
            <?php else: ?>
              <p class="texto-suave">A exclusão é permanente e exige confirmação.</p>
              <a class="botao botao--secundario" style="color:#9b2c2c; border-color:#e7caca;" href="<?php echo e(url_base('/atividade_ver.php?id=' . (int) $atividade['id'] . '&excluir=1')); ?>">Excluir atividade</a>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
