<?php
/** Apresenta a plataforma, os indicadores e os destaques do catálogo. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

// Conta alunos e cursos ativos e limita a vitrine aos três primeiros destaques.
$totalUsuarios = (int) ($pdo->query("SELECT COUNT(*) AS total FROM clientes WHERE papel = 'aluno'")->fetch()['total'] ?? 0);
$totalCursos = (int) ($pdo->query('SELECT COUNT(*) AS total FROM cursos WHERE ativo = 1')->fetch()['total'] ?? 0);
$stmtCursos = $pdo->query('SELECT id, titulo, nivel, resumo, carga_horaria FROM cursos WHERE ativo = 1 ORDER BY ordem_exibicao ASC, id DESC LIMIT 3');
$cursosDestaque = $stmtCursos->fetchAll();

renderHead('Início', 'Página inicial da TROTIX, com cursos, apresentação e acesso do aluno.');
renderNavbar('inicio');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo">
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="eyebrow mb-3 d-inline-block">Aprenda tecnologia com clareza</span>
          <h1 class="display-4 fw-bold mb-3">Cursos de informática e tecnologia</h1>
          <p class="hero-text mb-4">
            Estude fundamentos de informática, redes e programação. Escolha um curso e acesse suas aulas pela área do aluno.
          </p>

          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="./produto.php" class="btn btn-modern">Ver cursos</a>
            <?php if (usuarioLogado()): ?>
              <a href="./area_aluno.php" class="btn btn-modern-outline">Minha área</a>
            <?php else: ?>
              <a href="./cadastro.php" class="btn btn-modern-outline">Criar conta</a>
            <?php endif; ?>
          </div>

          <div class="row g-3">
            <div class="col-sm-4">
              <div class="mini-info-card h-100">
                <i class="simbolo" aria-hidden="true">◎</i>
                <div>
                  <strong><?php echo $totalUsuarios; ?></strong>
                  <p class="mb-0">alunos cadastrados</p>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="mini-info-card h-100">
                <i class="simbolo" aria-hidden="true">▷</i>
                <div>
                  <strong><?php echo $totalCursos; ?></strong>
                  <p class="mb-0">cursos ativos</p>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="mini-info-card h-100">
                <i class="simbolo" aria-hidden="true">✓</i>
                <div>
                  <strong>Conta pessoal</strong>
                  <p class="mb-0">para acompanhar suas matrículas</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-card p-4 p-md-5">
            <img class="marca-capa" src="images/marca.png" width="420" height="170" alt="TROTIX">
            <div class="hero-illustration">
              <div class="hero-chip"><i class="simbolo" aria-hidden="true">&lt;/&gt;</i> Programação</div>
              <div class="hero-chip"><i class="simbolo" aria-hidden="true">▣</i> Informática</div>
              <div class="hero-chip"><i class="simbolo" aria-hidden="true">⌘</i> Redes</div>
              <div class="hero-chip"><i class="simbolo" aria-hidden="true">⚙</i> Manutenção</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-space">
    <div class="container">
      <div class="section-heading text-center mb-5">
        <span class="eyebrow">Diferenciais</span>
        <h2 class="fw-bold mt-2">Como funciona a plataforma</h2>
        <p class="text-secondary-custom mx-auto">
          Conheça os recursos disponíveis para alunos e administradores.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="simbolo" aria-hidden="true">◎</i></div>
            <h3>Área do aluno</h3>
            <p>Um espaço privado com visão rápida da conta, matrículas e acesso às aulas.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="simbolo" aria-hidden="true">✎</i></div>
            <h3>Editar perfil</h3>
            <p>Atualização de nome, e-mail e senha com validações e mensagens padronizadas.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="simbolo" aria-hidden="true">▣</i></div>
            <h3>Mais segurança</h3>
            <p>CSRF, sessão protegida, bloqueio de tentativas excessivas de login e rotas privadas.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="simbolo" aria-hidden="true">▦</i></div>
            <h3>Painel admin</h3>
            <p>Cadastro, edição e exclusão de cursos diretamente pela plataforma.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-space pt-0">
    <div class="container">
      <div class="section-heading text-center mb-5">
        <span class="eyebrow">Cursos em destaque</span>
        <h2 class="fw-bold mt-2">Comece por aqui</h2>
      </div>

      <div class="row g-4">
        <?php foreach ($cursosDestaque as $curso): ?>
          <div class="col-md-6 col-xl-4">
            <div class="course-card h-100">
              <span class="course-level"><?php echo e($curso['nivel']); ?></span>
              <h3><?php echo e($curso['titulo']); ?></h3>
              <p><?php echo e($curso['resumo']); ?></p>
              <div class="course-meta">
                <span><i class="simbolo" aria-hidden="true">◷</i> <?php echo (int) $curso['carga_horaria']; ?>h</span>
                <span><i class="simbolo" aria-hidden="true">✧</i> Conteúdo prático</span>
              </div>
              <div class="mt-4 d-flex gap-2 flex-wrap">
                <a href="./produto.php" class="btn btn-modern btn-sm">Ver catálogo</a>
                <?php if (!usuarioLogado()): ?>
                  <a href="./cadastro.php" class="btn btn-modern-outline btn-sm">Criar conta</a>
                <?php else: ?>
                  <a href="./area_aluno.php" class="btn btn-modern-outline btn-sm">Ir para área</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php renderFooterScripts(); ?>
