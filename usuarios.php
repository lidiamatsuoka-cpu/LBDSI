<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$flash = obter_flash();
$usuarios = [];
$erro = '';

try {
    $usuarios = buscar_usuarios();
} catch (Throwable $e) {
    error_log('Erro ao listar usuários: ' . $e->getMessage());
    $erro = 'Não foi possível carregar os usuários.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Usuários - Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
  <style>
    .tabela-wrap { overflow-x: auto; }
    .tabela { width: 100%; border-collapse: collapse; }
    .tabela th, .tabela td { padding: 14px 12px; border-bottom: 1px solid #d9d4c8; text-align: left; vertical-align: middle; }
    .tabela th { font-size: 0.9rem; color: #52606d; font-weight: 700; }
    .tabela tbody tr:hover { background: #faf9f6; }
    .linha-link { color: #1f2933; text-decoration: none; font-weight: 600; }
    .linha-link:hover { color: #1d4ed8; text-decoration: underline; }
    .acoes-icones { display: inline-flex; gap: 8px; justify-content: flex-end; }
    .acao-icone { width: 40px; height: 40px; border-radius: 10px; border: 1px solid #d9d4c8; background: #fff; color: #1d4ed8; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; }
    .acao-icone:hover { background: #f6f4ef; }
    .acao-icone--perigo { color: #9b2c2c; border-color: #e7caca; }
    .topo-lista { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom: 18px; }
  </style>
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
    <div class="conteiner">
      <?php if ($flash): ?>
        <div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>">
          <?php echo e($flash['mensagem']); ?>
        </div>
      <?php endif; ?>
      <?php if ($erro !== ''): ?>
        <div class="mensagem mensagem--erro" role="alert"><?php echo e($erro); ?></div>
      <?php endif; ?>

      <div class="topo-lista">
        <div>
          <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
          <h1 class="titulo-pagina" style="margin-bottom:6px;">Usuários</h1>
          <p class="subtitulo-pagina mb-0">Clique em um usuário para ver os detalhes.</p>
        </div>
        <a class="botao botao--primario" href="<?php echo e(url_base('/usuario_form.php')); ?>">Novo(a) Usuário</a>
      </div>

      <section class="cartao" aria-labelledby="titulo-lista">
        <div class="cartao__corpo">
          <h2 id="titulo-lista" class="mt-0" style="font-size:1.1rem;">Lista de usuários</h2>
          <?php if (!$usuarios): ?>
            <p class="texto-suave mb-0">Nenhum usuário cadastrado.</p>
          <?php else: ?>
            <div class="tabela-wrap">
              <table class="tabela">
                <thead>
                  <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Papel</th>
                    <th>Status</th>
                    <th style="width: 110px; text-align:right;">Ações</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($usuarios as $u): ?>
                    <?php $id = (int) $u['id']; ?>
                    <tr>
                      <td>
                        <a class="linha-link" href="<?php echo e(url_base('/usuario_ver.php?id=' . $id)); ?>">
                          <?php echo e((string) $u['nome']); ?>
                        </a>
                      </td>
                      <td><?php echo e((string) $u['email']); ?></td>
                      <td><?php echo ((string) $u['papel'] === 'terapeuta') ? 'Terapeuta' : 'Pai/Responsável'; ?></td>
                      <td><?php echo ((int) ($u['ativo'] ?? 0) === 1) ? 'Ativo' : 'Inativo'; ?></td>
                      <td style="text-align:right;">
                        <span class="acoes-icones">
                          <a class="acao-icone" href="<?php echo e(url_base('/usuario_form.php?id=' . $id)); ?>" title="Editar" aria-label="Editar <?php echo e((string) $u['nome']); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20h4l10.5-10.5a1.5 1.5 0 0 0 0-2L16 5a1.5 1.5 0 0 0-2.12 0L3.5 15.38V20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m12.5 6.5 5 5" stroke="currentColor" stroke-width="1.8"/></svg>
                          </a>
                          <a class="acao-icone acao-icone--perigo" href="<?php echo e(url_base('/usuario_ver.php?id=' . $id . '&excluir=1')); ?>" title="Excluir" aria-label="Excluir <?php echo e((string) $u['nome']); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 7h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M9 7V5h6v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 7l1 12h6l1-12" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                          </a>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>
</body>
</html>



