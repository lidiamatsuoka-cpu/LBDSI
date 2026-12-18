<?php

require_once __DIR__ . '/includes/iniciar.php';
exigir_login();

$usuarioLogado = usuario_logado();
$usuarioId = (int) ($usuarioLogado['id'] ?? 0);
$flash = obter_flash();
$id = (int) ($_GET['id'] ?? 0);
$registro = null;
$erro = '';
$atividades = [];

try {
    $atividades = buscar_atividades_usuario($usuarioId);
    if ($id > 0) {
        $registro = buscar_registro_conclusao_por_id($id, $usuarioId);
        if (!$registro) {
            definir_flash('erro', 'Registro não encontrado.');
            redirecionar(url_base('/registros_conclusao.php'));
        }
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar registro para edição: ' . $e->getMessage());
    $erro = 'Não foi possível carregar os dados.';
}

$tituloPagina = $id > 0 ? 'Editar registro de conclusão' : 'Novo registro de conclusão';
$atividadeId = (int) ($registro['atividade_id'] ?? ($_GET['atividade_id'] ?? 0));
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
      <a class="marca" href="<?php echo e(url_base('/painel.php')); ?>"><span class="marca__simbolo" aria-hidden="true">✓</span><span><span class="marca__nome">Primeiro Passo</span><span class="marca__sub">Painel do adulto</span></span></a>
      <nav class="nav-principal" aria-label="Navegação principal">
        <a href="<?php echo e(url_base('/painel.php')); ?>">Painel</a>
        <a href="<?php echo e(url_base('/usuarios.php')); ?>">Usuários</a>
        <a href="<?php echo e(url_base('/criancas.php')); ?>">Crianças</a>
        <a href="<?php echo e(url_base('/atividades.php')); ?>">Atividades</a>
        <a href="<?php echo e(url_base('/micro_passos.php')); ?>">Micro-passos</a>
        <a href="<?php echo e(url_base('/registros_conclusao.php')); ?>" aria-current="page">Registros</a>
      </nav>
      <div class="usuario-area">
        <div><span class="usuario-nome"><?php echo e($usuarioLogado['nome'] ?? 'Usuário'); ?></span><span class="usuario-papel"><?php echo (($usuarioLogado['papel'] ?? '') === 'terapeuta') ? 'Terapeuta' : 'Responsável'; ?></span></div>
        <form action="<?php echo e(url_base('/acoes/logout.php')); ?>" method="post"><?php echo campo_csrf(); ?><button type="submit" class="botao botao--secundario botao--pequeno">Sair</button></form>
      </div>
    </div>
  </header>
  <main id="conteudo" class="pagina" tabindex="-1">
    <div class="conteiner" style="max-width: 760px;">
      <?php if ($flash): ?><div class="mensagem mensagem--<?php echo e($flash['tipo'] === 'sucesso' ? 'sucesso' : ($flash['tipo'] === 'aviso' ? 'aviso' : 'erro')); ?>" role="<?php echo e($flash['tipo'] === 'sucesso' ? 'status' : 'alert'); ?>"><?php echo e($flash['mensagem']); ?></div><?php endif; ?>
      <?php if ($erro !== ''): ?><div class="mensagem mensagem--erro" role="alert"><?php echo e($erro); ?></div><?php endif; ?>

      <section class="cartao" aria-labelledby="titulo">
        <div class="cartao__corpo">
          <p class="texto-suave mt-0" style="margin-bottom:8px; font-weight:600;">CRUD</p>
          <h1 id="titulo" class="titulo-pagina"><?php echo e($tituloPagina); ?></h1>
          <p class="subtitulo-pagina">Registre a conclusão de uma atividade (histórico). O estado atual da atividade também será marcado como concluído.</p>

          <form action="<?php echo e(url_base('/acoes/registro_conclusao_salvar.php')); ?>" method="post" novalidate>
            <?php echo campo_csrf(); ?>
            <input type="hidden" name="id" value="<?php echo e((string) $id); ?>">

            <div class="campo">
              <label for="atividade_id">Atividade <span class="obrigatorio">*</span></label>
              <select id="atividade_id" name="atividade_id" required aria-required="true">
                <option value="">Selecione uma atividade</option>
                <?php foreach ($atividades as $a): ?>
                  <option value="<?php echo e((string) $a['id']); ?>" <?php echo ((int) $a['id'] === $atividadeId) ? 'selected' : ''; ?>>
                    <?php echo e((string) $a['crianca_nome'] . ' — ' . $a['titulo']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <p class="texto-suave">Usuário responsável: <strong><?php echo e((string) ($usuarioLogado['nome'] ?? '')); ?></strong> (sessão atual).</p>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
              <button type="submit" class="botao botao--primario">Salvar</button>
              <a class="botao botao--secundario" href="<?php echo e(url_base('/registros_conclusao.php')); ?>">Cancelar</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
