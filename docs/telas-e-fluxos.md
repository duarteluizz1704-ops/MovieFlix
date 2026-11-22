# Telas e Fluxos — MovieFlix

Este documento apresenta o mapa de telas do MovieFlix, explicando quais páginas fazem parte do sistema, quem pode acessá-las, suas funcionalidades e como elas se conectam.

O objetivo é demonstrar os caminhos que os usuários percorrem para utilizar as principais funcionalidades, desde o acesso inicial até a navegação pelo catálogo e o gerenciamento administrativo.

---

## 1. Mapa de telas

Cada tela do MovieFlix corresponde a uma página PHP responsável por apresentar determinada funcionalidade do sistema.

| Tela | Arquivo | Quem acessa | O que faz |
|---|---|---|---|
| Login | `login.php` | Visitantes | Permite acessar uma conta cadastrada utilizando e-mail e senha. Após a autenticação, direciona o usuário conforme seu tipo de conta. |
| Cadastro | `cadastro.php` | Visitantes | Permite criar uma conta informando nome, e-mail, telefone, data de nascimento, plano e senha. Novos cadastros recebem o tipo de usuário cliente. |
| Início | `index.php` | Usuários autenticados | Apresenta o MovieFlix, com banner, destaques, filmes mais alugados, categorias e avaliações. O menu permite acessar as demais páginas. |
| Catálogo | `produto.php` | Usuários | Apresenta os filmes, suas informações, preços, categorias e avaliações. Permite consultar as obras disponíveis. |
| Sobre | `sobre.php` | Todos | Apresenta informações sobre o MovieFlix, sua finalidade e a proposta do projeto. |
| Contato | `contato.php` | Todos | Apresenta informações de contato e um formulário para envio de mensagens. Os dados são armazenados na tabela `contato`. |
| Dashboard | `dashboard.php` | Administradores | Apresenta informações administrativas e indicadores relacionados ao sistema. |
| Gerenciamento de usuários | `usuarios.php` | Administradores | Permite listar, pesquisar, consultar, desativar e reativar usuários cadastrados. Também registra operações administrativas na auditoria. |
| Gerenciamento de filmes | `filmes.php` | Administradores, conforme permissões implementadas | Destinado ao gerenciamento das informações dos filmes cadastrados. |
| Perfil do usuário | `perfil.php` | Usuários autenticados | Permite consultar e atualizar informações pessoais, telefone, data de nascimento e endereço cadastrado. O e-mail é apresentado como informação não editável. |

---

## 2. Arquivos que fazem parte de várias telas

Além das páginas principais, o MovieFlix possui arquivos compartilhados que auxiliam no funcionamento e na organização do sistema.

| Arquivo | Função |
|---|---|
| `header.php` | Apresenta o cabeçalho e o menu de navegação. Mostra as opções de acesso conforme o usuário esteja logado ou não e conforme seu tipo de conta. |
| `footer.php` | Apresenta o rodapé do site, com informações e links de navegação. |
| `includes/config.php` | Configura a conexão com o banco de dados utilizando PDO e auxilia na configuração da sessão do usuário. |
| `assets/CSS/style.css` | Contém os estilos visuais utilizados nas páginas do MovieFlix. |
| `assets/JS/script.js` | Contém as funcionalidades JavaScript utilizadas nas páginas, como interações com formulários, menus e validações. |
| `assets/JS/usuarios.js` | Contém funcionalidades JavaScript específicas da página de gerenciamento de usuários. |
| `logout.php` | Encerra a sessão do usuário e realiza o redirecionamento após a saída do sistema. |

---

## 3. Arquivos que processam dados

Algumas páginas também são responsáveis por receber informações enviadas pelos formulários, validar os dados e realizar operações no banco de dados.

No MovieFlix, os formulários podem enviar os dados para a própria página ou para outro arquivo PHP responsável pelo processamento, conforme a implementação de cada funcionalidade.

