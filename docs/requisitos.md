# Requisitos — MovieFlix

## 1. Requisitos funcionais (RF) — o que o sistema faz

Os requisitos funcionais descrevem as funcionalidades que o MovieFlix deve oferecer, incluindo aquelas já implementadas e aquelas previstas para as próximas etapas de desenvolvimento.

1. O sistema permite que novos usuários se cadastrem informando nome, e-mail, telefone, data de nascimento, senha e confirmação de senha.
2. O sistema permite que usuários cadastrados realizem login utilizando e-mail e senha.
3. O sistema permite que usuários consultem o catálogo de filmes e visualizem informações como título, gênero, ano de lançamento, classificação indicativa, sinopse, duração e preço do aluguel, conforme os dados cadastrados.
4. O sistema permite que usuários pesquisem filmes no catálogo.
5. O sistema permite que clientes realizem aluguéis de filmes disponíveis no catálogo. *(Previsto)*
6. O sistema permite que clientes avaliem filmes com notas de 1 a 5 estrelas e comentários. *(Previsto)*
7. O sistema permite que administradores acessem um painel administrativo para acompanhar informações e estatísticas relacionadas ao gerenciamento do MovieFlix.
8. O sistema permite que visitantes e usuários enviem mensagens por meio do formulário de contato, incluindo dúvidas, críticas, elogios e relatos de problemas.
9. O sistema permite que usuários visualizem seus perfis, consultem e atualizem suas informações pessoais.
10. O sistema permite que usuários adicionem, consultem e atualizem seus endereços por meio do perfil.
11. O sistema permite que usuários consultem suas atividades e informações relacionadas à conta, conforme funcionalidades disponíveis.
12. O sistema permite que administradores consultem, pesquisem e gerenciem os usuários cadastrados.
13. O sistema permite que administradores ativem e desativem contas de usuários.
14. O sistema permite que administradores reativem contas anteriormente desativadas.
15. O sistema registra operações administrativas relacionadas ao gerenciamento e à alteração do status dos usuários.
16. O sistema permite que administradores cadastrem novos filmes.
17. O sistema permite que administradores editem as informações dos filmes cadastrados.
18. O sistema permite que administradores pesquisem filmes cadastrados.
19. O sistema permite que administradores ativem e desativem a disponibilidade dos filmes.
20. O sistema solicita confirmação antes de realizar alterações na disponibilidade dos filmes.
21. O sistema permite que administradores consultem os filmes cadastrados e suas informações de disponibilidade.
22. O sistema permite que clientes consultem e utilizem cupons de desconto disponíveis durante os aluguéis. *(Previsto)*

---

## 2. Requisitos não funcionais (RNF) — qualidades do sistema

1. O sistema deve armazenar as senhas dos usuários utilizando funções de hash, como `password_hash()`, evitando o armazenamento de senhas em texto puro.
2. O sistema deve apresentar uma interface organizada, intuitiva e simples, facilitando a navegação e a utilização de suas funcionalidades.
3. O sistema deve utilizar PHP para o desenvolvimento back-end e um banco de dados relacional MariaDB/MySQL para armazenar as informações.
4. O sistema deve utilizar consultas preparadas com PDO para realizar operações no banco de dados.
5. O sistema deve validar os dados enviados pelos usuários antes de realizar operações de cadastro, login e outras funcionalidades.
6. O sistema deve restringir o acesso às funcionalidades administrativas aos usuários autenticados com permissão de administrador.
7. O sistema deve utilizar HTML5, CSS3 e JavaScript para o desenvolvimento da interface e funcionalidades front-end.
8. O sistema deve ser executado em ambiente de desenvolvimento local utilizando XAMPP.
9. O sistema deve manter a organização dos arquivos e códigos em diretórios específicos, facilitando a manutenção e o desenvolvimento.
10. O sistema deve utilizar recursos de navegação que facilitem a utilização das páginas, incluindo a manutenção da posição de rolagem em pesquisas e operações de gerenciamento, quando aplicável.
11. O sistema deve apresentar mensagens de confirmação ou aviso ao usuário durante operações que alterem informações ou estados de registros.
12. O sistema deve utilizar mecanismos de controle de acesso para impedir que usuários não autorizados acessem informações ou funcionalidades restritas.

---

## 3. Regras de negócio (RN) — regras que o sistema deve respeitar

