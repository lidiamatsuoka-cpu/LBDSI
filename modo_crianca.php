<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();
$usuario = usuario_logado();
$flash = obter_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modo criança — Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="cabecalho">
    <div class="cabecalho__interno">
      <span class="marca">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Modo criança</span>
        </span>
      </span>
      <div class="usuario-area">
        <div>
          <span class="usuario-nome"><?php echo e($usuario['nome'] ?? 'Usuário'); ?></span>
          <span class="usuario-papel">Acesso protegido</span>
        </div>
        <a class="botao botao--secundario botao--pequeno" href="<?php echo e(url_base('/painel.php')); ?>">Sair do modo criança</a>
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
      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <h1 id="titulo" class="titulo-pagina">Modo criança</h1>
          <p class="subtitulo-pagina">Esta página está protegida por login. A execução das atividades (timer e passos) será implementada nas próximas fases do MVP.</p>
          <a class="botao botao--primario" href="<?php echo e(url_base('/painel.php')); ?>">Voltar ao painel</a>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
