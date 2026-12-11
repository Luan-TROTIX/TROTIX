<?php
/** Matricula a conta atual em um curso ativo e trata reenvios simultâneos. */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';
exigirLogin();
exigirPostProtegido();

// A própria inserção verifica o curso; a chave composta impede matrícula repetida.
$consulta = $pdo->prepare('INSERT INTO matriculas (cliente_id, curso_id)
    SELECT ?, id FROM cursos WHERE id = ? AND ativo = 1');
try {
    $consulta->execute([clienteIdLogado(), filter_var(campoPost('curso_id'), FILTER_VALIDATE_INT) ?: 0]);
} catch (PDOException $erro) {
    if (!chaveDuplicada($erro)) {
        throw $erro;
    }
    voltarComMensagem('area_aluno.php', 'info', 'Você já está matriculado neste curso.');
}
if (!$consulta->rowCount()) {
    voltarComMensagem('produto.php', 'warning', 'Curso indisponível.');
}
voltarComMensagem('area_aluno.php', 'success', 'Matrícula realizada com sucesso.');
