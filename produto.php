<?php
/** Lista os cursos ativos e as ações disponíveis conforme a matrícula. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

/*
  Busca todos os cursos ativos cadastrados no banco.
*/
$stmt = $pdo->query('SELECT id, titulo, nivel, resumo, carga_horaria FROM cursos WHERE ativo = 1 ORDER BY ordem_exibicao ASC, titulo ASC');
$cursos = $stmt->fetchAll();

/*
  Array que vai guardar os IDs dos cursos em que o aluno já está matriculado.
*/
$cursosMatriculados = [];

/*
  Se o usuário estiver logado, busca no banco todas as matrículas dele.
  Assim conseguimos saber se o botão será "Matricular" ou "Assistir aulas".
*/
if (usuarioLogado()) {
  $stmtMatriculas = $pdo->prepare('SELECT curso_id FROM matriculas WHERE cliente_id = ?');
  $stmtMatriculas->execute([clienteIdLogado()]);

  $cursosMatriculados = array_fill_keys($stmtMatriculas->fetchAll(PDO::FETCH_COLUMN), true);
}

renderHead('Cursos', 'Catálogo de cursos disponíveis na plataforma TROTIX.');
renderNavbar('cursos');
renderFlash();
?>

<!-- Conteúdo principal da página. -->
<main id="conteudo">
  <section class="page-hero section-space">
    <div class="container text-center">
      <span class="eyebrow">Catálogo de cursos</span>

      <h1 class="fw-bold mt-3">
        Escolha sua próxima trilha de aprendizado
      </h1>

      <p class="text-secondary-custom page-hero-text mx-auto">
        Conteúdos pensados para quem quer começar ou evoluir na informática com mais clareza e organização.
      </p>
    </div>
  </section>

  <section class="section-space pt-0">
    <div class="container">

      <?php if (!$cursos): ?>

        <div class="empty-state">
          <i class="simbolo" aria-hidden="true">▤</i>
          <h2>Nenhum curso cadastrado</h2>
          <p class="text-secondary-custom mb-0">
            Cadastre cursos pelo painel administrativo para que eles apareçam aqui.
          </p>
        </div>

      <?php else: ?>

        <div class="row g-4">

          <?php foreach ($cursos as $curso): ?>

            <?php
              /*
                Verifica se o ID do curso atual está dentro da lista de cursos
                em que o aluno já está matriculado.
              */
              $alunoMatriculado = isset($cursosMatriculados[$curso['id']]);
            ?>

            <div class="col-md-6 col-xl-4">
              <div class="course-card h-100">

                <span class="course-level">
                  <?php echo e($curso['nivel']); ?>
                </span>

                <h3>
                  <?php echo e($curso['titulo']); ?>
                </h3>

                <p>
                  <?php echo e($curso['resumo']); ?>
                </p>

                <div class="course-meta">
                  <span>
                    <i class="simbolo" aria-hidden="true">◷</i>
                    <?php echo (int) $curso['carga_horaria']; ?> horas
                  </span>

                  <span>
                    <i class="simbolo" aria-hidden="true">▣</i>
                    Acesso online
                  </span>
                </div>

                <div class="mt-4 d-flex gap-2 flex-wrap">

                  <?php if (usuarioLogado()): ?>

                    <?php if ($alunoMatriculado): ?>

                      <a href="./aulas.php?curso_id=<?php echo (int) $curso['id']; ?>" class="btn btn-modern btn-sm">
                        Assistir aulas
                      </a>

                      <a href="./area_aluno.php" class="btn btn-modern-outline btn-sm">
                        Minha área
                      </a>

                    <?php else: ?>

                      <?php renderMatricula((int) $curso['id']); ?>

                      <a href="./area_aluno.php" class="btn btn-modern-outline btn-sm">
                        Minha área
                      </a>

                    <?php endif; ?>

                  <?php else: ?>

                    <a href="./login.php" class="btn btn-modern btn-sm">
                      Entrar
                    </a>

                    <a href="./cadastro.php" class="btn btn-modern-outline btn-sm">
                      Cadastrar
                    </a>

                  <?php endif; ?>

                </div>
              </div>
            </div>

          <?php endforeach; ?>

        </div>

      <?php endif; ?>

    </div>
  </section>
</main>

<?php renderFooterScripts(); ?>
