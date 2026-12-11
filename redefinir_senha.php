<?php
/** Recebe o link de uso único e apresenta a escolha de uma nova senha. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

// Retira o token da URL e associa a continuação ao navegador que abriu o e-mail.
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $_SESSION['recuperacao'] = is_string($token) && preg_match('/^[a-f0-9]{64}$/D', $token) ? $token : '';
    header('Location: redefinir_senha.php', true, 303);
    exit;
}
$tokenCsrf = gerarTokenCsrf();

renderHead('Redefinir senha', 'Redefina sua senha usando o e-mail cadastrado.');
renderNavbar('login');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo" class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Acesso à conta</span>
            <h1 class="fw-bold mt-3 mb-2">Redefinir senha</h1>
            <p class="text-secondary-custom mb-0">
              Escolha uma senha com pelo menos 8 caracteres e até 72 bytes.
            </p>
          </div>

          <!-- Formulário validado novamente no servidor. -->
          <form action="processa_redefinicao.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <input type="hidden" name="acao" value="confirmar">

            <div class="mb-3">
              <label for="senha" class="form-label">Nova senha</label>
              <div class="input-group password-group">
                <input type="password" class="form-control custom-input" id="senha" name="senha" autocomplete="new-password" minlength="8" required />
                <button type="button" class="btn btn-password-toggle" data-toggle-password="#senha" aria-label="Mostrar senha">
                  Mostrar
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label for="confirmar" class="form-label">Confirmar nova senha</label>
              <div class="input-group password-group">
                <input type="password" class="form-control custom-input" id="confirmar" name="confirmar" autocomplete="new-password" minlength="8" required />
                <button type="button" class="btn btn-password-toggle" data-toggle-password="#confirmar" aria-label="Mostrar senha">
                  Mostrar
                </button>
              </div>
            </div>

            <div class="d-grid gap-3">
              <button type="submit" class="btn btn-modern">Alterar senha</button>
              <a href="./login.php" class="btn btn-modern-outline">Voltar ao login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
