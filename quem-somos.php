<?php

require_once __DIR__ . '/includes/iniciar.php';
$flash = obter_flash();
$usuario = usuario_logado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quem somos — Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="<?php echo e(url_base('/index.php')); ?>" aria-label="Primeiro Passo - início">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Rotina em pequenos passos</span>
        </span>
      </a>
      <nav class="nav-principal" aria-label="Navegação pública">
        <?php if ($usuario): ?>
          <a href="<?php echo e(url_base('/painel.php')); ?>">Painel</a>
        <?php else: ?>
          <a href="<?php echo e(url_base('/login.php')); ?>">Entrar</a>
        <?php endif; ?>
        <a href="<?php echo e(url_base('/quem-somos.php')); ?>" aria-current="page">Quem somos</a>
        <a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a>
      </nav>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 860px;">
      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom: 8px; font-weight: 600;">Página pública</p>
          <h1 id="titulo" class="titulo-pagina">Quem somos</h1>
          <p class="subtitulo-pagina">O Primeiro Passo é um projeto criado para ajudar famílias e terapeutas a organizar rotinas em micro-passos claros e visuais.</p>
          <p>Nosso foco é facilitar o <strong>início</strong> das atividades do dia a dia, com uma interface calma, previsível e sem áudio. O adulto prepara a rotina e a criança vê apenas o próximo passo, com tempo visível na tela.</p>
          <p class="mb-0">Este conteúdo é público. Para acessar o painel e as atividades, é necessário <a href="<?php echo e(url_base('/login.php')); ?>">fazer login</a>.</p>
        </div>
      </section>
    </div>
  </main>
  <footer class="rodape">
    <div class="rodape__interno">
      <p class="mb-0 mt-0">Primeiro Passo</p>
      <ul class="lista-links">
        <li><a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a></li>
        <li><a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a></li>
      </ul>
    </div>
  </footer>
</body>
</html>
