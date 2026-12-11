<?php
/** Apresenta o cadastro de aluno com confirmação de senha e aceite dos termos. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

if (usuarioLogado()) {
    header('Location: area_aluno.php');
    exit;
}

$tokenCsrf = gerarTokenCsrf();

renderHead('Cadastro', 'Crie sua conta TROTIX.');
renderNavbar('cadastro');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo" class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-6">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Crie sua conta</span>
            <h1 class="fw-bold mt-3 mb-2">Cadastro</h1>
            <p class="text-secondary-custom mb-0">Comece agora sua experiência na TROTIX.</p>
          </div>

          <!-- Formulário validado novamente no servidor. -->
          <form action="processa_cadastro.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <div class="row g-3">
              <div class="col-12">
                <label for="nome" class="form-label">Nome completo</label>
                <input type="text" class="form-control custom-input" id="nome" name="nome" placeholder="Seu nome completo" autocomplete="name" minlength="3" maxlength="120" required />
              </div>

              <div class="col-12">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control custom-input" id="email" name="email" placeholder="seuemail@gmail.com" autocomplete="email" maxlength="150" required />
              </div>

              <div class="col-md-6">
                <label for="senha" class="form-label">Senha</label>
                <div class="input-group password-group">
                  <input type="password" class="form-control custom-input" id="senha" name="senha" placeholder="Pelo menos 8 caracteres" autocomplete="new-password" minlength="8" required />
                  <button type="button" class="btn btn-password-toggle" data-toggle-password="#senha" aria-label="Mostrar senha">
                    Mostrar
                  </button>
                </div>
              </div>

              <div class="col-md-6">
                <label for="confirmarSenha" class="form-label">Confirmar senha</label>
                <div class="input-group password-group">
                  <input type="password" class="form-control custom-input" id="confirmarSenha" name="confirmar_senha" placeholder="Repita a senha" autocomplete="new-password" minlength="8" required />
                  <button type="button" class="btn btn-password-toggle" data-toggle-password="#confirmarSenha" aria-label="Mostrar senha">
                    Mostrar
                  </button>
                </div>
              </div>

              <div class="col-12">
                <div class="form-check mt-1">
                  <input class="form-check-input" type="checkbox" id="termos" name="termos" value="1" required />
                  <label class="form-check-label" for="termos">Concordo com os termos de uso e política de privacidade.</label>
                </div>
              </div>
            </div>

            <div class="d-grid gap-3 mt-4">
              <button type="submit" class="btn btn-modern">Cadastrar</button>
              <a href="./login.php" class="btn btn-modern-outline">Já tenho conta</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
