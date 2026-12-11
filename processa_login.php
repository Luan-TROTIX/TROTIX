<?php
/** Autentica a conta e registra tentativas para limitar falhas repetidas. */
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

// Valida o método e o token CSRF da sessão antes de processar os campos.
exigirPostProtegido();

$email = trim(campoPost('email'));
$senha = campoPost('senha');
$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

if ($email === '' || $senha === '') {
    definirFlash('danger', 'Preencha e-mail e senha.');
    header('Location: login.php');
    exit;
}

if (!emailValido($email)) {
    definirFlash('danger', 'Informe um e-mail válido.');
    header('Location: login.php');
    exit;
}

if (loginBloqueado($pdo, $email)) {
    definirFlash('warning', 'Muitas tentativas de login. Aguarde alguns minutos e tente novamente.');
    header('Location: login.php');
    exit;
}

// Busca o hash para verificação e o papel inicial da sessão.
$stmt = $pdo->prepare('SELECT id, nome, email, senha, papel FROM clientes WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$cliente = $stmt->fetch();

if ($cliente && password_verify($senha, (string) $cliente['senha'])) {
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    $_SESSION['versao_senha'] = hash('sha256', $cliente['senha']);

    $_SESSION['cliente_id'] = (int) $cliente['id'];
    $_SESSION['cliente_nome'] = (string) $cliente['nome'];
    $_SESSION['cliente_email'] = (string) $cliente['email'];
    $_SESSION['cliente_papel'] = (string) $cliente['papel'];

    registrarTentativaLogin($pdo, $email, $ip, true);

    definirFlash('success', 'Login realizado com sucesso. Bem-vindo(a) de volta!');
    header('Location: area_aluno.php');
    exit;
}

registrarTentativaLogin($pdo, $email, $ip, false);
definirFlash('danger', 'E-mail ou senha inválidos.');
header('Location: login.php');
exit;
