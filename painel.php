<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuario = usuario_logado();
$flash = obter_flash();
$nome = $usuario['nome'] ?? 'Usuário';
$papel = $usuario['papel'] ?? '';
$papelTexto = $papel === 'terapeuta' ? 'Terapeuta' : 'Responsável';

try {
    $stmt = conexao()->prepare('SELECT COUNT(*) AS total, SUM(concluida = 1) AS concluidas FROM atividades WHERE usuario_id = ?');
    $stmt->execute([(int) $usuario['id']]);
    $resumo = $stmt->fetch() ?: ['total' => 0, 'concluidas' => 0];
    $total = (int) ($resumo['total'] ?? 0);
    $concluidas = (int) ($resumo['concluidas'] ?? 0);
} catch (Throwable $e) {
    error_log('Erro ao carregar resumo do painel: ' . $e->getMessage());
    $total = 0;
    $concluidas = 0;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel — Primeiro Passo</title>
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
        <a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a>
        <a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a>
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

      <div class="painel-boasvindas">
        <p class="texto-suave mt-0" style="margin-bottom: 8px; font-weight: 600;">Acesso protegido</p>
        <h1 class="titulo-pagina">Olá, <?php echo e($nome); ?>.</h1>
        <p class="subtitulo-pagina">Este é o painel recebido após o login. Aqui você vai organizar a rotina e abrir o modo criança.</p>
      </div>

      <div class="painel-grade">
        <section class="cartao" aria-labelledby="titulo-resumo">
          <div class="cartao__corpo cartao-acao">
            <h2 id="titulo-resumo">Resumo da rotina</h2>
            <p><strong><?php echo e((string) $concluidas); ?> de <?php echo e((string) $total); ?></strong> atividades concluídas.</p>
            <p class="texto-suave" style="margin-bottom: 0;">
              <?php if ($total === 0): ?>
                Nenhuma atividade cadastrada ainda. O cadastro de atividades será implementado na próxima etapa do MVP.
              <?php else: ?>
                O estado fica salvo no banco de dados desta conta.
              <?php endif; ?>
            </p>
          </div>
        </section>

        <section class="cartao" aria-labelledby="titulo-proximos-passos">
          <div class="cartao__corpo cartao-acao">
            <h2 id="titulo-proximos-passos">Próximos passos</h2>
            <p>O controle de acesso já está ativo: páginas internas exigem login com e-mail e senha.</p>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <a class="botao botao--primario" href="<?php echo e(url_base('/modo_crianca.php')); ?>">Abrir modo criança</a>
              <a class="botao botao--secundario" href="<?php echo e(url_base('/atividade_form.php')); ?>">Nova atividade</a>
            </div>
            <p class="campo__ajuda" style="margin-top: 12px;">Essas telas estarão disponíveis nas próximas fases; por enquanto, permanecem protegidas por login.</p>
          </div>
        </section>
      </div>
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
