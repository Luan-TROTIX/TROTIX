<?php
/** Exclui um curso após confirmação administrativa do impacto nas matrículas. */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';
exigirAdmin();
exigirPostProtegido();
$id = filter_var(campoPost('id'), FILTER_VALIDATE_INT);

// O bloqueio no curso impede novas matrículas entre a contagem e a exclusão.
$pdo->beginTransaction();
$curso = $pdo->prepare('SELECT id FROM cursos WHERE id = ? FOR UPDATE');
$curso->execute([$id]);
if (!$curso->fetchColumn()) {
    $pdo->rollBack();
    voltarComMensagem('admin.php', 'warning', 'Curso não encontrado.');
}
$total = $pdo->prepare('SELECT COUNT(*) FROM matriculas WHERE curso_id = ?');
$total->execute([$id]);
if ((int) $total->fetchColumn() !== filter_var(campoPost('matriculados'), FILTER_VALIDATE_INT)) {
    $pdo->rollBack();
    voltarComMensagem('admin.php', 'warning', 'O total de matrículas mudou. Confira antes de confirmar.');
}
$excluir = $pdo->prepare('DELETE FROM cursos WHERE id = ?');
$excluir->execute([$id]);
$pdo->commit();
voltarComMensagem('admin.php', 'success', 'Curso excluído.');
