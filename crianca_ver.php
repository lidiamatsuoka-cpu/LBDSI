<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$usuarioId = (int) ($usuarioLogado['id'] ?? 0);
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$confirmarExclusao = isset($_GET['excluir']) && $_GET['excluir'] === '1';
$crianca = null;
$erro = '';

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
} catch (Throwable $e) {
    error_log('Erro ao carregar criança: ' . $e->getMessage());
    $erro = 'Não foi possível carregar a criança.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalhes da criança - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
  <style>
    .topo-acoes { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom: 18px; }
    .acoes-inline { display:flex; gap:10px; flex-wrap:wrap; }
    .dl { display:grid; grid-template-columns: minmax(140px, 220px) 1fr; gap: 10px 16px; margin: 0; }
    .dl dt { font-weight: 700; color: #52606d; }
    .dl dd { margin: 0; color: #1f2933; }
    @media (max-width: 640px) { .dl { grid-template-columns: 1fr; gap: 4px; } .dl dd { margin-bottom: 10px; } }
  </style>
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
        <a href="<?php echo e(url_base('/criancas.php')); ?>" aria-current="page">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Registros</a>
      </nav>
      <div class="usuario-area">
        <div>
          <span class="usuario-nome"><?php echo e($usuarioLogado['nome'] ?? 'Usuário'); ?></span>
          <span class="usuario-papel"><?php echo (($usuarioLogado['papel'] ?? '') === 'terapeuta') ? 'Terapeuta' : 'Responsável'; ?></span>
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
      <?php if ($erro !== ''): ?>
        <div class="mensagem mensagem--erro" role="alert"><?php echo e($erro); ?></div>
      <?php endif; ?>

      <?php if ($crianca): ?>
        <div class="topo-acoes">
          <div>
            <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
            <h1 class="titulo-pagina" style="margin-bottom:6px;">Detalhes da criança</h1>
            <p class="subtitulo-pagina mb-0">Informações cadastradas no banco de dados.</p>
          </div>
          <div class="acoes-inline">
            <a class="botao botao--secundario" href="<?php echo e(url_base('/criancas.php')); ?>">Voltar</a>
            <a class="botao botao--primario" href="<?php echo e(url_base('/crianca_form.php?id=' . (int) $crianca['id'])); ?>">Editar</a>
          </div>
        </div>

        <section class="cartao" aria-labelledby="dados-crianca">
          <div class="cartao__corpo">
            <h2 id="dados-crianca" class="mt-0" style="font-size:1.1rem;">Dados</h2>
            <dl class="dl">
              <dt>ID</dt>
              <dd><?php echo e((string) $crianca['id']); ?></dd>
              <dt>Nome</dt>
              <dd><?php echo e((string) $crianca['nome']); ?></dd>
              <dt>Usuário (dono)</dt>
              <dd><?php echo e((string) ($crianca['usuario_nome'] ?? '')); ?></dd>
              <dt>Criado em</dt>
              <dd><?php echo e((string) $crianca['criado_em']); ?></dd>
            </dl>
          </div>
        </section>

        <section class="cartao" style="margin-top: 20px;" aria-labelledby="excluir-crianca">
          <div class="cartao__corpo">
            <h2 id="excluir-crianca" class="mt-0" style="font-size:1.1rem; color:#9b2c2c;">Excluir criança</h2>
            <?php if ($confirmarExclusao): ?>
              <div style="padding:14px; border:1px solid #f2caca; background:#fdecec; border-radius:10px;">
                <p style="margin:0 0 6px; font-weight:700; color:#9b2c2c;">Excluir "<?php echo e((string) $crianca['nome']); ?>"?</p>
                <p style="margin:0 0 12px; color:#7a2222;">Esta ação não pode ser desfeita. As atividades e micro-passos vinculados também serão removidos.</p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                  <a class="botao botao--secundario" href="<?php echo e(url_base('/crianca_ver.php?id=' . (int) $crianca['id'])); ?>">Cancelar</a>
                  <form action="<?php echo e(url_base('/acoes/crianca_excluir.php')); ?>" method="post" style="margin:0;">
                    <?php echo campo_csrf(); ?>
                    <input type="hidden" name="id" value="<?php echo e((string) $crianca['id']); ?>">
                    <button type="submit" class="botao botao--primario" style="background:#9b2c2c; border-color:#9b2c2c;">Excluir definitivamente</button>
                  </form>
                </div>
              </div>
            <?php else: ?>
              <p class="texto-suave">A exclusão é permanente e exige confirmação.</p>
              <a class="botao botao--secundario" style="color:#9b2c2c; border-color:#e7caca;" href="<?php echo e(url_base('/crianca_ver.php?id=' . (int) $crianca['id'] . '&excluir=1')); ?>">Excluir criança</a>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
