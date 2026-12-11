<?php
/** Compartilha campos, limites e proteção CSRF entre criação e edição de cursos. */
declare(strict_types=1);
require_once __DIR__ . '/layout.php';

/** Um curso existente preenche os campos; o formulário vazio cria um novo registro. */
function renderFormularioCurso(?array $curso = null): void
{
    $edicao = $curso !== null;
    ?>
<!-- Formulário validado novamente no servidor. -->
<form action="processa_curso.php" method="POST">
  <input type="hidden" name="csrf_token" value="<?php echo e(gerarTokenCsrf()); ?>">
  <input type="hidden" name="acao" value="<?= $edicao ? 'editar' : 'criar' ?>">
  <input type="hidden" name="id" value="<?= (int) ($curso['id'] ?? 0) ?>">

  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" class="form-control custom-input" id="titulo" name="titulo" value="<?php echo e($curso['titulo'] ?? ''); ?>" maxlength="120" required />
  </div>

  <div class="mb-3">
    <label for="nivel" class="form-label">Nível</label>
    <input type="text" class="form-control custom-input" id="nivel" name="nivel" value="<?php echo e($curso['nivel'] ?? ''); ?>" maxlength="50" required />
  </div>

  <div class="mb-3">
    <label for="carga" class="form-label">Carga horária</label>
    <input type="number" class="form-control custom-input" id="carga" name="carga_horaria" min="1" max="500" value="<?= $edicao ? (int) $curso['carga_horaria'] : '' ?>" required />
  </div>

  <div class="mb-3">
    <label for="ordem" class="form-label">Ordem de exibição</label>
    <input type="number" class="form-control custom-input" id="ordem" name="ordem_exibicao" min="0" max="999" value="<?php echo (int) ($curso['ordem_exibicao'] ?? 0); ?>" required />
  </div>

  <div class="mb-3">
    <label for="resumo" class="form-label">Resumo</label>
    <textarea class="form-control custom-input custom-textarea" id="resumo" name="resumo" rows="4" maxlength="255" required><?php echo e($curso['resumo'] ?? ''); ?></textarea>
  </div>

  <div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" <?php echo (int) ($curso['ativo'] ?? 1) === 1 ? 'checked' : ''; ?>>
    <label class="form-check-label" for="ativo">Curso ativo</label>
  </div>

  <div class="d-grid gap-3">
    <button type="submit" class="btn btn-modern"><?= $edicao ? 'Salvar alterações' : 'Salvar curso' ?></button>
    <?php if ($edicao): ?>
      <a href="./admin.php" class="btn btn-modern-outline">Voltar ao painel</a>
    <?php endif; ?>
  </div>
</form>
    <?php
}
