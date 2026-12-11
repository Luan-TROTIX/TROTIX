<?php
declare(strict_types=1);

/**
 * Proteção CSRF.
 */

require_once __DIR__ . '/config.php';

/** Gera um segredo aleatório por sessão e o reutiliza nos formulários. */
function gerarTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

/** Compara o segredo enviado com o da sessão em tempo constante. */
function validarTokenCsrf(mixed $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }

    return hash_equals((string) $_SESSION['csrf_token'], $token);
}
/** Rejeita alterações fora de um formulário válido antes de qualquer escrita. */
function exigirPostProtegido(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Use o formulário da página.');
    }
    if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Formulário expirado. Volte à página e tente novamente.');
    }
}
