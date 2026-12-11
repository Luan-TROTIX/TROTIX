<?php
/** Modelo de opções locais. Copie para config.local.php e preencha no XAMPP. */
return [
    // Use uma conta exclusiva, com permissões apenas sobre a base do aplicativo.
    'TROTIX_DB_HOST' => '127.0.0.1',
    'TROTIX_DB_PORT' => '3306',
    'TROTIX_DB_NAME' => 'trotix',
    'TROTIX_DB_USER' => 'trotix_app',
    'TROTIX_DB_PASSWORD' => '',
    // Origem confiável dos links enviados pelo transporte de e-mail do PHP.
    'TROTIX_URL' => 'http://localhost/trotix4',
    // Para demonstração, informe uma pasta privada fora do htdocs. Vazio usa mail().
    'TROTIX_CAIXA_LOCAL' => '',
];
