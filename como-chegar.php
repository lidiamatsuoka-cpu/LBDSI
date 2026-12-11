<?php

require_once __DIR__ . '/includes/iniciar.php';
$usuario = usuario_logado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Como chegar — Primeiro Passo</title>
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
        <a href="<?php echo e(url_base('/quem-somos.php')); ?>">Quem somos</a>
        <a href="<?php echo e(url_base('/como-chegar.php')); ?>" aria-current="page">Como chegar</a>
      </nav>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 860px;">
      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom: 8px; font-weight: 600;">Página pública</p>
          <h1 id="titulo" class="titulo-pagina">Como chegar</h1>
          <p class="subtitulo-pagina">Informações de acesso e contato (dados fictícios para demonstração).</p>

          <div class="painel-grade">
            <div>
              <h2 style="margin:0 0 8px; font-size:1.2rem;">Endereço</h2>
              <p class="texto-suave" style="margin-top:0;">Rua das Acácias, 120 — Sala 4<br>Bairro Jardim Esperança<br>São Paulo — SP<br>CEP 04000-000</p>

              <h2 style="margin:0 0 8px; font-size:1.2rem;">Horário</h2>
              <p class="texto-suave" style="margin-top:0;">Segunda a sexta, das 8h às 17h.</p>
            </div>
            <div>
              <h2 style="margin:0 0 8px; font-size:1.2rem;">Contato</h2>
              <p class="texto-suave" style="margin-top:0;">
                <label style="font-weight:600; color:var(--cor-texto); display:block; margin-bottom:4px;">Telefone</label>
                (11) 90000-0000<br><br>
                <label style="font-weight:600; color:var(--cor-texto); display:block; margin-bottom:4px;">E-mail</label>
                contato@primeiropasso.exemplo
              </p>
            </div>
          </div>

          <div class="aviso-inline" style="margin-top: 24px;">
            Esta página é pública. O painel de atividades é restrito e exige <a href="<?php echo e(url_base('/login.php')); ?>">login com e-mail e senha</a>.
          </div>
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
