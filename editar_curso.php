<?php
/** Carrega o curso escolhido para edição por um administrador. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/formulario_curso.php';

exigirAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

// Carrega apenas os campos editáveis após a autorização administrativa.
$stmt = $pdo->prepare('SELECT id, titulo, nivel, resumo, carga_horaria, ordem_exibicao, ativo FROM cursos WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$curso = $stmt->fetch();

if (!$curso) {
    definirFlash('warning', 'Curso não encontrado.');
    header('Location: admin.php');
    exit;
}

renderHead('Editar curso', 'Atualize um curso do catálogo.');
renderNavbar('admin');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo" class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Administrador</span>
            <h1 class="fw-bold mt-3 mb-2">Editar curso</h1>
            <p class="text-secondary-custom mb-0">Atualize os dados abaixo e salve as alterações.</p>
          </div>

          <?php renderFormularioCurso($curso); ?>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
