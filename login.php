<?php
/** Apresenta o formulário de acesso e os caminhos de cadastro e recuperação. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

if (usuarioLogado()) {
    header('Location: area_aluno.php');
    exit;
}

$tokenCsrf = gerarTokenCsrf();

renderHead('Entrar', 'Faça login na plataforma TROTIX.');
renderNavbar('login');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo" class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-5">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Acesse sua conta</span>
            <h1 class="fw-bold mt-3 mb-2">Entrar</h1>
            <p class="text-secondary-custom mb-0">Continue sua jornada na TROTIX.</p>
          </div>


          <!-- Formulário validado novamente no servidor. -->
          <form action="processa_login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control custom-input" id="email" name="email" placeholder="seuemail@gmail.com" autocomplete="email" maxlength="150" required />
            </div>

            <div class="mb-3">
              <label for="senha" class="form-label">Senha</label>
              <div class="input-group password-group">
                <input type="password" class="form-control custom-input" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required />
                <button type="button" class="btn btn-password-toggle" data-toggle-password="#senha" aria-label="Mostrar senha">
                  Mostrar
                </button>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
              <span class="small text-secondary-custom">Área protegida para alunos e administradores</span>
              <a href="./esqueci_senha.php" class="small-link">Esqueci minha senha</a>
            </div>

            <div class="d-grid gap-3">
              <button type="submit" class="btn btn-modern">Entrar</button>
              <a href="./cadastro.php" class="btn btn-modern-outline">Criar conta</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
