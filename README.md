# TROTIX

Plataforma de cursos de informática e tecnologia desenvolvida com PHP, MySQL e JavaScript puro. O visitante explora o catálogo, o aluno gerencia suas matrículas e o administrador organiza a oferta de cursos. O projeto demonstra o ciclo completo de uma aplicação web, do formulário HTML à autorização, à consulta parametrizada e à persistência dos dados.

## O que experimentar

- **Catálogo público.** A página inicial destaca três cursos. O catálogo completo mostra os cursos ativos, sua carga horária e as ações disponíveis para cada perfil.
- **Conta do aluno.** Cadastro, login, edição de perfil com confirmação da senha atual, recuperação por e-mail e encerramento de sessão.
- **Matrículas e aulas.** Cada conta pode se matricular uma vez por curso. A área do aluno reúne todo o histórico, identifica cursos inativos e abre diretamente o roteiro de aulas.
- **Administração.** Indicadores de usuários, cursos e matrículas. Criação e edição de cursos, ordenação do catálogo, desativação e exclusão com confirmação da quantidade de matrículas afetadas.

O roteiro de cinco aulas é demonstrativo e compartilhado entre cursos. Os materiais complementares ainda estão indisponíveis. O repositório não distribui videoaulas nem atribui conclusões ao aluno. Para experimentar o player com conteúdo próprio, use os nomes `assets/videos/aula-01.mp4` a `aula-05.mp4`. O Apache bloqueia o acesso direto aos MP4 e o PHP entrega a mídia ao aluno matriculado, com suporte a requisições parciais.

## Capturas de tela

Página inicial em um ambiente local com dados fictícios.

![Página inicial do TROTIX com navegação, contadores e temas dos cursos](docs/inicio.jpg)

[Ver o catálogo em uma tela de 390 pixels](docs/catalogo-celular.jpg)

## Tecnologias e requisitos

HTML5 semântico, CSS3 com Grid e Flexbox, JavaScript nativo, PHP com PDO e banco relacional compatível com MySQL. Todos os recursos de interface são locais. A aplicação funciona sem instalação de pacotes ou etapa de compilação.

- Apache 2.4 com leitura de `.htaccess` habilitada no diretório do projeto.
- PHP 8.1 ou superior, com `pdo_mysql`, `mbstring` e sessões habilitados.
- MySQL ou MariaDB com tabelas InnoDB, chaves estrangeiras e `utf8mb4`.
- Para recuperação, uma caixa privada de demonstração local ou um transporte de e-mail configurado no PHP.

## Instalação no XAMPP

