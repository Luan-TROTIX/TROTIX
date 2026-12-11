<?php
/** Apresenta os dados da conta e solicita a senha atual para alterá-los. */
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

exigirLogin();

$usuario = buscarUsuarioAtual();
$tokenCsrf = gerarTokenCsrf();

renderHead('Editar perfil', 'Atualize seus dados de acesso e perfil.');
renderNavbar('perfil');
renderFlash();
?>
<!-- Conteúdo principal da página. -->
<main id="conteudo" class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Conta</span>
            <h1 class="fw-bold mt-3 mb-2">Editar perfil</h1>
            <p class="text-secondary-custom mb-0">Atualize seus dados com segurança.</p>
          </div>

          <!-- Formulário validado novamente no servidor. -->
          <form action="processa_editar_perfil.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <div class="row g-3">
              <div class="col-12">
                <label for="nome" class="form-label">Nome completo</label>
                <input type="text" class="form-control custom-input" id="nome" name="nome" value="<?php echo e($usuario['nome'] ?? ''); ?>" minlength="3" maxlength="120" required />
              </div>

              <div class="col-12">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control custom-input" id="email" name="email" value="<?php echo e($usuario['email'] ?? ''); ?>" maxlength="150" required />
              </div>

              <div class="col-md-6">
                <label for="novaSenha" class="form-label">Nova senha</label>
                <div class="input-group password-group">
                  <input type="password" class="form-control custom-input" id="novaSenha" name="nova_senha" placeholder="Deixe em branco para manter" minlength="8" />
                  <button type="button" class="btn btn-password-toggle" data-toggle-password="#novaSenha" aria-label="Mostrar senha">
                    Mostrar
                  </button>
                </div>
              </div>

              <div class="col-md-6">
                <label for="confirmarSenha" class="form-label">Confirmar nova senha</label>
                <div class="input-group password-group">
                  <input type="password" class="form-control custom-input" id="confirmarSenha" name="confirmar_senha" placeholder="Repita a nova senha" minlength="8" />
                  <button type="button" class="btn btn-password-toggle" data-toggle-password="#confirmarSenha" aria-label="Mostrar senha">
                    Mostrar
                  </button>
                </div>
              </div>

              <div class="col-12">
                <label for="senhaAtual" class="form-label">Senha atual</label>
                <div class="input-group password-group">
                  <input type="password" class="form-control custom-input" id="senhaAtual" name="senha_atual" placeholder="Obrigatória para confirmar alterações" required />
                  <button type="button" class="btn btn-password-toggle" data-toggle-password="#senhaAtual" aria-label="Mostrar senha">
                    Mostrar
                  </button>
                </div>
              </div>
            </div>

            <div class="d-grid gap-3 mt-4">
              <button type="submit" class="btn btn-modern">Salvar alterações</button>
              <a href="./area_aluno.php" class="btn btn-modern-outline">Voltar</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>
