# Evidências de Testes — Sprint 01

## 1. Objetivo

Este documento apresenta as evidências dos testes realizados no módulo de cadastro e gerenciamento de usuários do MovieFlix, conforme os requisitos definidos para o Sprint 01.

Os testes verificam o funcionamento da listagem, pesquisa, filtros, confirmação de operações, baixa lógica, auditoria, reativação e bloqueio de acesso de usuários desativados.

Também serão documentados os testes referentes ao cadastro e à validação de dados, conforme as evidências forem registradas.

---

## 2. Evidências de gerenciamento de usuários

### T01 — Listagem de usuários

**Requisito:** Listagem de usuários cadastrados.

**Resultado esperado:** O sistema apresenta os usuários cadastrados com suas informações disponíveis, situação da conta e ações administrativas.

![T01 - Listagem de usuários](../assets/IMG/evidencias/T01-listagem.png)

---

### T02 — Pesquisa de usuários

**Requisito:** Pesquisa de usuários por nome ou e-mail.

**Resultado esperado:** O sistema apresenta os usuários correspondentes à pesquisa realizada.

**Pesquisa por nome:**

![T02 - Pesquisa por nome](../assets/IMG/evidencias/T02-pesquisa1.png)

**Pesquisa por e-mail:**

![T02 - Pesquisa por e-mail](../assets/IMG/evidencias/T02-pesquisa2.png)

---

### T03 — Filtros de status

**Requisito:** Filtragem de usuários por situação.

**Resultado esperado:** O sistema permite visualizar usuários ativos, desativados ou todos os usuários, conforme o filtro selecionado.

![T03 - Filtros de status](../assets/IMG/evidencias/T03-filtros.png)

---

### T04 — Confirmação de exclusão

**Requisito:** Confirmação antes de desativar um usuário.

**Resultado esperado:** O sistema apresenta uma mensagem de confirmação antes de executar a operação. Caso o administrador cancele, nenhuma alteração é realizada.

![T04 - Confirmação de exclusão](../assets/IMG/evidencias/T04-confirmacao-exclusao.png)

---

### T05 — Baixa lógica do usuário

**Requisito:** Exclusão lógica de usuários.

**Resultado esperado:** O usuário perde o acesso ao sistema, seu registro é preservado no banco de dados e seu status é alterado para inativo. A data da baixa lógica é registrada.

**Registro da operação:**

![T05 - Baixa lógica](../assets/IMG/evidencias/T05-baixa-logica1.png)

**Resultado na listagem:**

![T05 - Baixa lógica](../assets/IMG/evidencias/T05-baixa-logica2.png)

---

### T06 — Registro de auditoria da baixa lógica

**Requisito:** Registro das operações realizadas pelo administrador.

**Resultado esperado:** A operação de baixa lógica é registrada na tabela de auditoria, contendo informações sobre o administrador responsável, usuário afetado, operação, resultado e data do registro.

![T06 - Auditoria da baixa lógica](../assets/IMG/evidencias/T06-auditoria-baixa.png)

---

### T07 — Reativação de usuário

**Requisito:** Possibilidade de reativar usuários desativados.

**Resultado esperado:** O usuário volta a ficar ativo, a data da baixa lógica é removida e a conta poderá voltar a realizar login.

![T07 - Reativação](../assets/IMG/evidencias/T07-reativacao1.png)

---

### T08 — Registro de auditoria da reativação

**Requisito:** Registro das operações de reativação realizadas pelo administrador.

**Resultado esperado:** A operação de reativação também é registrada na auditoria, permitindo identificar o administrador responsável, o usuário afetado e os detalhes da operação.

![T08 - Auditoria da reativação](../assets/IMG/evidencias/T08-auditoria-reativacao.png)

---

### T09 — Bloqueio de acesso de usuário desativado

**Requisito:** Impedir que usuários desativados realizem login.

**Resultado esperado:** O sistema bloqueia o acesso de contas desativadas, mesmo quando as credenciais informadas estão corretas.

![T09 - Bloqueio de acesso](../assets/IMG/evidencias/T9-bloqueado-acesso.png)

---

## 3. Evidências de cadastro de usuários

As evidências abaixo serão adicionadas após a realização dos testes específicos do cadastro.

### T10 — Cadastro de usuário

**Requisito:** Cadastro de novos usuários com os dados necessários para criação da conta.

**Resultado esperado:** O sistema permite cadastrar um usuário informando nome, e-mail, telefone, data de nascimento, senha e confirmação de senha.

![T10 - Cadastro de usuário](../assets/IMG/evidencias/T10.png)

---

### T11 — Validação dos dados

**Requisito:** Validação dos dados informados durante o cadastro.

**Resultado esperado:** O sistema identifica dados inválidos ou campos obrigatórios não preenchidos e impede a conclusão do cadastro enquanto houver erros.

![T11 - Validar dados](../assets/IMG/evidencias/T11.png)

---

### T12 — Validação de e-mail

**Requisito:** Validação do formato e da unicidade do e-mail.

**Resultado esperado:** O sistema rejeita e-mails inválidos e impede o cadastro de um e-mail já registrado.

![T12 - Validar e-mail](../assets/IMG/evidencias/T12.1.png)

![T12 - Validar e-mail](../assets/IMG/evidencias/T12.2.png)

![T12 - Validar e-mail](../assets/IMG/evidencias/T12.3.png)

---

### T13 — Validação de senha

**Requisito:** Validação da senha e da confirmação de senha.

**Resultado esperado:** O sistema verifica se a senha atende aos critérios definidos e se a confirmação corresponde à senha informada.

![T13 - Validar senha](../assets/IMG/evidencias/T13.1.png)

![T13 - Validar senha](../assets/IMG/evidencias/T13.2.png)

---

### T14 — Cadastro realizado com sucesso

**Requisito:** Inserção de novos usuários no banco de dados.

**Resultado esperado:** Após preencher corretamente os campos, o sistema realiza o cadastro, armazena a senha de forma segura utilizando hash e apresenta a confirmação da operação, direcionando o usuário para a página de login.

![T14 - Cadastro realizado](../assets/IMG/evidencias/T14.png)

---

## 4. Conclusão

Os testes registrados permitem verificar o funcionamento das principais funcionalidades do gerenciamento de usuários implementadas no MovieFlix.

O módulo contempla listagem, pesquisa, filtragem, baixa lógica, reativação, registro de auditoria e bloqueio de acesso de usuários desativados.

As operações administrativas preservam os registros dos usuários no banco de dados, permitindo rastreabilidade e recuperação de contas quando necessário.

As evidências referentes ao cadastro e às validações serão complementadas conforme a realização dos testes específicos.