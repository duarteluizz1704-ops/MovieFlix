# MovieFlix

Sistema web de locadora de filmes desenvolvido como projeto do curso técnico em Desenvolvimento de Sistemas. O MovieFlix permite que usuários acessem o catálogo de filmes, consultem informações sobre as obras e utilizem as funcionalidades disponíveis no sistema.

## Funcionalidades

- Cadastro e login de usuários.
- Validação de dados durante o cadastro.
- Criptografia de senhas utilizando `password_hash()`.
- Autenticação e controle de sessões.
- Separação de acesso entre clientes e administradores.
- Catálogo de filmes.
- Página de informações dos filmes.
- Painel administrativo.
- Gerenciamento de usuários cadastrados.
- Pesquisa de usuários por nome ou e-mail.
- Consulta de informações relacionadas utilizando JOINs.
- Ativação e desativação lógica de contas.
- Reativação de usuários desativados.
- Registro de operações administrativas (auditoria).
- Gerenciamento de filmes.
- Cadastro de novos filmes.
- Edição de informações dos filmes cadastrados.
- Desativação lógica de filmes.
- Reativação de filmes desativados.
- Perfil do usuário.
- Edição de informações pessoais.
- Cadastro, atualização e remoção de endereço pelo perfil.
- Exibição resumida de endereço no gerenciamento de usuários.
- Formulário de contato.
- Sistema de aluguel, avaliações e cupons em desenvolvimento.

## Tecnologias utilizadas

- PHP 8.2
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- PDO (PHP Data Objects)
- XAMPP (ambiente de desenvolvimento local)

## Como executar o projeto

1. Instale o XAMPP.
2. Inicie os serviços Apache e MySQL.
3. Copie a pasta `MovieFlix` para `C:\xampp\htdocs\`.
4. Acesse o phpMyAdmin: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
5. Crie o banco de dados `movieflix`, caso necessário.
6. Selecione o banco de dados e importe `database/movieflix.sql`.
7. Verifique a configuração da conexão em `includes/config.php`.
8. Acesse o sistema pelo navegador:

   [http://localhost/MovieFlix/login.php](http://localhost/MovieFlix/login.php)

## Documentação

- [Requisitos do sistema](docs/requisitos.md)
- [Banco de dados](docs/banco-de-dados.md)
- [Manual do usuário](docs/manual-usuario.md)
- [Instalação](docs/instalacao.md)
- [Sprint 01](docs/sprint-01.md)
- [Telas e fluxos](docs/telas-e-fluxos.md)

## Equipe

**Luiz Arthur** — Desenvolvimento front-end, back-end, banco de dados e documentação.

## Projeto acadêmico

Curso Técnico em Desenvolvimento de Sistemas  
ETE Porto Digital  
2026
