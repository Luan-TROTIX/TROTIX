<?php
declare(strict_types=1);

/**
 * Conexão PDO com tratamento seguro.
 */

require_once __DIR__ . '/config.php';

// O usuário de execução deve ter apenas permissões de leitura e escrita de dados.
$host = opcao('TROTIX_DB_HOST', '127.0.0.1');
$porta = opcao('TROTIX_DB_PORT', '3306');
$dbname = opcao('TROTIX_DB_NAME', 'trotix');
$user = opcao('TROTIX_DB_USER', 'trotix_app');
$pass = opcao('TROTIX_DB_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$porta};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_EMULATE_PREPARES => false,
            (defined('Pdo\\Mysql::ATTR_FOUND_ROWS') ? constant('Pdo\\Mysql::ATTR_FOUND_ROWS') : PDO::MYSQL_ATTR_FOUND_ROWS) => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log('Erro de conexão TROTIX: ' . $e->getCode());
    http_response_code(500);
    die('Erro interno ao conectar ao banco de dados. Verifique a configuração local.');
}
?>