1. Coloque o projeto em `C:\xampp\htdocs\trotix4`. Inicie Apache e MySQL pelo painel do XAMPP.
2. Para uma **instalação nova com administrador**, siga os comandos em **Primeiro administrador** abaixo. O [banco.sql](banco.sql) cria a base `trotix`, as cinco tabelas, seis cursos iniciais e a conta administrativa configurada. A importação simples pelo phpMyAdmin, sem parâmetros, instala somente o esquema e o catálogo.
3. Para uma **instalação anterior**, faça backup, selecione a base correta no phpMyAdmin e importe apenas [migracao_recuperacao.sql](migracao_recuperacao.sql). Esse script adiciona a tabela de recuperação. A aplicação jamais executa migrações ao receber uma visita.
4. Em **Contas de usuário** no phpMyAdmin, crie um usuário exclusivo para a aplicação, com host local e senha definida por você. Conceda apenas `SELECT`, `INSERT`, `UPDATE` e `DELETE` na base do projeto. Reserve a conta de instalação para a administração do banco.
5. Copie [config.exemplo.php](config.exemplo.php) para `config.local.php`. Preencha host, porta, base, usuário e senha correspondentes. Ajuste `TROTIX_URL` para o endereço pelo qual o destinatário abrirá o sistema. Em uso externo, utilize HTTPS. O arquivo local é ignorado pelo Git. Variáveis de ambiente com os mesmos nomes têm precedência.
6. Abra [TROTIX no XAMPP](http://localhost/trotix4/). Cadastre uma conta, entre, escolha **Matricular** e depois **Minha área → Acessar aulas**.

### Primeiro administrador

Para instalar a base já com um administrador, abra o **PowerShell** e execute:

```powershell
# Gera uma senha aleatória exclusiva e o hash bcrypt compatível com o login do TROTIX.
C:\xampp\php\php.exe -r '$s = bin2hex(random_bytes(12)); echo $s, PHP_EOL, password_hash($s, PASSWORD_BCRYPT), PHP_EOL;'
```

A primeira linha é a **senha de login**. Guarde-a no seu gerenciador de senhas. A segunda linha é o **hash** que será usado na instalação. Abra o cliente do banco com uma conta que tenha permissão para criar a base:

```powershell
# O cliente solicitará a senha da conta de instalação do MySQL.
C:\xampp\mysql\bin\mysql.exe -u root -p
```

No prompt do MySQL, substitua o e-mail de exemplo pelo seu e o marcador pelo hash completo da segunda linha. Execute na mesma conexão:

```sql
-- Parâmetros válidos somente para esta instalação.
SET @admin_email = 'seu-email@exemplo.com';
SET @admin_hash = 'COLE_AQUI_O_HASH_BCRYPT';
SOURCE C:/xampp/htdocs/trotix4/banco.sql

-- Confere o e-mail criado sem exibir o hash.
SELECT email FROM trotix.clientes WHERE papel = 'admin';
```

Entre pela [página de login](http://localhost/trotix4/login.php) com esse e-mail e a senha da primeira linha. O menu **Administração** abrirá o painel. O instalador preserva qualquer administrador existente e qualquer conta já cadastrada com o e-mail informado.

**Para uma base já em uso**, você também pode cadastrar sua conta pela interface e confirmar o login. No phpMyAdmin, com a conta de instalação, localize esse e-mail em `clientes` e altere apenas o campo `papel` para `admin`. Os cadastros públicos continuam criando contas de aluno.

### Recuperação de conta

**Demonstração no computador.** Em `config.local.php`, a opção `TROTIX_CAIXA_LOCAL` aceita o caminho absoluto de uma pasta privada existente fora do projeto e do `htdocs`. Conceda acesso apenas à conta responsável pela demonstração e ao usuário do Apache. Acesse o TROTIX pelo localhost, solicite a recuperação e abra o arquivo `.eml` mais recente nessa pasta com um editor de texto. Copie o link para o navegador. A mensagem fica no computador e contém um segredo temporário. Mantenha essa pasta fora do Git e descarte as mensagens de teste após o uso.

**Entrega por e-mail.** Deixe `TROTIX_CAIXA_LOCAL` vazio. No Windows, configure no `php.ini` do Apache um transporte compatível com `mail()`. Para um relay SMTP aceito pelo ambiente, ajuste `SMTP`, `smtp_port` e `sendmail_from`. Se o provedor exigir autenticação ou TLS, configure o agente de envio local correspondente e reinicie o Apache.

Use **Entrar → Esqueci minha senha**. A resposta pública é a mesma para endereços existentes e desconhecidos. O link expira em 30 minutos, só pode ser consumido uma vez e pode ser solicitado novamente após dois minutos por conta. A troca revoga as sessões anteriores. Caso o e-mail não chegue, confira o transporte, a caixa de destino e o registro de erros do servidor.

## Organização do código

| Arquivos | Responsabilidade |
|---|---|
| `index.php`, `sobre.php`, `produto.php`, `404.php` | Páginas públicas, catálogo e tela de recurso indisponível. |
| `cadastro.php`, `login.php`, `esqueci_senha.php`, `redefinir_senha.php` | Formulários de acesso e recuperação. |
| `area_aluno.php`, `editar_perfil.php`, `aulas.php`, `video.php` | Histórico de matrículas, perfil, roteiro e entrega de mídia. |
| `admin.php`, `editar_curso.php`, `formulario_curso.php` | Painel, edição e campos compartilhados de curso. |
| `processa_*.php`, `matricular.php`, `excluir_curso.php`, `logout.php` | Validação e processamento das ações. |
| `config.php`, `config.exemplo.php`, `conexao.php` | Configuração, sessão e conexão PDO. |
| `auth.php`, `csrf.php`, `helpers.php` | Permissões, validação de formulários e funções reutilizáveis. |
| `layout.php`, `style.css`, `script.js`, `images/` | Cabeçalho, navegação, rodapé, componentes responsivos e marca. |
| `banco.sql`, `migracao_recuperacao.sql`, `.htaccess` | Instalação, migração e regras de acesso do Apache. |

## Decisões técnicas

- **Integridade.** A tabela `matriculas` relaciona `clientes` e `cursos` com uma chave única por par. Desativar um curso conserva os vínculos. Excluir remove as matrículas relacionadas. O painel reconfere a contagem antes de efetivar a exclusão.
- **Identidade e permissões.** O PHP verifica o hash da senha no login, renova o ID de sessão e consulta a conta atual a cada requisição autenticada. A tabela `login_tentativas` permite limitar falhas por endereço de e-mail.
- **Recuperação.** A tabela `recuperacoes` guarda o hash do token, sua validade e um vínculo à credencial da conta. O banco consome o token junto com a alteração da senha.
- **Entrada e saída.** Consultas com dados externos usam parâmetros PDO. Operações que alteram dados exigem POST e CSRF. O escape de texto ocorre na renderização HTML.
- **Interface.** O servidor entrega links utilizáveis mesmo sem JavaScript. O script local controla o menu móvel, os avisos e a visibilidade das senhas. Há atalho para o conteúdo, foco visível e suporte à preferência de movimento reduzido.

## Verificações de entrega

A integração foi exercitada em uma instalação isolada de Apache 2.4, PHP 8.5 e MariaDB 10.11 do XAMPP. O cadastro simultâneo de uma mesma conta gerou um único registro. Os testes cobriram login, perfil, matrículas, desativação e exclusão de cursos, autorização administrativa, rejeição de operações sem CSRF e encerramento da sessão.

Na recuperação, foram verificados a captura SMTP de teste, a validade do link, a rejeição de reutilização, o intervalo entre pedidos e a revogação de sessões. A caixa privada de demonstração também foi testada de ponta a ponta, da gravação do arquivo .eml à troca da senha. A migração foi aplicada sobre uma base de teste com conta e matrícula pré-existentes. As telas públicas, o perfil, a área do aluno, o player e as telas administrativas foram verificadas em Chrome com larguras internas de 320, 390, 768 e 1440 pixels, incluindo o menu móvel e o controle de visibilidade de senha.

## Evoluções futuras

Modelar aulas e materiais por curso, registrar progresso individual por matrícula e disponibilizar legendas para os vídeos efetivamente publicados. Para catálogos maiores, medir novamente as consultas com dados representativos antes de introduzir paginação ou novos índices.

## Desenvolvimento

Projeto de portfólio pessoal voltado à primeira oportunidade em desenvolvimento Web Full Stack. A implementação evidencia modelagem relacional, formulários acessíveis, autorização por perfil e integração entre interface e banco de dados.
