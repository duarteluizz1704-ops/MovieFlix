# CHANGELOG

Todas as mudanças importantes do MovieFlix ficam registradas aqui, da versão mais nova para a mais antiga.

## [Não lançado]

### Planejado
- Produção e testes do sistema de aluguel de filmes.
- Produção e testes das avaliações.
- Produção e testes dos cupons de desconto.
- Produção e testes das opções do perfil do usuário
- Produção e testes das opções administrativas
- Aprimoramento da integração entre as páginas e o banco de dados.
- Revisão e testes das funcionalidades do Dashboard.
- Finalização da documentação técnica e dos testes gerais.
- Melhorias na organização e manutenção do código.

## [3.2] - 2026-11-21

### Adicionado
- Implementação da página de perfil do usuário.
- Exibição e edição das informações pessoais do usuário.
- Gerenciamento de endereço diretamente pelo perfil.
- Possibilidade de cadastrar, atualizar e remover endereço.
- Inclusão dos campos CEP, logradouro, número, complemento, bairro, cidade e UF no gerenciamento de endereço.
- Possibilidade de retornar a um endereço previamente cadastrado.
- Validação dos dados pessoais e de endereço durante as atualizações do perfil.

### Alterado
- Remoção dos campos de endereço do formulário de cadastro.
- Transferência do gerenciamento de endereço para a página de perfil.
- Atualização da estrutura de cadastro de usuários.
- Ajustes na integração entre usuários e endereços no banco de dados.
- Atualização da apresentação das informações do perfil.
- Ajustes visuais nos formulários de cadastro e perfil.
- Atualização dos estilos dos campos de seleção de planos.

### Corrigido
- Correções na atualização dos endereços dos usuários.
- Correção de conflitos ao reutilizar endereços previamente cadastrados.
- Ajustes na identificação de endereços existentes no banco de dados.
- Correções na padronização e comparação dos CEPs.
- Correções no salvamento das informações pessoais do perfil.
- Ajustes na apresentação dos campos do formulário de cadastro.

## [3.1] - 2026-11-20

### Adicionado
- Implementação do gerenciamento de usuários pelo administrador.
- Listagem de usuários cadastrados.
- Pesquisa de usuários por nome ou e-mail.
- Consulta de informações relacionadas utilizando JOINs.
- Exibição de informações e estatísticas dos usuários.
- Implementação da desativação lógica de usuários.
- Possibilidade de reativar usuários desativados.
- Confirmação antes de desativar um usuário.
- Registro das operações administrativas na tabela `auditoria_usuarios`.
- Implementação do registro de auditoria das operações realizadas.
- Criação e atualização da documentação técnica do projeto.
- Documentação da estrutura do banco de dados e seus relacionamentos.
- Atualização do manual do usuário com os procedimentos de utilização.
- Documentação das telas, funcionalidades e fluxos do sistema.

- Implementação da página de gerenciamento de filmes pelo administrador.
- Cadastro de novos filmes.
- Edição das informações dos filmes cadastrados.
- Desativação e reativação de filmes.
- Pesquisa de filmes por título.
- Exibição de estatísticas de filmes cadastrados, disponíveis e indisponíveis.
- Validação dos dados dos filmes durante o cadastro e a edição.
- Confirmação antes de ativar ou desativar filmes.
- Implementação de proteção CSRF nos formulários de gerenciamento de filmes.

### Alterado
- Aprimoramento da página de gerenciamento de usuários.
- Melhorias na organização e apresentação dos dados cadastrados.
- Atualização da estrutura do banco de dados para suportar auditoria.
- Atualização dos arquivos de documentação e instruções de instalação.
- Melhorias na organização dos arquivos e funcionalidades administrativas.

### Corrigido
- Correções na pesquisa e listagem de usuários.
- Ajustes no funcionamento da desativação e reativação de contas.
- Correções na identificação dos usuários durante operações administrativas.
- Prevenção da desativação da própria conta pelo administrador.
- Correções na navegação e manutenção da posição da página durante pesquisas.
- Ajustes na consulta e exibição dos dados relacionados.
- Correções e melhorias nos registros de auditoria.
- Preservação da posição da página durante pesquisas e limpeza da pesquisa.

## [3.0] - 2026-11-17

### Adicionado
- Implementação do sistema de login funcional com PHP e MySQL.
- Cadastro de usuários com validação dos campos e criptografia de senha usando `password_hash()`.
- Verificação de senha durante o login utilizando `password_verify()`.
- Controle de sessões para identificar usuários autenticados.
- Separação de acesso entre clientes e administradores.
- Redirecionamento conforme o tipo de usuário.
- Menu de perfil com opções específicas para cada tipo de conta.
- Criação e organização do banco de dados MovieFlix.
- Estrutura de tabelas para usuários, filmes, cupons, aluguéis, avaliações e contato.
- Criação das páginas Início, Sobre, Login, Cadastro, Contato e Dashboard.
- Catálogo com categorias, pôsteres, informações e preços dos filmes.
- Ícones para identificação das categorias.
- Criação do `README.md`.
- Criação da pasta `docs/` com documentação do projeto.
- Documentação de instalação, manual do usuário e telas e fluxos.

### Alterado
- Atualização do cabeçalho e rodapé das páginas.
- Reformulação do menu de navegação e do menu de perfil.
- Melhorias na apresentação do catálogo e da página inicial.
- Atualização da identidade visual do MovieFlix 3.0.
- Organização dos arquivos PHP, CSS, JavaScript e imagens.

### Corrigido
- Ajustes na validação e autenticação do login.
- Correções na navegação entre as páginas.
- Ajustes no funcionamento dos formulários.
- Correções visuais no cabeçalho, rodapé e menus.

## [2.0] - 2026-11-05

### Adicionado
- Evolução do projeto para o MovieFlix 2.0.
- Desenvolvimento de funcionalidades em JavaScript.
- Implementação inicial de validações para o formulário de login.
- Adição de interação para mostrar e ocultar a senha.
- Criação do banco de dados MovieFlix.
- Criação das primeiras tabelas para armazenar os dados do sistema.
- Início da implementação das funcionalidades utilizando PHP.
- Desenvolvimento da página de produtos e catálogo de filmes.

### Alterado
- Melhorias na organização dos arquivos do projeto.
- Atualizações no CSS e na apresentação dos filmes.
- Ajustes nos formulários e elementos de interação.

## [1.0] - 2026-09-24

### Adicionado
- Criação do projeto MovieFlix.
- Criação do repositório no GitHub.
- Desenvolvimento inicial da estrutura do site.
- Criação dos primeiros elementos visuais e páginas.
- Início da organização dos arquivos CSS, JavaScript e imagens.
- Primeira proposta de identidade visual inspirada em antigas locadoras de filmes.

### Alterado
- Primeiros ajustes no layout e na organização visual do site.
