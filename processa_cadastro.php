<?php
/** Valida o cadastro e cria exclusivamente uma conta de aluno. */
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';

// Valida o método e o token CSRF da sessão antes de processar os campos.
exigirPostProtegido();

$nome = trim(campoPost('nome'));
$email = trim(campoPost('email'));
$senha = campoPost('senha');
$confirmarSenha = campoPost('confirmar_senha');
$termos = $_POST['termos'] ?? null;

if ($nome === '' || $email === '' || $senha === '' || $confirmarSenha === '') {
    definirFlash('danger', 'Preencha todos os campos.');
    header('Location: cadastro.php');
    exit;
}

if (mb_strlen($nome) < 3 || mb_strlen($nome) > 120) {
    definirFlash('danger', 'Informe um nome com pelo menos 3 caracteres.');
    header('Location: cadastro.php');
    exit;
}

if (!emailValido($email)) {
    definirFlash('danger', 'E-mail inválido.');
    header('Location: cadastro.php');
    exit;
}

if ($senha !== $confirmarSenha) {
    definirFlash('danger', 'As senhas não coincidem.');
    header('Location: cadastro.php');
    exit;
}

if (!senhaNovaValida($senha)) {
    definirFlash('danger', 'A senha deve ter pelo menos 8 caracteres e até 72 bytes.');
    header('Location: cadastro.php');
    exit;
}

if ($termos !== '1') {
    definirFlash('danger', 'Você precisa aceitar os termos para criar sua conta.');
    header('Location: cadastro.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1');
$stmt->execute([$email]);

if ($stmt->fetch()) {
    definirFlash('warning', 'Este e-mail já está cadastrado.');
    header('Location: cadastro.php');
    exit;
}

// A coluna única de e-mail também protege cadastros concorrentes.
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO clientes (nome, email, senha, papel) VALUES (?, ?, ?, ?)');
try {
    $stmt->execute([$nome, $email, $senhaHash, 'aluno']);
} catch (PDOException $erro) {
    if (!chaveDuplicada($erro)) {
        throw $erro;
    }
    voltarComMensagem('cadastro.php', 'warning', 'Este e-mail já está cadastrado.');
}

definirFlash('success', 'Cadastro realizado com sucesso. Agora faça login.');
header('Location: login.php');
exit;
