<?php
/** Valida e grava cursos por solicitação de um administrador. */
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirAdmin();

// Valida o método e o token CSRF da sessão antes de processar os campos.
exigirPostProtegido();

$acao = campoPost('acao');
$id = filter_var(campoPost('id'), FILTER_VALIDATE_INT) ?: 0;
$titulo = trim(campoPost('titulo'));
$nivel = trim(campoPost('nivel'));
$carga = filter_var(campoPost('carga_horaria'), FILTER_VALIDATE_INT);
$ordem = filter_var(campoPost('ordem_exibicao'), FILTER_VALIDATE_INT);
$resumo = trim(campoPost('resumo'));
$ativo = campoPost('ativo') === '1' ? 1 : 0;

if ($titulo === '' || $nivel === '' || $carga < 1 || $carga > 500 || $ordem === false || $ordem < 0 || $ordem > 999 || $resumo === '') {
    definirFlash('danger', 'Preencha todos os campos obrigatórios do curso.');
    header('Location: ' . ($acao === 'editar' ? 'editar_curso.php?id=' . $id : 'admin.php'));
    exit;
}

if (mb_strlen($titulo) > 120 || mb_strlen($nivel) > 50 || mb_strlen($resumo) > 255) {
    definirFlash('danger', 'Algum campo excedeu o tamanho permitido.');
    header('Location: ' . ($acao === 'editar' ? 'editar_curso.php?id=' . $id : 'admin.php'));
    exit;
}

// A ação define uma consulta fixa; todos os valores do formulário são parâmetros.
if ($acao === 'criar') {
    $stmt = $pdo->prepare('INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$titulo, $nivel, $resumo, $carga, $ativo, $ordem]);
    definirFlash('success', 'Curso criado com sucesso.');
    header('Location: admin.php');
    exit;
}

if ($acao === 'editar' && $id > 0) {
    $stmt = $pdo->prepare('UPDATE cursos SET titulo = ?, nivel = ?, resumo = ?, carga_horaria = ?, ativo = ?, ordem_exibicao = ? WHERE id = ?');
    $stmt->execute([$titulo, $nivel, $resumo, $carga, $ativo, $ordem, $id]);
    if (!$stmt->rowCount()) {
        voltarComMensagem('admin.php', 'warning', 'Curso não encontrado.');
    }
    definirFlash('success', 'Curso atualizado com sucesso.');
    header('Location: admin.php');
    exit;
}

definirFlash('danger', 'Ação inválida.');
header('Location: admin.php');
exit;
