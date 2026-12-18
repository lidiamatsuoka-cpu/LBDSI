<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$usuarioId = (int) ($usuarioLogado['id'] ?? 0);
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$confirmarExclusao = isset($_GET['excluir']) && $_GET['excluir'] === '1';
$registro = null;
$erro = '';

if ($id <= 0) {
    definir_flash('erro', 'Registro inválido.');
    redirecionar(url_base('/registros_conclusao.php'));
}

try {
    $registro = buscar_registro_conclusao_por_id($id, $usuarioId);
    if (!$registro) {
        definir_flash('erro', 'Registro não encontrado.');
        redirecionar(url_base('/registros_conclusao.php'));
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar registro de conclusão: ' . $e->getMessage());
    $erro = 'Não foi possível carregar o registro.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalhes do registro - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
  <style>
    .topo-acoes { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom: 18px; }
    .acoes-inline { display:flex; gap:10px; flex-wrap:wrap; }
    .dl { display:grid; grid-template-columns: minmax(160px, 240px) 1fr; gap: 10px 16px; margin: 0; }
    .dl dt { font-weight: 700; color: #52606d; } .dl dd { margin: 0; color: #1f2933; }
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
        <a href="<?php echo e(url_base('/atividades.php')); ?>">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>" aria-current="page">Registros</a>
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

      <?php if ($registro): ?>
        <div class="topo-acoes">
          <div>
            <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
            <h1 class="titulo-pagina" style="margin-bottom:6px;">Detalhes do registro</h1>
            <p class="subtitulo-pagina mb-0">Informações do histórico de conclusão.</p>
          </div>
          <div class="acoes-inline">
            <a class="botao botao--secundario" href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Voltar</a>
            <a class="botao botao--primario" href="<?php echo e(url_base('/registro_conclusao_form.php?id=' . (int) $registro['id'])); ?>">Editar</a>
          </div>
        </div>

        <section class="cartao" aria-labelledby="dados">
          <div class="cartao__corpo">
            <h2 id="dados" class="mt-0" style="font-size:1.1rem;">Dados</h2>
            <dl class="dl">
              <dt>ID</dt><dd><?php echo e((string) $registro['id']); ?></dd>
              <dt>Atividade</dt><dd><?php echo e((string) $registro['atividade_titulo']); ?></dd>
              <dt>Criança</dt><dd><?php echo e((string) $registro['crianca_nome']); ?></dd>
              <dt>Concluída por</dt><dd><?php echo e((string) $registro['usuario_nome']); ?></dd>
              <dt>Concluída em</dt><dd><?php echo e((string) $registro['concluida_em']); ?></dd>
            </dl>
          </div>
        </section>

        <section class="cartao" style="margin-top: 20px;" aria-labelledby="excluir">
          <div class="cartao__corpo">
            <h2 id="excluir" class="mt-0" style="font-size:1.1rem; color:#9b2c2c;">Excluir registro</h2>
            <?php if ($confirmarExclusao): ?>
              <div style="padding:14px; border:1px solid #f2caca; background:#fdecec; border-radius:10px;">
                <p style="margin:0 0 6px; font-weight:700; color:#9b2c2c;">Excluir este registro?</p>
                <p style="margin:0 0 12px; color:#7a2222;">O registro será removido do histórico e a atividade será reaberta (estado atual).</p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                  <a class="botao botao--secundario" href="<?php echo e(url_base('/registro_conclusao_ver.php?id=' . (int) $registro['id'])); ?>">Cancelar</a>
                  <form action="<?php echo e(url_base('/acoes/registro_conclusao_excluir.php')); ?>" method="post" style="margin:0;">
                    <?php echo campo_csrf(); ?>
                    <input type="hidden" name="id" value="<?php echo e((string) $registro['id']); ?>">
                    <input type="hidden" name="atividade_id" value="<?php echo e((string) $registro['atividade_id']); ?>">
                    <button type="submit" class="botao botao--primario" style="background:#9b2c2c; border-color:#9b2c2c;">Excluir definitivamente</button>
                  </form>
                </div>
              </div>
            <?php else: ?>
              <p class="texto-suave">A exclusão é permanente e exige confirmação.</p>
              <a class="botao botao--secundario" style="color:#9b2c2c; border-color:#e7caca;" href="<?php echo e(url_base('/registro_conclusao_ver.php?id=' . (int) $registro['id'] . '&excluir=1')); ?>">Excluir registro</a>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
