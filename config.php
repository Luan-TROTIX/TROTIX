<?php
declare(strict_types=1);

/**
 * Configurações globais do projeto.
 */

// O ambiente tem precedência sobre as opções privadas da instalação.
$arquivoLocal = __DIR__ . '/config.local.php';
$opcoesLocais = is_file($arquivoLocal) ? require $arquivoLocal : [];

/** Lê uma opção de implantação sem incluir segredos no repositório. */
function opcao(string $nome, string $padrao = ''): string
{
    global $opcoesLocais;
    $valor = getenv($nome);
    return $valor === false ? (string) ($opcoesLocais[$nome] ?? $padrao) : $valor;
}

// Respostas de erro públicas nunca incluem rastros, consultas ou dados enviados.
ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $erro): void {
    error_log('TROTIX: ' . get_class($erro) . ' em ' . basename($erro->getFile()) . ':' . $erro->getLine());
    http_response_code(500);
    echo 'Não foi possível concluir a operação. Consulte a configuração e o registro do servidor.';
});
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

// O cookie identifica apenas este aplicativo e o PHP rejeita IDs não inicializados.
ini_set('session.use_strict_mode', '1');
session_name('TROTIXSESSID');
$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

define('APP_NAME', 'TROTIX');
define('LOGIN_MAX_TENTATIVAS', 5);
define('LOGIN_BLOQUEIO_MINUTOS', 15);
?>