| Arquivo | Método | Recebe | Faz |
|---|---|---|---|
| `cadastro.php` | POST | Nome, e-mail, telefone, data de nascimento, plano, senha e confirmação de senha. | Valida os campos, verifica se o e-mail já está cadastrado, protege a senha com `password_hash()` e registra o usuário na tabela `usuario`. |
| `login.php` | POST | E-mail e senha. | Busca o usuário, verifica a senha com `password_verify()` e inicia a sessão quando os dados estão corretos. |
| `logout.php` | GET | — | Encerra a sessão do usuário e redireciona para a página de acesso. |
| `contato.php` | POST | Nome, e-mail, assunto e mensagem. | Recebe e valida os dados enviados pelo formulário e registra a mensagem na tabela `contato`. |
| `usuarios.php` | POST | Dados e informações referentes às operações de gerenciamento de usuários. | Processa operações administrativas, como desativação e reativação de contas, valida as solicitações e registra as operações na auditoria. |
| `perfil.php` | POST | Nome, telefone, data de nascimento e informações de endereço. | Valida e atualiza os dados pessoais do usuário e cadastra, atualiza, associa ou remove o endereço vinculado à conta. |
| `filmes.php` | Conforme implementação | Informações relacionadas aos filmes. | Destinado ao processamento das operações de gerenciamento dos filmes. |

---

## 4. Fluxo de acesso ao sistema

O MovieFlix inicia pela tela de login. Caso o usuário ainda não possua uma conta, poderá acessar o cadastro.

Após a autenticação, o sistema verifica o tipo de usuário e direciona para a área correspondente.

### Fluxo geral

1. O usuário acessa o MovieFlix.
2. O sistema apresenta a tela de login.
3. O usuário informa seu e-mail e senha.
4. O sistema valida as credenciais.
5. Caso os dados estejam corretos, verifica o tipo de usuário.
6. O usuário é direcionado para a área correspondente.

### Fluxo de cadastro

1. O visitante acessa a tela de login.
2. Seleciona a opção de cadastro.
3. Preenche os dados solicitados.
4. O sistema valida as informações.
5. Verifica se o e-mail já está cadastrado.
6. Registra a nova conta como cliente.
7. O usuário poderá utilizar suas credenciais para acessar o sistema.
8. Após acessar a conta, poderá cadastrar seu endereço pela página de perfil.

---

## 5. Fluxo do cliente

O cliente utiliza as funcionalidades destinadas aos usuários comuns do MovieFlix.

### Principais caminhos

- Login → Início;
- Login → Catálogo;
- Início → Sobre;
- Início → Contato;
- Catálogo → Consulta de filmes;
- Menu de perfil → Perfil do usuário;
- Perfil → Consulta e atualização das informações pessoais;
- Perfil → Cadastro, atualização ou remoção de endereço;
- Logout → Encerramento da sessão.

O cliente não possui acesso às funcionalidades administrativas restritas.

---

## 6. Fluxo do administrador

O administrador possui acesso às funcionalidades administrativas do MovieFlix, incluindo o dashboard e o gerenciamento de usuários.

### Principais caminhos

- Login → Dashboard;
- Dashboard → Gerenciamento de usuários;
- Gerenciamento de usuários → Pesquisa;
- Gerenciamento de usuários → Desativação;
- Gerenciamento de usuários → Reativação;
- Operações administrativas → Registro na auditoria;
- Logout → Encerramento da sessão.

---

## 7. Controle de acesso

O MovieFlix possui controle de acesso baseado no tipo de usuário.

| Tipo de usuário | Permissões |
|---|---|
| Visitante | Acessar login, cadastro e páginas públicas disponíveis. |
| Cliente | Acessar as funcionalidades destinadas aos usuários autenticados, incluindo o perfil. |
| Administrador | Acessar o dashboard e funcionalidades administrativas autorizadas. |

O sistema verifica as permissões antes de permitir o acesso às áreas restritas.

Usuários clientes não podem acessar diretamente as funcionalidades administrativas.

Contas desativadas não podem realizar login.

---

## 8. Fluxo de gerenciamento de usuários

O gerenciamento de usuários é uma funcionalidade administrativa que permite consultar e controlar as contas cadastradas no MovieFlix.

### Consultar e pesquisar

1. O administrador realiza login.
2. Acessa o dashboard.
3. Abre a página de gerenciamento de usuários.
4. Visualiza a listagem.
5. Utiliza o campo de pesquisa para localizar usuários por nome ou e-mail.

### Desativar usuário

1. O administrador localiza a conta desejada.
2. Seleciona a opção de desativação.
3. O sistema apresenta uma confirmação.
4. Após a confirmação, a conta é desativada.
5. A operação é registrada na auditoria.

### Reativar usuário

