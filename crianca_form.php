<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$usuarioId = (int) ($usuarioLogado['id'] ?? 0);
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$crianca = null;
$erro = '';

if ($id > 0) {
    try {
        $crianca = buscar_crianca_por_id($id, $usuarioId);
        if (!$crianca) {
            definir_flash('erro', 'Criança não encontrada.');
            redirecionar(url_base('/criancas.php'));
        }
    } catch (Throwable $e) {
        error_log('Erro ao carregar criança para edição: ' . $e->getMessage());
        $erro = 'Não foi possível carregar a criança.';
    }
}

$tituloPagina = $id > 0 ? 'Editar criança' : 'Nova criança';
$nome = (string) ($crianca['nome'] ?? '');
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
    <div class="conteiner" style="max-width: 760px;">
      <?php if ($flash): ?>
        <div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>">
          <?php echo e($flash['mensagem']); ?>
        </div>
      <?php endif; ?>
      <?php if ($erro !== ''): ?>
        <div class="mensagem mensagem--erro" role="alert"><?php echo e($erro); ?></div>
      <?php endif; ?>

      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
          <h1 id="titulo" class="titulo-pagina"><?php echo e($tituloPagina); ?></h1>
          <p class="subtitulo-pagina">Cadastre a criança vinculada à sua conta.</p>

          <form action="<?php echo e(url_base('/acoes/crianca_salvar.php')); ?>" method="post" novalidate>
            <?php echo campo_csrf(); ?>
            <input type="hidden" name="id" value="<?php echo e((string) $id); ?>">

            <div class="campo">
              <label for="nome">Nome <span class="obrigatorio">*</span></label>
              <input id="nome" name="nome" type="text" maxlength="120" required aria-required="true" value="<?php echo e($nome); ?>" placeholder="Nome da criança">
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <button type="submit" class="botao botao--primario">Salvar</button>
              <a class="botao botao--secundario" href="<?php echo e(url_base('/criancas.php')); ?>">Cancelar</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
