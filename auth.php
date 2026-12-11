<?php
declare(strict_types=1);

/**
 * Autenticação e autorização.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/helpers.php';

// Revalida a conta uma vez por requisição. A troca de senha revoga as sessões anteriores.
$usuarioDaSessao = null;
if (isset($_SESSION['cliente_id'])) {
    $consulta = $pdo->prepare('SELECT id, nome, email, papel, criado_em, senha FROM clientes WHERE id = ?');
    $consulta->execute([$_SESSION['cliente_id']]);
    $conta = $consulta->fetch();
    if ($conta && hash_equals(hash('sha256', $conta['senha']), $_SESSION['versao_senha'] ?? '')) {
        unset($conta['senha']);
        $usuarioDaSessao = $conta;
        $_SESSION['cliente_papel'] = $conta['papel'];
        $_SESSION['cliente_nome'] = $conta['nome'];
    } else {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}

/** Indica se a sessão corresponde a uma conta vigente. */
function usuarioLogado(): bool
{
    return isset($_SESSION['cliente_id']);
}

/** Retorna o identificador da conta autenticada. */
function clienteIdLogado(): int
{
    return (int) ($_SESSION['cliente_id'] ?? 0);
}

/** Consulta o papel vigente da conta. */
function papelUsuarioLogado(): string
{
    return (string) ($_SESSION['cliente_papel'] ?? 'aluno');
}

/** Verifica se a conta possui permissão administrativa. */
function usuarioEhAdmin(): bool
{
    return papelUsuarioLogado() === 'admin';
}

/** Encaminha visitantes para a autenticação. */
function exigirLogin(): void
{
    if (!usuarioLogado()) {
        voltarComMensagem('login.php', 'warning', 'Faça login para acessar essa área.');
    }
}

/** Restringe operações aos administradores autenticados. */
function exigirAdmin(): void
{
    exigirLogin();

    if (!usuarioEhAdmin()) {
        voltarComMensagem('area_aluno.php', 'warning', 'Acesso restrito ao administrador.');
    }
}

/** Reutiliza os dados da conta já consultados nesta requisição. */
function buscarUsuarioAtual(): ?array
{
    global $usuarioDaSessao;
    return $usuarioDaSessao;
}

/** Registra o resultado da autenticação por e-mail e IP. */
function registrarTentativaLogin(PDO $pdo, string $email, string $ip, bool $sucesso): void
{
    $stmt = $pdo->prepare('INSERT INTO login_tentativas (email, ip, sucesso) VALUES (?, ?, ?)');
    $stmt->execute([$email, $ip, $sucesso ? 1 : 0]);
}

/** Conta as falhas recentes do endereço dentro da janela configurada. */
function loginBloqueado(PDO $pdo, string $email): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS total
         FROM login_tentativas
         WHERE email = ?
           AND sucesso = 0
           AND criado_em >= (NOW() - INTERVAL ? MINUTE)'
    );
    $stmt->execute([$email, LOGIN_BLOQUEIO_MINUTOS]);
    $total = (int) ($stmt->fetch()['total'] ?? 0);

    return $total >= LOGIN_MAX_TENTATIVAS;
}
