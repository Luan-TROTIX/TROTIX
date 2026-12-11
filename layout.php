<?php
declare(strict_types=1);

/**
 * Componentes reutilizáveis de layout.
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

/** Emite o cabeçalho HTML com título e descrição escapados. */
function renderHead(string $titulo, string $descricao = ''): void
{
    $descricaoFinal = $descricao !== '' ? $descricao : 'Plataforma de tecnologia, cursos e evolução profissional.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?php echo e($descricaoFinal); ?>" />
  <title><?php echo e($titulo); ?> | <?php echo e(APP_NAME); ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect rx='14' width='64' height='64' fill='%236d7cff'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' fill='white' font-size='34' font-family='Arial' font-weight='700'%3ET%3C/text%3E%3C/svg%3E">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<a class="atalho" href="#conteudo">Pular para o conteúdo</a>
<?php
}

/** Monta o menu com os destinos permitidos para a conta. */
function renderNavbar(string $paginaAtual = ''): void
{
    $logado = usuarioLogado();
    $admin = usuarioEhAdmin();
?>
<!-- Cabeçalho e navegação. Os links dependem do papel vigente da conta. -->
<header class="site-navbar">
  <nav class="container navegacao" aria-label="Menu principal">
    <a class="brand-logo" href="index.php"><span class="brand-mark" aria-hidden="true">T</span>TROTIX</a>
    <button type="button" id="alternar-menu" hidden aria-controls="links-menu" aria-expanded="true">Menu</button>
    <div id="links-menu">
      <?php
      $links = ['inicio' => ['index.php', 'Início'], 'sobre' => ['sobre.php', 'Sobre'], 'cursos' => ['produto.php', 'Cursos']];
      if ($admin) {
          $links['admin'] = ['admin.php', 'Administração'];
      }
      if ($logado) {
          $links['area'] = ['area_aluno.php', 'Minha área'];
          $links['perfil'] = ['editar_perfil.php', 'Perfil'];
      } else {
          $links['login'] = ['login.php', 'Entrar'];
          $links['cadastro'] = ['cadastro.php', 'Criar conta'];
      }
      foreach ($links as $chave => [$url, $rotulo]): ?>
        <a href="<?= e($url) ?>" <?= $paginaAtual === $chave ? 'aria-current="page"' : '' ?>><?= e($rotulo) ?></a>
      <?php endforeach; ?>
      <?php if ($logado): ?>
        <form action="logout.php" method="post">
          <input type="hidden" name="csrf_token" value="<?= e(gerarTokenCsrf()) ?>">
          <button type="submit">Sair</button>
        </form>
      <?php endif; ?>
    </div>
  </nav>
</header>
<?php
}

/** Exibe o formulário de matrícula ou encaminha visitantes ao login. */
function renderMatricula(int $id): void
{
    if (!usuarioLogado()) {
        echo '<a class="btn btn-modern" href="login.php">Entrar para se matricular</a>';
        return;
    }
    ?>
    <!-- Formulário de matrícula restrito à conta autenticada. -->
    <form action="matricular.php" method="post">
      <input type="hidden" name="csrf_token" value="<?= e(gerarTokenCsrf()) ?>">
      <input type="hidden" name="curso_id" value="<?= $id ?>">
      <button class="btn btn-modern" type="submit">Matricular</button>
    </form>
    <?php
}

/** Consome o aviso de sessão uma única vez após o redirecionamento. */
function renderFlash(): void
{
    $flash = flashMensagem();
    if (!$flash) {
        return;
    }
?>
<div class="container pt-4">
  <div class="alert <?php echo e(classeMensagem((string) $flash['tipo'])); ?>" role="alert">
    <?php echo e((string) $flash['mensagem']); ?>
    <button type="button" data-fechar-aviso aria-label="Fechar aviso">×</button>
  </div>
</div>
<?php
}

/** Fecha a página com rodapé e JavaScript local. */
function renderFooterScripts(): void
{
?>
<!-- Rodapé comum e comportamentos locais da interface. -->
<footer class="rodape"><div class="container"><strong>TROTIX</strong><a href="sobre.php">Sobre a plataforma</a></div></footer>
<script src="script.js"></script>
</body>
</html>
<?php
}