1. Todo usuário cadastrado deve possuir um tipo de conta: administrador (`admin`) ou cliente (`cliente`). Novos cadastros devem receber automaticamente o tipo `cliente`.
2. Somente usuários autenticados com o tipo administrador podem acessar o painel e as funcionalidades administrativas.
3. Clientes só podem realizar aluguéis de filmes disponíveis no catálogo.
4. Cada usuário pode realizar apenas uma avaliação por filme.
5. A nota de uma avaliação deve estar entre 1 e 5 estrelas.
6. Cada aluguel deve estar associado a um usuário e a um filme.
7. Os aluguéis devem possuir uma data de realização e, quando aplicável, uma data de expiração.
8. Usuários com contas desativadas não podem realizar login.
9. Administradores podem ativar e desativar contas de clientes.
10. Um administrador não pode desativar a própria conta por meio do gerenciamento de usuários.
11. As operações de ativação e desativação de usuários devem ser registradas na tabela de auditoria, identificando o administrador responsável, o usuário afetado e a operação realizada.
12. O e-mail de cadastro deve ser único, não sendo permitido cadastrar mais de uma conta com o mesmo endereço.
13. Os usuários podem manter seus dados de perfil atualizados, respeitando as validações do sistema.
14. O endereço de um usuário é opcional e pode ser cadastrado ou atualizado posteriormente por meio do perfil.
15. Os filmes cadastrados devem possuir as informações obrigatórias definidas pelo sistema.
16. Filmes desativados não devem ser disponibilizados para novos aluguéis.
17. Administradores podem alterar a disponibilidade dos filmes cadastrados.
18. O sistema deve solicitar confirmação antes de ativar ou desativar a disponibilidade de um filme.
19. A pesquisa de filmes deve retornar resultados compatíveis com os critérios informados pelo administrador.
20. Durante a pesquisa ou limpeza da pesquisa de filmes, o sistema deve preservar a posição de rolagem da página, quando aplicável.
21. Cada cupom deve possuir um código único.
22. Os cupons devem respeitar suas datas de validade, limite de utilização e status de ativação.
23. Um cupom só pode ser utilizado quando estiver ativo e dentro das condições de validade definidas.
24. Os registros de aluguel devem manter a associação com o usuário e o filme correspondente.
25. Os registros de avaliação devem manter a associação com o usuário e o filme avaliado.
26. As operações administrativas devem respeitar as permissões de acesso definidas para cada tipo de usuário.

---

## 4. Histórias de usuário

### 4.1. Cadastro de usuários (visitante)

**História de usuário:**

Quero criar uma conta no MovieFlix para ter acesso ao catálogo, realizar aluguéis e avaliar filmes.

**Critérios de aceitação:**

- O sistema solicita nome, e-mail, telefone, data de nascimento, senha e confirmação de senha.
- O preenchimento dos campos obrigatórios deve ser validado.
- O sistema impede o cadastro de um e-mail que já esteja registrado.
- As senhas devem ser iguais para a conclusão do cadastro.
- A senha deve ser armazenada em formato de hash.
- Após o cadastro bem-sucedido, o usuário deve ser direcionado para a página de login.
- A conta criada deve receber o tipo `cliente` automaticamente.
- A conta deve ser criada com o status ativo por padrão.
- O cadastro não deve exigir endereço, pois ele pode ser adicionado posteriormente no perfil.

### 4.2. Login de usuários

**História de usuário:**

Quero entrar na minha conta do MovieFlix utilizando meu e-mail e senha para acessar as funcionalidades disponíveis para meu perfil.

**Critérios de aceitação:**

- O sistema solicita e-mail e senha.
- O sistema verifica se as credenciais informadas são válidas.
- O sistema permite o acesso quando as credenciais estão corretas e a conta está ativa.
- O sistema impede o acesso quando as credenciais estão incorretas.
- O sistema impede o login de usuários com contas desativadas.
- Após a autenticação, o usuário deve ser direcionado para a área correspondente ao seu perfil.

### 4.3. Catálogo e pesquisa de filmes

**História de usuário:**

Quero consultar e pesquisar filmes no catálogo para encontrar obras que desejo assistir ou alugar.

**Critérios de aceitação:**

- O sistema apresenta os filmes disponíveis com suas informações.
- O catálogo deve exibir informações como título, gênero, ano, sinopse, classificação indicativa, duração e preço, conforme disponíveis.
- O sistema permite pesquisar filmes utilizando os critérios disponibilizados.
- Os resultados devem corresponder à pesquisa realizada.
- O sistema deve apresentar uma opção para limpar a pesquisa.
- O sistema deve facilitar a navegação pelo catálogo.

### 4.4. Aluguel de filmes (cliente) — previsto

**História de usuário:**

Quero consultar o catálogo para alugar filmes disponíveis e aproveitar os conteúdos do MovieFlix.

**Critérios de aceitação:**

