<?php
/** Apresenta indicadores e operações administrativas para o catálogo de cursos. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/formulario_curso.php';

exigirAdmin();

// O painel resume as tabelas e conta os vínculos afetados por cada possível exclusão.
$usuarios = (int) ($pdo->query('SELECT COUNT(*) AS total FROM clientes')->fetch()['total'] ?? 0);
$cursos = (int) ($pdo->query('SELECT COUNT(*) AS total FROM cursos')->fetch()['total'] ?? 0);
$matriculas = (int) ($pdo->query('SELECT COUNT(*) AS total FROM matriculas')->fetch()['total'] ?? 0);
$stmt = $pdo->query('SELECT id, titulo, nivel, carga_horaria, ativo, ordem_exibicao, (SELECT COUNT(*) FROM matriculas m WHERE m.curso_id = cursos.id) AS matriculados FROM cursos ORDER BY ordem_exibicao ASC, id DESC');
$listaCursos = $stmt->fetchAll();

renderHead('Painel admin', 'Painel administrativo da TROTIX.');
renderNavbar('admin');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo">
  <section class="hero-section">
    <div class="container">
      <div class="hero-card p-4 p-md-5">
        <span class="eyebrow mb-3 d-inline-block">Administrador</span>
        <h1 class="fw-bold mb-3">Painel administrativo</h1>
        <p class="text-secondary-custom mb-4">Aqui você pode acompanhar números gerais e cadastrar, editar ou remover cursos.</p>

        <div class="dashboard-grid dashboard-grid-admin">
          <div class="dashboard-card"><strong><?php echo $usuarios; ?></strong><span>usuários</span></div>
          <div class="dashboard-card"><strong><?php echo $cursos; ?></strong><span>cursos</span></div>
          <div class="dashboard-card"><strong><?php echo $matriculas; ?></strong><span>matrículas</span></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-space pt-0">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="auth-card">
            <h2 class="fw-bold mb-3">Novo curso</h2>
            <p class="text-secondary-custom mb-4">Preencha os dados abaixo para adicionar um curso ao catálogo.</p>

            <?php renderFormularioCurso(); ?>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="feature-card h-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
              <div>
                <h2 class="fw-bold mb-1">Cursos cadastrados</h2>
                <p class="text-secondary-custom mb-0">Edite ou exclua registros do catálogo.</p>
              </div>
            </div>

            <?php if (!$listaCursos): ?>
              <div class="empty-state empty-state-small">
                <i class="simbolo" aria-hidden="true">▤</i>
                <h4>Nenhum curso cadastrado</h4>
                <p class="text-secondary-custom mb-0">Use o formulário ao lado para criar o primeiro curso.</p>
              </div>
            <?php else: ?>
              <div class="admin-course-list">
                <?php foreach ($listaCursos as $curso): ?>
                  <div class="admin-course-item">
                    <div class="admin-course-content">
                      <span class="course-level"><?php echo e($curso['nivel']); ?></span>
                      <h3><?php echo e($curso['titulo']); ?></h3>
                      <p class="mb-2">Carga horária: <?php echo (int) $curso['carga_horaria']; ?>h • Ordem: <?php echo (int) $curso['ordem_exibicao']; ?> • <?php echo (int) $curso['ativo'] === 1 ? 'Ativo' : 'Inativo'; ?></p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                      <a href="./editar_curso.php?id=<?php echo (int) $curso['id']; ?>" class="btn btn-modern-outline btn-sm">Editar</a>
                      <details class="confirmacao">
                        <summary>Excluir</summary>
                        <!-- O administrador confirma o impacto antes de enviar o formulário. -->
                        <form action="excluir_curso.php" method="post">
                          <input type="hidden" name="csrf_token" value="<?= e(gerarTokenCsrf()) ?>">
                          <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">
                          <input type="hidden" name="matriculados" value="<?= (int) $curso['matriculados'] ?>">
                          <p>Excluir este curso também remove <?= (int) $curso['matriculados'] ?> matrícula(s). Para manter o histórico, desative o curso em Editar.</p>
                          <button class="btn btn-danger-soft">Confirmar exclusão</button>
                        </form>
                      </details>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php renderFooterScripts(); ?>
