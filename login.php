<?php

require_once __DIR__ . '/includes/iniciar.php';

if (esta_logado()) {
    redirecionar(url_base('/painel.php'));
}

$flash = obter_flash();
$email = isset($_SESSION['login_email']) ? (string) $_SESSION['login_email'] : '';
unset($_SESSION['login_email']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar — Primeiro Passo</title>
  <link rel="stylesheet" href="<?php echo e(url_base('/assets/css/estilo.css')); ?>">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

  <header class="cabecalho">
    <div class="cabecalho__interno">
      <a class="marca" href="<?php echo e(url_base('/login.php')); ?>" aria-label="Primeiro Passo - página de entrada">
        <span class="marca__simbolo" aria-hidden="true">✓</span>
        <span>
          <span class="marca__nome">Primeiro Passo</span>
          <span class="marca__sub">Rotina em pequenos passos</span>
        </span>
      </a>
      <nav class="nav-principal" aria-label="Navegação pública">
        <a href="<?php echo e(url_base('/login.php')); ?>" aria-current="page">Entrar</a>
        <a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a>
        <a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a>
      </nav>
    </div>
  </header>

  <main id="conteudo" class="pagina pagina--centro" tabindex="-1">
    <div class="conteiner">
      <section class="cartao cartao-login" aria-labelledby="titulo-login">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom: 10px; font-weight: 600;">Acesso ao sistema</p>
          <h1 id="titulo-login" class="titulo-pagina">Entrar</h1>
          <p class="subtitulo-pagina">Use seu e-mail e senha para acessar o painel.</p>

          <?php if ($flash): ?>
            <div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>">
              <?php echo e($flash['mensagem']); ?>
            </div>
          <?php endif; ?>

          <form action="<?php echo e(url_base('/acoes/login.php')); ?>" method="post" novalidate>
            <?php echo campo_csrf(); ?>

            <div class="campo">
              <label for="email">E-mail <span class="obrigatorio">*</span></label>
              <input id="email" name="email" type="email" autocomplete="username" maxlength="190" required aria-required="true" value="<?php echo e($email); ?>" placeholder="nome@exemplo.com">
            </div>

            <div class="campo">
              <label for="senha">Senha <span class="obrigatorio">*</span></label>
              <input id="senha" name="senha" type="password" autocomplete="current-password" required aria-required="true" placeholder="Digite sua senha">
            </div>

            <p class="texto-suave" style="font-size: 0.9rem; margin-top: 0; margin-bottom: 18px;">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>

            <button type="submit" class="botao botao--primario botao--bloco">Entrar</button>
          </form>

          <div class="aviso-inline">
            <strong>Usuário padrão (ambiente local):</strong><br>
            admin@controle.com.br / Contr013
          </div>
        </div>
      </section>
    </div>
  </main>

  <footer class="rodape">
    <div class="rodape__interno">
      <p class="mb-0 mt-0">Primeiro Passo · protótipo em desenvolvimento</p>
      <ul class="lista-links">
        <li><a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a></li>
        <li><a href="<?php echo e(url_base('/como-chegar.php')); ?>">Como chegar</a></li>
      </ul>
    </div>
  </footer>
</body>
</html>
