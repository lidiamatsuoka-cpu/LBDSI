<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$confirmarExclusao = isset($_GET['excluir']) && $_GET['excluir'] === '1';
$usuario = null;
$erro = '';

if ($id <= 0) {
    definir_flash('erro', 'Usuário inválido.');
    redirecionar(url_base('/usuarios.php'));
}

try {
    $usuario = buscar_usuario_por_id($id);
    if (!$usuario) {
        definir_flash('erro', 'Usuário não encontrado.');
        redirecionar(url_base('/usuarios.php'));
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar usuário: ' . $e->getMessage());
    $erro = 'Não foi possível carregar o usuário.';
}

$ehProprio = $usuario && ((int) $usuario['id'] === (int) ($usuarioLogado['id'] ?? 0));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalhes do usuário - Primeiro Passo</title>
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
        <a href="<?php echo e(url_base('/usuarios.php')); ?>" aria-current="page">Usuários</a>
        <a href="<?php echo e(url_base('/criancas.php')); ?>">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Registros</a>
        <a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a>
        <a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a>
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

      <?php if ($usuario): ?>
        <div class="topo-acoes">
          <div>
            <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
            <h1 class="titulo-pagina" style="margin-bottom:6px;">Detalhes do usuário</h1>
            <p class="subtitulo-pagina mb-0">Informações cadastradas no banco de dados.</p>
          </div>
          <div class="acoes-inline">
            <a class="botao botao--secundario" href="<?php echo e(url_base('/usuarios.php')); ?>">Voltar</a>
            <a class="botao botao--primario" href="<?php echo e(url_base('/usuario_form.php?id=' . (int) $usuario['id'])); ?>">Editar</a>
          </div>
        </div>

        <section class="cartao" aria-labelledby="dados-usuario">
          <div class="cartao__corpo">
            <h2 id="dados-usuario" class="mt-0" style="font-size:1.1rem;">Dados</h2>
            <dl class="dl">
              <dt>ID</dt>
              <dd><?php echo e((string) $usuario['id']); ?></dd>

              <dt>Nome</dt>
              <dd><?php echo e((string) $usuario['nome']); ?></dd>

              <dt>E-mail</dt>
              <dd><?php echo e((string) $usuario['email']); ?></dd>

              <dt>Telefone</dt>
              <dd><?php echo e((string) ($usuario['telefone'] ?? '')); ?></dd>

              <dt>Papel</dt>
              <dd><?php echo ((string) $usuario['papel'] === 'terapeuta') ? 'Terapeuta' : 'Pai/Responsável'; ?></dd>

              <dt>Ativo</dt>
              <dd><?php echo ((int) ($usuario['ativo'] ?? 0) === 1) ? 'Sim' : 'Não'; ?></dd>

              <dt>Primeiro acesso</dt>
              <dd><?php echo ((int) ($usuario['primeiro_acesso'] ?? 0) === 1) ? 'Pendente' : 'Concluído'; ?></dd>

              <dt>Criado em</dt>
              <dd><?php echo e((string) $usuario['criado_em']); ?></dd>
            </dl>
          </div>
        </section>

        <section class="cartao" style="margin-top: 20px;" aria-labelledby="excluir-usuario">
          <div class="cartao__corpo">
            <h2 id="excluir-usuario" class="mt-0" style="font-size:1.1rem; color:#9b2c2c;">Excluir usuário</h2>
            <?php if ($ehProprio): ?>
              <p class="texto-suave mb-0">Você está logado com este usuário. Para segurança, a exclusão do próprio usuário não é permitida por esta tela.</p>
            <?php elseif ($confirmarExclusao): ?>
              <div style="padding:14px; border:1px solid #f2caca; background:#fdecec; border-radius:10px;">
                <p style="margin:0 0 6px; font-weight:700; color:#9b2c2c;">Excluir "<?php echo e((string) $usuario['nome']); ?>"?</p>
                <p style="margin:0 0 12px; color:#7a2222;">Esta ação não pode ser desfeita. Se houver registros vinculados, a exclusão pode ser bloqueada.</p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                  <a class="botao botao--secundario" href="<?php echo e(url_base('/usuario_ver.php?id=' . (int) $usuario['id'])); ?>">Cancelar</a>
                  <form action="<?php echo e(url_base('/acoes/usuario_excluir.php')); ?>" method="post" style="margin:0;">
                    <?php echo campo_csrf(); ?>
                    <input type="hidden" name="id" value="<?php echo e((string) $usuario['id']); ?>">
                    <button type="submit" class="botao botao--primario" style="background:#9b2c2c; border-color:#9b2c2c;">Excluir definitivamente</button>
                  </form>
                </div>
              </div>
            <?php else: ?>
              <p class="texto-suave">A exclusão é permanente e exige confirmação.</p>
              <a class="botao botao--secundario" style="color:#9b2c2c; border-color:#e7caca;" href="<?php echo e(url_base('/usuario_ver.php?id=' . (int) $usuario['id'] . '&excluir=1')); ?>">Excluir usuário</a>
            <?php endif; ?>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>


