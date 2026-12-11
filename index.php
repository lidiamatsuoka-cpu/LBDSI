<?php
// Hub temporário de protótipos visuais.
// No app real, index.php deve redirecionar para login.php ou painel.php (ver NAVEGACAO.md).
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Primeiro Passo — Protótipos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/flyonui@2.4.1/flyonui.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Manrope', 'system-ui', 'sans-serif'] },
          colors: {
            areia: '#F6F4EF', tinta: '#1F2933', suave: '#52606D', borda: '#D9D4C8',
            marca: '#1D4ED8', marcaEscura: '#1E3A8A', marcaClara: '#DBEAFE'
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Manrope', system-ui, sans-serif; background: #F6F4EF; color: #1F2933; }
    :focus-visible { outline: 3px solid #0B57D0; outline-offset: 3px; }
    .card-suave { background:#fff; border:1px solid #D9D4C8; border-radius:16px; box-shadow:0 1px 2px rgba(31,41,51,.06), 0 8px 24px rgba(31,41,51,.06); }
    .btn-marca { background:#1D4ED8; color:#fff; border:1px solid #1D4ED8; border-radius:10px; min-height:44px; padding:10px 18px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; }
    .btn-marca:hover { background:#1E3A8A; }
    .btn-sec { background:#fff; color:#1D4ED8; border:1px solid #D9D4C8; border-radius:10px; min-height:44px; padding:10px 18px; font-weight:600; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; }
    .btn-sec:hover { background:#F6F4EF; }
    .skip-link { position:absolute; left:-9999px; top:auto; width:1px; height:1px; overflow:hidden; }
    .skip-link:focus { position:fixed; left:16px; top:16px; width:auto; height:auto; padding:12px 16px; background:#1D4ED8; color:#fff; border-radius:10px; z-index:1000; }
  </style>
</head>
<body class="min-h-screen">
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="bg-white border-b border-borda">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4 flex-wrap">
      <div class="flex items-center gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-white font-bold" style="background:#1D4ED8" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M7 7.5H17M7 12H14M7 16.5H11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 3.75H18C19.2426 3.75 20.25 4.75736 20.25 6V18C20.25 19.2426 19.2426 20.25 18 20.25H6C4.75736 20.25 3.75 19.2426 3.75 18V6C3.75 4.75736 4.75736 3.75 6 3.75Z" stroke="currentColor" stroke-width="1.5"/></svg>
        </span>
        <div>
          <p class="text-lg font-extrabold text-tinta leading-tight">Primeiro Passo</p>
          <p class="text-xs text-suave">Protótipos visuais aprovados</p>
        </div>
      </div>
      <nav aria-label="Navegação principal" class="flex gap-2 flex-wrap">
        <a class="btn-sec" href="abertura.html">Abertura</a>
        <a class="btn-sec" href="painel.html">Painel</a>
        <a class="btn-sec" href="atividade.html">Atividade</a>
        <a class="btn-sec" href="modo_crianca.html">Modo criança</a>
      </nav>
    </div>
  </header>

  <main id="conteudo" tabindex="-1" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <p class="text-sm font-bold text-marca uppercase tracking-wide mb-3" style="letter-spacing:.04em;">Projeto Primeiro Passo</p>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-tinta max-w-2xl">Páginas do protótipo</h1>
    <p class="mt-4 text-lg text-suave max-w-2xl">Escolha uma tela para visualizar. Todas usam FlyonUI, têm rótulos visíveis nos campos e navegação por teclado. Os dados exibidos são fictícios.</p>

    <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <article class="card-suave p-6 flex flex-col">
        <p class="text-sm font-semibold text-suave">Tela 1</p>
        <h2 class="mt-2 text-xl font-extrabold text-tinta">Abertura</h2>
        <p class="mt-3 text-suave flex-1">Página inicial com apresentação do produto e formulário de acesso.</p>
        <a class="btn-marca mt-6" href="abertura.html">Abrir página</a>
      </article>

      <article class="card-suave p-6 flex flex-col">
        <p class="text-sm font-semibold text-suave">Tela 2</p>
        <h2 class="mt-2 text-xl font-extrabold text-tinta">Painel</h2>
        <p class="mt-3 text-suave flex-1">Visão do adulto com progresso, filtros e lista de atividades.</p>
        <a class="btn-marca mt-6" href="painel.html">Abrir página</a>
      </article>

      <article class="card-suave p-6 flex flex-col">
        <p class="text-sm font-semibold text-suave">Tela 3</p>
        <h2 class="mt-2 text-xl font-extrabold text-tinta">Atividade</h2>
        <p class="mt-3 text-suave flex-1">Formulário para criar/editar atividade e micro-passos.</p>
        <a class="btn-marca mt-6" href="atividade.html">Abrir página</a>
      </article>

      <article class="card-suave p-6 flex flex-col">
        <p class="text-sm font-semibold text-suave">Tela 4</p>
        <h2 class="mt-2 text-xl font-extrabold text-tinta">Modo criança</h2>
        <p class="mt-3 text-suave flex-1">Execução da próxima atividade com passo atual e timer visual.</p>
        <a class="btn-marca mt-6" href="modo_crianca.html">Abrir página</a>
      </article>
    </div>

    <div class="mt-10 card-suave p-5 sm:p-6">
      <h2 class="text-lg font-bold text-tinta">Observação</h2>
      <p class="mt-2 text-suave">Este índice é um hub temporário para revisão dos protótipos. No produto real, <code class="bg-areia px-1.5 py-0.5 rounded">index.php</code> vai apenas redirecionar para <code class="bg-areia px-1.5 py-0.5 rounded">login.php</code> ou <code class="bg-areia px-1.5 py-0.5 rounded">painel.php</code>, conforme o <code class="bg-areia px-1.5 py-0.5 rounded">NAVEGACAO.md</code>.</p>
    </div>
  </main>

  <footer class="border-t border-borda bg-white mt-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-sm text-suave flex flex-col sm:flex-row gap-2 sm:justify-between">
      <p>Primeiro Passo · protótipos visuais</p>
      <p>Dados fictícios para demonstração.</p>
    </div>
  </footer>
</body>
</html>