1. O administrador localiza a conta desativada.
2. Seleciona a opção de ativação.
3. Confirma a operação.
4. O sistema reativa a conta.
5. A operação é registrada na auditoria.

O sistema impede que o administrador desative a própria conta por meio dessa funcionalidade.

---

### 9. Fluxo de gerenciamento de filmes

O gerenciamento de filmes permite que o administrador consulte, pesquise e controle a disponibilidade dos filmes cadastrados no MovieFlix.

#### Funcionalidades

- Listagem dos filmes cadastrados.
- Pesquisa de filmes.
- Limpeza da pesquisa.
- Ativação e desativação da disponibilidade dos filmes.
- Confirmação antes de realizar alterações na disponibilidade.
- Manutenção da posição de rolagem da página durante pesquisas e limpeza dos filtros.

#### Confirmação de disponibilidade

Ao ativar ou desativar um filme, o sistema apresenta uma confirmação ao administrador antes de executar a ação.

- **Desativar:** apresenta a mensagem "Deseja realmente desativar este filme?"
- **Ativar:** apresenta a mensagem "Deseja realmente ativar este filme?"

Caso o administrador confirme, a ação poderá prosseguir. Caso cancele, a operação será interrompida.

#### Pesquisa e navegação

Durante a pesquisa ou limpeza da pesquisa, o sistema salva temporariamente a posição atual da página utilizando `sessionStorage`.

Após o recarregamento, a posição de rolagem é restaurada, permitindo que o administrador continue visualizando a região da página em que estava, sem precisar voltar manualmente ao ponto anterior.

Essa funcionalidade melhora a navegação e a usabilidade durante o gerenciamento dos filmes.


## 10. Fluxo de perfil do usuário

A página de perfil permite que usuários autenticados consultem e atualizem suas informações pessoais e gerenciem seu endereço.

### Consultar informações

1. O usuário realiza login.
2. Acessa o menu de perfil.
3. Seleciona a opção Meu Perfil.
4. O sistema apresenta seus dados pessoais e endereço, caso exista.

### Atualizar informações pessoais

1. O usuário acessa a página de perfil.
2. Altera o nome, telefone ou data de nascimento.
3. Envia o formulário.
4. O sistema valida as informações.
5. Os dados são atualizados na tabela `usuario`.
6. O sistema apresenta uma mensagem de confirmação.

O e-mail é exibido na página de perfil, mas não pode ser alterado por esse formulário.

### Gerenciar endereço

1. O usuário acessa a seção Meu Endereço.
2. Preenche os campos do endereço ou altera os dados existentes.
3. Envia as alterações.
4. O sistema valida os campos preenchidos.
5. Verifica se o endereço já existe no banco de dados.
6. Caso exista, reutiliza o registro correspondente.
7. Caso não exista, cadastra um novo endereço.
8. O endereço é associado ao usuário.
9. O sistema apresenta uma mensagem de confirmação.

O usuário também pode remover o endereço vinculado à sua conta, quando desejar.

---

## 11. Fluxo de contato

A página de contato permite que visitantes e usuários enviem mensagens para a equipe responsável pelo MovieFlix.

### Fluxo

1. O usuário acessa a página Contato.
2. Preenche o formulário com seus dados.
3. Informa o assunto e a mensagem.
4. Envia o formulário.
5. O sistema valida os dados.
6. A mensagem é armazenada na tabela `contato`.
7. O sistema apresenta uma mensagem de confirmação, quando o envio é realizado corretamente.

---

## 12. Funcionalidades em desenvolvimento

Algumas funcionalidades fazem parte da estrutura planejada do MovieFlix, mas ainda não estão totalmente disponíveis.

| Funcionalidade | Descrição |
|---|---|
| Aluguel de filmes | Permitir realizar e consultar aluguéis. |
| Avaliações | Permitir registrar notas e comentários sobre filmes. |
| Cupons | Permitir utilizar cupons de desconto durante os aluguéis. |

---

## 13. Considerações finais

Este documento apresenta a estrutura de navegação do MovieFlix, identificando suas principais telas, arquivos responsáveis, permissões e fluxos de utilização.

A organização dos fluxos permite compreender como os usuários interagem com o sistema e como as funcionalidades estão conectadas.

Conforme novas funcionalidades forem implementadas, este documento poderá ser atualizado para refletir a estrutura completa do MovieFlix.