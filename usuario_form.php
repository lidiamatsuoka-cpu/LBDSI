<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$usuario = null;
$erro = '';

$dadosForm = $_SESSION['usuario_form'] ?? null;
unset($_SESSION['usuario_form']);

if ($id > 0) {
    try {
        $usuario = buscar_usuario_por_id($id);
        if (!$usuario) {
            definir_flash('erro', 'Usuário não encontrado.');
            redirecionar(url_base('/usuarios.php'));
        }
    } catch (Throwable $e) {
        error_log('Erro ao carregar usuário para edição: ' . $e->getMessage());
        $erro = 'Não foi possível carregar o usuário.';
    }
}

$valores = [
    'nome' => $dadosForm['nome'] ?? ($usuario['nome'] ?? ''),
    'email' => $dadosForm['email'] ?? ($usuario['email'] ?? ''),
    'telefone' => $dadosForm['telefone'] ?? ($usuario['telefone'] ?? ''),
    'papel' => $dadosForm['papel'] ?? ($usuario['papel'] ?? 'pai'),
    'ativo' => isset($dadosForm['ativo']) ? (int) $dadosForm['ativo'] : (int) ($usuario['ativo'] ?? 1),
    'primeiro_acesso' => isset($dadosForm['primeiro_acesso']) ? (int) $dadosForm['primeiro_acesso'] : (int) ($usuario['primeiro_acesso'] ?? 1),
];

$tituloPagina = $id > 0 ? 'Editar usuário' : 'Novo(a) Usuário';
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
          <p class="subtitulo-pagina">Preencha os dados do usuário. A senha é armazenada com hash.</p>

          <form action="<?php echo e(url_base('/acoes/usuario_salvar.php')); ?>" method="post" novalidate>
            <?php echo campo_csrf(); ?>
            <input type="hidden" name="id" value="<?php echo e((string) $id); ?>">

            <div class="campo">
              <label for="nome">Nome <span class="obrigatorio">*</span></label>
              <input id="nome" name="nome" type="text" maxlength="120" required aria-required="true" value="<?php echo e((string) $valores['nome']); ?>" placeholder="Nome completo">
            </div>

            <div class="campo">
              <label for="email">E-mail <span class="obrigatorio">*</span></label>
              <input id="email" name="email" type="email" maxlength="190" required aria-required="true" value="<?php echo e((string) $valores['email']); ?>" placeholder="nome@exemplo.com">
            </div>

            <div class="campo">
              <label for="telefone">Telefone</label>
              <input id="telefone" name="telefone" type="text" maxlength="20" value="<?php echo e((string) $valores['telefone']); ?>" placeholder="(11) 90000-0000">
              <p class="campo__ajuda">Opcional.</p>
            </div>

            <div class="campo">
              <label for="papel">Papel <span class="obrigatorio">*</span></label>
              <select id="papel" name="papel" required aria-required="true">
                <option value="pai" <?php echo ($valores['papel'] === 'pai') ? 'selected' : ''; ?>>Pai/Responsável</option>
                <option value="terapeuta" <?php echo ($valores['papel'] === 'terapeuta') ? 'selected' : ''; ?>>Terapeuta</option>
              </select>
            </div>

            <div class="campo">
              <label style="display:flex; gap:10px; align-items:flex-start; font-weight:600;">
                <input type="checkbox" name="ativo" value="1" <?php echo ((int) $valores['ativo'] === 1) ? 'checked' : ''; ?> style="margin-top:4px;">
                <span>Usuário ativo</span>
              </label>
              <p class="campo__ajuda">Desmarque para cadastrar como inativo.</p>
            </div>

            <div class="campo">
              <label style="display:flex; gap:10px; align-items:flex-start; font-weight:600;">
                <input type="checkbox" name="primeiro_acesso" value="1" <?php echo ((int) $valores['primeiro_acesso'] === 1) ? 'checked' : ''; ?> style="margin-top:4px;">
                <span>Primeiro acesso pendente</span>
              </label>
              <p class="campo__ajuda">Indica se o usuário ainda precisa concluir o primeiro acesso.</p>
            </div>

            <div class="campo">
              <label for="senha">Senha <?php echo $id > 0 ? '' : '<span class="obrigatorio">*</span>'; ?></label>
              <input id="senha" name="senha" type="password" autocomplete="new-password" <?php echo $id > 0 ? '' : 'required aria-required="true"'; ?> placeholder="<?php echo $id > 0 ? 'Deixe em branco para manter a senha atual' : 'Mínimo 8 caracteres'; ?>">
              <p class="campo__ajuda"><?php echo $id > 0 ? 'Preencha apenas se quiser alterar a senha.' : 'Mínimo de 8 caracteres.'; ?></p>
            </div>

            <div class="campo">
              <label for="senha_confirmacao">Confirmar senha <?php echo $id > 0 ? '' : '<span class="obrigatorio">*</span>'; ?></label>
              <input id="senha_confirmacao" name="senha_confirmacao" type="password" autocomplete="new-password" <?php echo $id > 0 ? '' : 'required aria-required="true"'; ?> placeholder="Repita a senha">
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <button type="submit" class="botao botao--primario">Salvar</button>
              <a class="botao botao--secundario" href="<?php echo e(url_base('/usuarios.php')); ?>">Cancelar</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
</body>
</html>



