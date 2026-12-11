/* Interações locais do TROTIX: navegação, visibilidade de senhas e avisos. */
'use strict';

// Sem JavaScript, os links continuam disponíveis em todas as larguras.
const botaoMenu = document.querySelector('#alternar-menu');
const linksMenu = document.querySelector('#links-menu');
const telaEstreita = window.matchMedia('(max-width: 767px)');

/** Sincroniza visibilidade e estado anunciado para tecnologias assistivas. */
function mostrarMenu(aberto) {
  linksMenu.hidden = !aberto;
  botaoMenu.setAttribute('aria-expanded', String(aberto));
}

/** Reconfigura a navegação quando muda o espaço disponível. */
function ajustarMenu() {
  botaoMenu.hidden = !telaEstreita.matches;
  mostrarMenu(!telaEstreita.matches);
}

if (botaoMenu && linksMenu) {
  ajustarMenu();
  telaEstreita.addEventListener('change', ajustarMenu);
  botaoMenu.addEventListener('click', () => mostrarMenu(linksMenu.hidden));
  document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape' && telaEstreita.matches && !linksMenu.hidden) {
      mostrarMenu(false);
      botaoMenu.focus();
    }
  });
}

// Cada botão altera somente o campo indicado pelo próprio formulário.
document.querySelectorAll('[data-toggle-password]').forEach((botao) => {
  const campo = document.querySelector(botao.dataset.togglePassword);
  if (!campo) return;
  botao.addEventListener('click', () => {
    const exibir = campo.type === 'password';
    campo.type = exibir ? 'text' : 'password';
    botao.textContent = exibir ? 'Ocultar' : 'Mostrar';
    botao.setAttribute('aria-label', exibir ? 'Ocultar senha' : 'Mostrar senha');
  });
});

// O aviso já foi consumido no servidor e pode ser dispensado no navegador.
document.querySelectorAll('[data-fechar-aviso]').forEach((botao) => {
  botao.addEventListener('click', () => botao.closest('[role="alert"]').remove());
});