- O sistema apresenta os filmes disponíveis com suas informações e preços.
- O cliente pode selecionar um filme para realizar o aluguel.
- O sistema registra o usuário, o filme, a quantidade e a data do aluguel.
- O sistema não permite o aluguel de filmes indisponíveis.
- O aluguel realizado deve aparecer na área de aluguéis do cliente.
- O aluguel deve possuir um período de validade quando definido pelo sistema.

### 4.5. Avaliação de filmes (cliente) — previsto

**História de usuário:**

Quero avaliar filmes que assisti, atribuindo uma nota e escrevendo comentários para compartilhar minha opinião com outros usuários.

**Critérios de aceitação:**

- O sistema permite que o usuário atribua uma nota entre 1 e 5 estrelas.
- O usuário pode escrever um comentário sobre o filme.
- O sistema registra o usuário, o filme, a nota, o comentário e a data da avaliação.
- O sistema impede que um usuário realize mais de uma avaliação para o mesmo filme.

### 4.6. Gerenciamento administrativo de usuários

**História de usuário:**

Quero acessar as funcionalidades administrativas para consultar e gerenciar os usuários cadastrados no MovieFlix.

**Critérios de aceitação:**

- O sistema permite o acesso às funcionalidades administrativas somente para contas do tipo `admin`.
- O administrador pode consultar os usuários cadastrados.
- O administrador pode pesquisar usuários por nome ou e-mail.
- O administrador pode visualizar informações relacionadas aos usuários.
- O administrador pode ativar e desativar contas.
- O sistema solicita confirmação antes de realizar a ativação ou desativação.
- O sistema impede que o administrador desative a própria conta.
- As operações administrativas realizadas sobre usuários são registradas na auditoria.
- Clientes não podem acessar as funcionalidades administrativas.

### 4.7. Gerenciamento de filmes (administrador)

**História de usuário:**

Quero gerenciar os filmes cadastrados no MovieFlix para manter o catálogo atualizado e controlar quais filmes estão disponíveis para aluguel.

**Critérios de aceitação:**

- O sistema permite consultar os filmes cadastrados.
- O administrador pode pesquisar filmes.
- O administrador pode cadastrar novos filmes.
- O administrador pode editar informações de filmes existentes.
- O administrador pode ativar ou desativar a disponibilidade de um filme.
- O sistema solicita confirmação antes de alterar a disponibilidade.
- Caso o administrador confirme, a alteração deverá ser realizada.
- Caso o administrador cancele, a alteração deverá ser interrompida.
- Filmes desativados não devem estar disponíveis para novos aluguéis.
- O sistema deve manter a posição de rolagem da página durante pesquisas e limpeza da pesquisa, quando aplicável.

### 4.8. Contato

**História de usuário:**

Quero entrar em contato com a equipe responsável pelo MovieFlix para enviar dúvidas, críticas, elogios ou relatar problemas.

**Critérios de aceitação:**

- O sistema disponibiliza um formulário de contato.
- O formulário solicita nome, e-mail, assunto e mensagem.
- Os campos obrigatórios devem ser validados.
- O sistema registra as mensagens enviadas no banco de dados.
- Após o envio bem-sucedido, o sistema apresenta uma confirmação ao usuário.

### 4.9. Perfil do usuário

**História de usuário:**

Quero visualizar e atualizar meu perfil para manter minhas informações pessoais atualizadas e gerenciar meu endereço no MovieFlix.

**Critérios de aceitação:**

- O sistema apresenta as informações da conta do usuário autenticado.
- O usuário pode consultar seus dados cadastrais.
- O usuário pode atualizar as informações pessoais disponíveis para edição, como o nome.
- O usuário pode cadastrar um endereço.
- O usuário pode editar ou atualizar seu endereço cadastrado.
- O endereço não deve ser obrigatório durante o cadastro da conta.
- O sistema deve salvar as alterações realizadas no perfil.
- O usuário não pode acessar ou alterar informações privadas de outros usuários por meio de seu perfil.

### 4.10. Cupons de desconto (cliente) — previsto

**História de usuário:**

Quero utilizar cupons de desconto válidos durante meus aluguéis para obter descontos nos filmes disponíveis no MovieFlix.

**Critérios de aceitação:**

- O sistema deve permitir a utilização de cupons disponíveis durante o aluguel.
- O sistema deve verificar se o código do cupom existe.
- O sistema deve verificar se o cupom está ativo.
- O sistema deve verificar se o cupom está dentro do período de validade.
- O sistema deve verificar se o cupom ainda possui utilizações disponíveis, quando houver limite.
- O desconto deve ser aplicado conforme as condições definidas para o cupom.
- Cupons inválidos, expirados ou desativados não devem ser utilizados.
