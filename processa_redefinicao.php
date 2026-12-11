<?php
/** Emite e consome links de recuperação sem divulgar se o endereço possui conta. */
declare(strict_types=1);
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
exigirPostProtegido();

/** Entrega a mensagem pelo PHP ou pela caixa privada configurada para demonstrações locais. */
function entregarRecuperacao(string $email, string $link, string $caixa): bool
{
    $mensagem = "Abra o link em até 30 minutos.\r\n" . $link . "\r\n";
    if ($caixa === '') {
        return mail($email, 'TROTIX - Recuperar acesso', $mensagem, 'Content-Type: text/plain; charset=UTF-8');
    }

    // A pasta já deve existir com acesso restrito, fora do projeto e da raiz pública.
    $pasta = realpath($caixa);
    $raiz = realpath($_SERVER['DOCUMENT_ROOT']);
    if ($pasta === false || $raiz === false || !is_dir($pasta)) {
        return false;
    }
    foreach ([$raiz, __DIR__] as $publica) {
        $prefixo = rtrim($publica, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (strncasecmp($pasta . DIRECTORY_SEPARATOR, $prefixo, strlen($prefixo)) === 0) {
            return false;
        }
    }

    // O nome não contém dados da conta. O link só fica disponível no arquivo privado.
    $nome = date('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.eml';
    $conteudo = "To: $email\r\nSubject: TROTIX - Recuperar acesso\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n" . $mensagem;
    return file_put_contents($pasta . DIRECTORY_SEPARATOR . $nome, $conteudo, LOCK_EX) === strlen($conteudo);
}

if (campoPost('acao') === 'confirmar') {
    // O navegador precisa do segredo recebido por e-mail e de seu próprio token CSRF.
    $token = $_SESSION['recuperacao'] ?? '';
    $senha = campoPost('senha');
    if (!senhaNovaValida($senha) || $senha !== campoPost('confirmar')) {
        voltarComMensagem('redefinir_senha.php', 'warning', 'Confira as duas senhas e o limite informado.');
    }
    // Uma única operação bloqueia as linhas e consome o pedido junto com a troca.
    $consulta = $pdo->prepare(
        'UPDATE clientes c JOIN recuperacoes r ON r.cliente_id = c.id
         SET c.senha = ?, r.token_hash = NULL
         WHERE r.token_hash = ? AND r.expira_em > UTC_TIMESTAMP()
           AND r.assinatura = SHA2(CONCAT(c.senha, c.email), 256)'
    );
    $consulta->execute([password_hash($senha, PASSWORD_DEFAULT), hash('sha256', $token)]);
    unset($_SESSION['recuperacao']);
    if (!$consulta->rowCount()) {
        voltarComMensagem('esqueci_senha.php', 'warning', 'Link inválido ou expirado. Solicite outro.');
    }
    voltarComMensagem('login.php', 'success', 'Senha atualizada. Entre com a nova senha.');
}

$email = trim(campoPost('email'));
if (!emailValido($email)) {
    voltarComMensagem('esqueci_senha.php', 'warning', 'Informe um e-mail válido.');
}
$caixa = opcao('TROTIX_CAIXA_LOCAL');
$aviso = $caixa === ''
    ? 'Se houver uma conta para esse endereço, você receberá as instruções por e-mail.'
    : 'Se houver uma conta para esse endereço, as instruções ficarão na caixa de teste privada do computador.';
// A demonstração local não emite pedidos de recuperação para clientes da rede.
if ($caixa !== '' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true)) {
    voltarComMensagem('esqueci_senha.php', 'info', $aviso);
}
// Serializa pedidos da mesma conta. O intervalo mínimo também vale após o consumo.
$pdo->beginTransaction();
$consulta = $pdo->prepare('SELECT id, email, SHA2(CONCAT(senha, email), 256) AS assinatura FROM clientes WHERE email = ? FOR UPDATE');
$consulta->execute([$email]);
$conta = $consulta->fetch();
$token = null;
if ($conta) {
    $recente = $pdo->prepare('SELECT 1 FROM recuperacoes WHERE cliente_id = ? AND solicitado_em > UTC_TIMESTAMP() - INTERVAL 2 MINUTE');
    $recente->execute([$conta['id']]);
    if (!$recente->fetchColumn()) {
        $token = bin2hex(random_bytes(32));
        $gravar = $pdo->prepare('INSERT INTO recuperacoes (cliente_id, token_hash, assinatura, solicitado_em, expira_em)
            VALUES (?, ?, ?, UTC_TIMESTAMP(), UTC_TIMESTAMP() + INTERVAL 30 MINUTE)
            ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), assinatura = VALUES(assinatura),
                                    solicitado_em = VALUES(solicitado_em), expira_em = VALUES(expira_em)');
        $gravar->execute([$conta['id'], hash('sha256', $token), $conta['assinatura']]);
    }
}
$pdo->commit();

// A origem vem da configuração da instalação. Nunca se usa o Host da requisição.
if ($token !== null) {
    $link = rtrim(opcao('TROTIX_URL', 'http://localhost/trotix4'), '/') . '/redefinir_senha.php?token=' . $token;
    if (!entregarRecuperacao($conta['email'], $link, $caixa)) {
        error_log('TROTIX: transporte de e-mail indisponível na recuperação.');
    }
}
voltarComMensagem('esqueci_senha.php', 'info', $aviso);
