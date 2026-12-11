<?php
/** Confirma a senha atual e atualiza os dados da própria conta. */
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirLogin();

// Valida o método e o token CSRF da sessão antes de processar os campos.
exigirPostProtegido();

$nome = trim(campoPost('nome'));
$email = trim(campoPost('email'));
$senhaAtual = campoPost('senha_atual');
$novaSenha = campoPost('nova_senha');
$confirmarSenha = campoPost('confirmar_senha');

if ($nome === '' || $email === '' || $senhaAtual === '') {
    definirFlash('danger', 'Preencha nome, e-mail e senha atual.');
    header('Location: editar_perfil.php');
    exit;
}

if (mb_strlen($nome) < 3 || mb_strlen($nome) > 120) {
    definirFlash('danger', 'Informe um nome válido.');
    header('Location: editar_perfil.php');
    exit;
}

if (!emailValido($email)) {
    definirFlash('danger', 'Informe um e-mail válido.');
    header('Location: editar_perfil.php');
    exit;
}

// Confirma o hash da própria conta antes de alterar e-mail ou senha.
$stmt = $pdo->prepare('SELECT id, senha FROM clientes WHERE id = ? LIMIT 1');
$stmt->execute([clienteIdLogado()]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($senhaAtual, (string) $usuario['senha'])) {
    definirFlash('danger', 'Senha atual incorreta.');
    header('Location: editar_perfil.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM clientes WHERE email = ? AND id <> ? LIMIT 1');
$stmt->execute([$email, clienteIdLogado()]);
if ($stmt->fetch()) {
    definirFlash('warning', 'Este e-mail já está em uso por outra conta.');
    header('Location: editar_perfil.php');
    exit;
}

// A condição sobre o hash evita sobrescrever uma troca de senha concorrente.
try {
    if ($novaSenha !== '' || $confirmarSenha !== '') {
        if ($novaSenha !== $confirmarSenha) {
            definirFlash('danger', 'A confirmação da nova senha não confere.');
            header('Location: editar_perfil.php');
            exit;
        }

        if (!senhaNovaValida($novaSenha)) {
            definirFlash('danger', 'A nova senha deve ter pelo menos 8 caracteres e até 72 bytes.');
            header('Location: editar_perfil.php');
            exit;
        }

        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE clientes SET nome = ?, email = ?, senha = ? WHERE id = ? AND senha = ?');
        $stmt->execute([$nome, $email, $senhaHash, clienteIdLogado(), $usuario['senha']]);
    } else {
        $stmt = $pdo->prepare('UPDATE clientes SET nome = ?, email = ? WHERE id = ? AND senha = ?');
        $stmt->execute([$nome, $email, clienteIdLogado(), $usuario['senha']]);
    }
} catch (PDOException $erro) {
    if (!chaveDuplicada($erro)) {
        throw $erro;
    }
    voltarComMensagem('editar_perfil.php', 'warning', 'Este e-mail já está em uso.');
}
if (!$stmt->rowCount()) {
    voltarComMensagem('login.php', 'warning', 'A conta mudou durante a edição. Entre novamente.');
}
if (isset($senhaHash)) {
    $_SESSION['versao_senha'] = hash('sha256', $senhaHash);
    session_regenerate_id(true);
}
$_SESSION['cliente_nome'] = $nome;
$_SESSION['cliente_email'] = $email;

definirFlash('success', 'Perfil atualizado com sucesso.');
header('Location: editar_perfil.php');
exit;
