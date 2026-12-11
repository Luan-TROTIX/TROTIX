<?php
/** Entrega o vídeo da aula a alunos matriculados, inclusive em intervalos para navegação. */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
exigirLogin();

// IDs numéricos e um nome fixo por aula impedem que o cliente escolha um caminho.
$curso = filter_input(INPUT_GET, 'curso_id', FILTER_VALIDATE_INT);
$aula = filter_input(INPUT_GET, 'aula', FILTER_VALIDATE_INT);
$consulta = $pdo->prepare('SELECT 1 FROM matriculas m JOIN cursos c ON c.id = m.curso_id
    WHERE m.cliente_id = ? AND c.id = ? AND c.ativo = 1');
$consulta->execute([clienteIdLogado(), $curso]);
if (!$consulta->fetchColumn()) {
    http_response_code(403);
    exit;
}
if (!$aula || $aula < 1 || $aula > 5) {
    http_response_code(404);
    exit;
}
$arquivo = sprintf('%s/assets/videos/aula-%02d.mp4', __DIR__, $aula);
if (!is_readable($arquivo) || !is_file($arquivo)) {
    http_response_code(404);
    exit;
}
session_write_close();

// Atende o intervalo simples solicitado pelo player sem carregar o vídeo inteiro.
$tamanho = filesize($arquivo);
$inicio = 0;
$fim = $tamanho - 1;
header('Accept-Ranges: bytes');
header('Cache-Control: private, no-store');
header('Content-Type: video/mp4');
if (isset($_SERVER['HTTP_RANGE'])) {
    $valido = preg_match('/^bytes=(\d*)-(\d*)$/D', $_SERVER['HTTP_RANGE'], $faixa);
    if ($valido && ($faixa[1] !== '' || $faixa[2] !== '')) {
        $inicio = $faixa[1] === '' ? max(0, $tamanho - (int) $faixa[2]) : (int) $faixa[1];
        if ($faixa[1] !== '' && $faixa[2] !== '') {
            $fim = min($fim, (int) $faixa[2]);
        }
    } else {
        $inicio = $tamanho;
    }
    if ($inicio > $fim) {
        http_response_code(416);
        header("Content-Range: bytes */$tamanho");
        exit;
    }
    http_response_code(206);
    header("Content-Range: bytes $inicio-$fim/$tamanho");
}
$restante = $fim - $inicio + 1;
header('Content-Length: ' . $restante);
$fluxo = fopen($arquivo, 'rb');
fseek($fluxo, $inicio);
while ($restante > 0 && !feof($fluxo) && !connection_aborted()) {
    $parte = fread($fluxo, min($restante, 65536));
    if ($parte === false || $parte === '') {
        break;
    }
    echo $parte;
    $restante -= strlen($parte);
}
fclose($fluxo);
