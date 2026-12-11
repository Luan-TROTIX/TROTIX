<?php
declare(strict_types=1);

/**
 * Funções utilitárias.
 */

require_once __DIR__ . '/config.php';

/** Escapa texto e atributos HTML antes da exibição. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Guarda uma mensagem para a próxima página. */
function definirFlash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem,
    ];
}

/** Consome a mensagem pendente da sessão. */
function flashMensagem(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/** Seleciona a classe visual correspondente ao tipo de aviso. */
function classeMensagem(string $tipo): string
{
    return match ($tipo) {
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger' => 'alert-danger',
        default => 'alert-info',
    };
}
/** Obtém um campo textual, rejeitando estruturas inesperadas na requisição. */
function campoPost(string $nome): string
{
    $valor = $_POST[$nome] ?? '';
    return is_string($valor) ? $valor : '';
}

/** Valida o limite da coluna e a sintaxe do endereço. */
function emailValido(string $email): bool
{
    return strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Respeita o limite em bytes do bcrypt e permite frases de senha. */
function senhaNovaValida(string $senha): bool
{
    return mb_strlen($senha) >= 8 && strlen($senha) <= 72 && !str_contains($senha, "\0");
}

/** Finaliza o POST com mensagem de uso único e redirecionamento interno. */
function voltarComMensagem(string $pagina, string $tipo, string $mensagem): never
{
    definirFlash($tipo, $mensagem);
    header('Location: ' . $pagina, true, 303);
    exit;
}

/** Identifica exclusivamente a violação de chave única no MySQL. */
function chaveDuplicada(PDOException $erro): bool
{
    return (int) ($erro->errorInfo[1] ?? 0) === 1062;
}
