<?php
/** Recebe o endereço da conta para solicitar o link de recuperação. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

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
              Informe o endereço da sua conta para receber um link válido por 30 minutos.
              <?php if (opcao('TROTIX_CAIXA_LOCAL') !== ''): ?>
                Nesta demonstração, abra a mensagem na caixa de teste privada do computador.
              <?php endif; ?>
            </p>
          </div>

          <!-- Formulário validado novamente no servidor. -->
          <form action="processa_redefinicao.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control custom-input" id="email" name="email" autocomplete="email" maxlength="150" required />
            </div>

            <div class="d-grid gap-3">
              <button type="submit" class="btn btn-modern">Enviar link de recuperação</button>
              <a href="./login.php" class="btn btn-modern-outline">Voltar ao login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
