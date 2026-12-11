<?php
/** Apresenta o roteiro demonstrativo e libera o player conforme a matrícula. */
declare(strict_types=1);


require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

/*
  Captura o curso selecionado pela URL.
  Exemplo: aulas.php?curso_id=1
*/
$cursoId = filter_input(INPUT_GET, 'curso_id', FILTER_VALIDATE_INT);

/*
  Busca o curso selecionado.
  Sem seleção explícita, apresenta o primeiro curso ativo.
*/
$curso = null;

if ($cursoId) {
  $stmtCurso = $pdo->prepare('
    SELECT id, titulo, nivel, resumo, carga_horaria
    FROM cursos
    WHERE id = ? AND ativo = 1
    LIMIT 1
  ');
  $stmtCurso->execute([$cursoId]);
  $curso = $stmtCurso->fetch();
}

if (!isset($_GET['curso_id'])) {
  $stmtCurso = $pdo->query('
    SELECT id, titulo, nivel, resumo, carga_horaria
    FROM cursos
    WHERE ativo = 1
    ORDER BY ordem_exibicao ASC, titulo ASC
    LIMIT 1
  ');

  $curso = $stmtCurso->fetch();

  if ($curso) {
    $cursoId = (int) $curso['id'];
  }
}

/*
  Captura o ID do aluno logado.
*/
$clienteId = clienteIdLogado();

/*
  Verifica se o aluno está matriculado no curso.
*/
$alunoMatriculado = false;

if (usuarioLogado() && $clienteId && $curso) {
  $stmtMatricula = $pdo->prepare('
    SELECT id
    FROM matriculas
    WHERE cliente_id = ? AND curso_id = ?
    LIMIT 1
  ');

  $stmtMatricula->execute([
    $clienteId,
    (int) $curso['id']
  ]);

  $alunoMatriculado = (bool) $stmtMatricula->fetch();
}

/*
  Lista de aulas.
  Para colocar vídeos reais, crie a pasta:
  assets/videos/

  Depois coloque os vídeos:
  aula-01.mp4
  aula-02.mp4
  aula-03.mp4
*/
$aulas = [
  [
    'titulo' => 'Introdução ao curso',
    'descricao' => 'Conheça a proposta do curso e entenda como navegar pelo conteúdo.',
    'duracao' => '08min',
    'video' => './assets/videos/aula-01.mp4'
  ],
  [
    'titulo' => 'Primeiros passos na plataforma',
    'descricao' => 'Veja como acessar as aulas e acompanhar seu progresso.',
    'duracao' => '12min',
    'video' => './assets/videos/aula-02.mp4'
  ],
  [
    'titulo' => 'Conteúdo prático guiado',
    'descricao' => 'Acompanhe uma explicação prática com exemplos simples.',
    'duracao' => '18min',
    'video' => './assets/videos/aula-03.mp4'
  ],
  [
    'titulo' => 'Exercícios de fixação',
    'descricao' => 'Pratique o conteúdo estudado com atividades rápidas.',
    'duracao' => '15min',
    'video' => './assets/videos/aula-04.mp4'
  ],
  [
    'titulo' => 'Projeto final',
    'descricao' => 'Aplique o aprendizado em um projeto completo.',
    'duracao' => '25min',
    'video' => './assets/videos/aula-05.mp4'
  ],
];

/*
  Captura a aula selecionada pela URL.
  Exemplo: aulas.php?curso_id=1&aula=2
*/
$aulaNumero = filter_input(INPUT_GET, 'aula', FILTER_VALIDATE_INT);

if (!$aulaNumero || $aulaNumero < 1 || $aulaNumero > count($aulas)) {
  $aulaNumero = 1;
}

$aulaAtual = $aulas[$aulaNumero - 1];

/*
  Verifica se o vídeo da aula existe.
*/
$videoPath = $aulaAtual['video'];
$videoServidor = __DIR__ . '/' . ltrim($videoPath, './');
$videoExiste = is_file($videoServidor);

// A sequência é ilustrativa e não registra conclusão individual.
$aulaAnterior = $aulaNumero > 1 ? $aulaNumero - 1 : null;
$proximaAula = $aulaNumero < count($aulas) ? $aulaNumero + 1 : null;

/*
  Perguntas demonstrativas.
  Depois, se quiser, isso pode vir do banco de dados.
*/
$perguntas = [
  [
    'nome' => 'Aluno TROTIX',
    'pergunta' => 'Como faço para acessar os materiais de apoio da aula?',
    'data' => 'Hoje'
  ],
  [
    'nome' => 'Aluno TROTIX',
    'pergunta' => 'Posso assistir às aulas novamente depois de concluir?',
    'data' => 'Ontem'
  ],
];

renderHead('Aulas', 'Player de aulas da plataforma TROTIX.');
renderNavbar('cursos');
renderFlash();
?>

<!-- Conteúdo principal da página. -->
<main id="conteudo" class="aula-watch-page">

  <?php if (!$curso): ?>

    <section class="section-space">
      <div class="container">
        <div class="empty-state">
          <i class="simbolo" aria-hidden="true">▷</i>
          <h2>Curso indisponível</h2>
          <p class="text-secondary-custom mb-0">
            Consulte os cursos ativos no catálogo.
          </p>
        </div>
      </div>
    </section>

  <?php else: ?>

    <section class="aula-watch-section">
      <div class="container">

        <!-- Cabeçalho da aula -->
        <div class="aula-watch-header">
          <div>
            <div class="aula-breadcrumb">
              <a href="./area_aluno.php">Meus cursos</a>
              <i class="simbolo" aria-hidden="true">›</i>
              <span><?php echo e($curso['titulo']); ?></span>
            </div>

            <h1><?php echo e($curso['titulo']); ?></h1>

            <p>
              Aula <?php echo $aulaNumero; ?> - <?php echo e($aulaAtual['titulo']); ?>
            </p>
          </div>

          <div class="aula-header-actions">
            <a href="./area_aluno.php" class="btn btn-modern-outline btn-sm">
              Minha área
            </a>

            <a href="./produto.php" class="btn btn-modern btn-sm">
              Ver cursos
            </a>
          </div>
        </div>

        <!-- Layout principal: vídeo grande + playlist lateral -->
        <div class="aula-watch-grid">

          <!-- Coluna do vídeo -->
          <div class="aula-main-column">

            <div class="aula-video-card">
              <div class="aula-video-frame">
                <?php if ($alunoMatriculado && $videoExiste): ?>
                  <video controls playsinline preload="metadata" aria-label="<?= e($aulaAtual['titulo']) ?>">
                    <source src="video.php?curso_id=<?= (int) $curso['id'] ?>&amp;aula=<?= $aulaNumero ?>" type="video/mp4">
                    Seu navegador não suporta vídeo.
                  </video>
                <?php endif; ?>

                <?php if (!$alunoMatriculado): ?>

                  <div class="aula-video-overlay">
                    <div>
                      <i class="simbolo" aria-hidden="true">▣</i>
                      <h2>Aula bloqueada</h2>
                      <p>
                        Você precisa estar matriculado neste curso para assistir ao conteúdo.
                      </p>

                      <?php renderMatricula((int) $curso['id']); ?>
                    </div>
                  </div>

                <?php elseif (!$videoExiste): ?>

                  <div class="aula-video-overlay">
                    <div>
                      <i class="simbolo" aria-hidden="true">▷</i>
                      <h2>Vídeo ainda indisponível</h2>
                      <p>
                        O vídeo desta aula ainda não foi publicado.
                      </p>
                    </div>
                  </div>

                <?php endif; ?>
              </div>

              <div class="aula-video-info">
                <div>
                  <span>Aula selecionada</span>
                  <strong>
                    Aula <?php echo $aulaNumero; ?> - <?php echo e($aulaAtual['titulo']); ?>
                  </strong>
                </div>

                <div class="aula-video-actions">
                  <?php if ($aulaAnterior): ?>
                    <a href="./aulas.php?curso_id=<?php echo (int) $curso['id']; ?>&aula=<?php echo $aulaAnterior; ?>" class="btn btn-modern-outline btn-sm">
                      <i class="simbolo" aria-hidden="true">←</i>
                      Anterior
                    </a>
                  <?php endif; ?>

                  <?php if ($proximaAula): ?>
                    <a href="./aulas.php?curso_id=<?php echo (int) $curso['id']; ?>&aula=<?php echo $proximaAula; ?>" class="btn btn-modern btn-sm">
                      Próxima
                      <i class="simbolo" aria-hidden="true">→</i>
                    </a>
                  <?php else: ?>
                    <a href="./area_aluno.php" class="btn btn-modern btn-sm">
                      Voltar à minha área
                      <i class="simbolo" aria-hidden="true">✓</i>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Material de apoio -->
            <div class="aula-support-card">
              <div class="aula-support-header">
                <span class="eyebrow">Material de apoio</span>
                <h2>Arquivos e informações da aula</h2>
              </div>

              <div class="aula-support-content">
                <div class="aula-support-item">
                  <i class="simbolo" aria-hidden="true">▤</i>
                  <div>
                    <strong>Resumo da aula</strong>
                    <p>Baixe ou consulte o material complementar desta aula.</p>
                  </div>
                  <span>Indisponível</span>
                </div>

                <div class="aula-support-item">
                  <i class="simbolo" aria-hidden="true">▤</i>
                  <div>
                    <strong>Arquivos práticos</strong>
                    <p>Use estes arquivos para acompanhar o conteúdo apresentado.</p>
                  </div>
                  <span>Indisponível</span>
                </div>
              </div>
            </div>

            <!-- Perguntas -->
            <div class="aula-questions-card">
              <div class="aula-questions-header">
                <div>
                  <span class="eyebrow">Dúvidas da aula</span>
                  <h2>Perguntas de exemplo</h2>
                  <p>Exemplos de dúvidas sobre a plataforma.</p>
                </div>

                
              </div>

              <div class="aula-question-list">
                <?php if (!$perguntas): ?>

                  <div class="aula-question-empty">
                    <i class="simbolo" aria-hidden="true">…</i>
                    <p>Nenhuma pergunta foi feita nesta aula ainda.</p>
                  </div>

                <?php else: ?>

                  <?php foreach ($perguntas as $pergunta): ?>
                    <div class="aula-question-item">
                      <div class="aula-question-avatar">
                        <i class="simbolo" aria-hidden="true">◎</i>
                      </div>

                      <div>
                        <div class="aula-question-meta">
                          <strong><?php echo e($pergunta['nome']); ?></strong>
                          <span><?php echo e($pergunta['data']); ?></span>
                        </div>

                        <p><?php echo e($pergunta['pergunta']); ?></p>
                      </div>
                    </div>
                  <?php endforeach; ?>

                <?php endif; ?>
              </div>
            </div>

          </div>

          <!-- Playlist lateral -->
          <aside class="aula-playlist-column">

            <div class="aula-playlist-card">
              <div class="aula-playlist-header">
                <div>
                  <strong>Roteiro demonstrativo</strong>
                  <span><?php echo e($curso['nivel']); ?> • <?php echo (int) $curso['carga_horaria']; ?> horas</span>
                </div>

                <i class="simbolo" aria-hidden="true">☰</i>
              </div>

              <div class="aula-playlist-list">
                <?php foreach ($aulas as $index => $aula): ?>
                  <?php
                    $numero = $index + 1;
                    $ativa = $numero === $aulaNumero;
                  ?>

                  <a href="./aulas.php?curso_id=<?php echo (int) $curso['id']; ?>&aula=<?php echo $numero; ?>" class="aula-playlist-item <?php echo $ativa ? 'active' : ''; ?>">
                    <div class="aula-playlist-thumb">
                      <span aria-hidden="true">▷</span>
                    </div>

                    <div class="aula-playlist-text">
                      <strong>
                        Aula <?php echo $numero; ?> - <?php echo e($aula['titulo']); ?>
                      </strong>

                      <span><?php echo e($aula['duracao']); ?></span>
                    </div>

                    
                  </a>

                <?php endforeach; ?>
              </div>
            </div>
          </aside>

        </div>
      </div>
    </section>

  <?php endif; ?>

</main>

<?php renderFooterScripts(); ?>
