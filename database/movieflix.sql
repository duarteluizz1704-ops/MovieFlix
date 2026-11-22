-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 22/11/2026 às 00:08
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `movieflix`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluguel`
--

CREATE TABLE `aluguel` (
  `id_aluguel` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_filme` int(11) NOT NULL,
  `id_cupom` int(11) DEFAULT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1 CHECK (`quantidade` >= 1),
  `data_aluguel` datetime NOT NULL DEFAULT current_timestamp(),
  `data_expiracao` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `auditoria_usuarios`
--

CREATE TABLE `auditoria_usuarios` (
  `id_auditoria` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_usuario_afetado` int(11) NOT NULL,
  `operacao` varchar(50) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `resultado` varchar(20) NOT NULL DEFAULT 'SUCESSO',
  `data_operacao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `auditoria_usuarios`
--

INSERT INTO `auditoria_usuarios` (`id_auditoria`, `id_admin`, `id_usuario_afetado`, `operacao`, `descricao`, `resultado`, `data_operacao`) VALUES
(3, 8, 9, 'DESATIVAR', 'O admin Luiz Arthur realizou a operação DESATIVAR no user Vitor Miguel.', 'SUCESSO', '2026-11-20 12:58:52'),
(4, 8, 9, 'ATIVAR', 'O admin Luiz Arthur realizou a operação ATIVAR no user Vitor Miguel.', 'SUCESSO', '2026-11-20 13:04:48'),
(5, 8, 9, 'DESATIVAR', 'O admin Luiz Arthur realizou a operação DESATIVAR no user Vitor Miguel.', 'SUCESSO', '2026-11-20 15:24:34'),
(6, 8, 9, 'ATIVAR', 'O admin Luiz Arthur realizou a operação ATIVAR no user Vitor Miguel.', 'SUCESSO', '2026-11-20 15:24:42'),
(7, 8, 9, 'DESATIVAR', 'O admin Luiz Arthur realizou a operação DESATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:03:27'),
(8, 8, 9, 'ATIVAR', 'O admin Luiz Arthur realizou a operação ATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:05:09'),
(9, 8, 9, 'DESATIVAR', 'O admin Luiz Arthur realizou a operação DESATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:11:21'),
(10, 8, 9, 'ATIVAR', 'O admin Luiz Arthur realizou a operação ATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:14:11'),
(11, 8, 9, 'DESATIVAR', 'O admin Luiz Arthur realizou a operação DESATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:46:02'),
(12, 8, 9, 'ATIVAR', 'O admin Luiz Arthur realizou a operação ATIVAR no usuário Vitor Miguel.', 'SUCESSO', '2026-11-20 19:47:45'),
(13, 8, 9, 'EXCLUIR', 'O administrador Luiz Arthur realizou a operação EXCLUIR (baixa lógica) no usuário Vitor Miguel.', 'SUCESSO', '2026-11-21 13:48:34'),
(14, 8, 9, 'REATIVAR', 'O administrador Luiz Arthur realizou a operação REATIVAR (baixa lógica) no usuário Vitor Miguel.', 'SUCESSO', '2026-11-21 13:58:11'),
(15, 8, 9, 'EXCLUIR', 'Baixa lógica realizada.', 'SUCESSO', '2026-11-21 15:33:44'),
(16, 8, 9, 'REATIVAR', 'Reativação realizada.', 'SUCESSO', '2026-11-21 15:36:20'),
(17, 8, 9, 'EXCLUIR', 'Baixa lógica realizada.', 'SUCESSO', '2026-11-21 15:52:02'),
(18, 8, 9, 'EXCLUIR', 'Operação repetida; nenhuma alteração realizada.', 'IGNORADO', '2026-11-21 15:52:02'),
(19, 8, 9, 'REATIVAR', 'Reativação realizada.', 'SUCESSO', '2026-11-21 15:55:40'),
(20, 8, 9, 'EXCLUIR', 'Baixa lógica realizada.', 'SUCESSO', '2026-11-21 18:58:47'),
(21, 8, 9, 'REATIVAR', 'Reativação realizada.', 'SUCESSO', '2026-11-21 18:59:17');

-- --------------------------------------------------------

--
-- Estrutura para tabela `avaliacao`
--

CREATE TABLE `avaliacao` (
  `id_avaliacao` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_filme` int(11) NOT NULL,
  `nota` int(11) NOT NULL CHECK (`nota` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `data_avaliacao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `contato`
--

CREATE TABLE `contato` (
  `id_contato` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `assunto` varchar(50) NOT NULL,
  `mensagem` text NOT NULL,
  `data_envio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cupons`
--

CREATE TABLE `cupons` (
  `id_cupom` int(11) NOT NULL,
  `id_filme` int(11) NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `valor_desconto` decimal(6,2) NOT NULL CHECK (`valor_desconto` > 0),
  `data_inicio` datetime NOT NULL,
  `data_expiracao` datetime NOT NULL CHECK (`data_expiracao` > `data_inicio`),
  `limite_uso` int(11) DEFAULT NULL CHECK (`limite_uso` is null or `limite_uso` > 0),
  `usos_realizados` int(11) NOT NULL DEFAULT 0 CHECK (`usos_realizados` >= 0),
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `enderecos`
--

CREATE TABLE `enderecos` (
  `id_endereco` int(11) NOT NULL,
  `cep` varchar(9) NOT NULL,
  `logradouro` varchar(120) NOT NULL,
  `numero` varchar(20) NOT NULL DEFAULT 'S/N',
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(80) NOT NULL,
  `cidade` varchar(80) NOT NULL,
  `uf` char(2) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `enderecos`
--

INSERT INTO `enderecos` (`id_endereco`, `cep`, `logradouro`, `numero`, `complemento`, `bairro`, `cidade`, `uf`, `ativo`) VALUES
(6, '11111111', 'Rua 1', 'S/N', NULL, 'Dois Unidos', 'Recife', 'PE', 1),
(7, '22222222', 'Rua 2', 'S/N', NULL, 'Fundão', 'Recife', 'PE', 1),
(8, '33333333', 'Rua 3', 'S/N', NULL, 'Janga', 'Paulista', 'PE', 1),
(9, '44444444', 'Rua 4', 'S/N', NULL, 'Santo Amaro', 'Recife', 'PE', 1),
(10, '55555555', 'Rua 5', 'S/N', NULL, 'Tabajara', 'Olinda', 'PE', 1),
(23, '66666666', 'Rua 6', 'S/N', NULL, 'Ouro Preto', 'Recife', 'PE', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `filmes`
--

CREATE TABLE `filmes` (
  `id_filme` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `sinopse` text NOT NULL,
  `genero` varchar(50) NOT NULL,
  `ano_lancamento` int(11) NOT NULL,
  `duracao_minutos` int(11) DEFAULT NULL,
  `classificacao_indicativa` varchar(10) DEFAULT NULL,
  `preco_aluguel` decimal(6,2) NOT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `capa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `filmes`
--

INSERT INTO `filmes` (`id_filme`, `titulo`, `sinopse`, `genero`, `ano_lancamento`, `duracao_minutos`, `classificacao_indicativa`, `preco_aluguel`, `disponivel`, `capa`) VALUES
(1, 'Jurassic Park', 'Um bilionário cria um parque temático habitado por dinossauros recriados geneticamente. Durante uma visita de especialistas, uma falha no sistema de segurança permite que as criaturas escapem, transformando o passeio em uma luta desesperada pela sobrevivência.', 'Aventura / Ficção Científica', 1993, 127, '12 anos', 9.90, 1, 'assets/IMG/jurassicPark1993.jpg'),
(2, 'Homem-Aranha: Um Novo Dia', 'Após o mundo esquecer sua identidade, Peter Parker passa a viver sozinho e dedica sua vida a proteger Nova York como Homem-Aranha. Enquanto tenta seguir em frente, uma nova ameaça e uma surpreendente transformação colocam sua vida em perigo.', 'Aventura / Ficção Científica', 2026, 145, '12 anos', 12.90, 1, 'assets/IMG/homemAranha2026.jpg'),
(3, 'Superman', 'Clark Kent busca equilibrar sua vida como jornalista e herói enquanto enfrenta desafios que colocam à prova sua esperança, compaixão e senso de justiça. Em um mundo que questiona seus ideais, Superman precisa provar que a humanidade ainda merece ser protegida.', 'Ação / Ficção Científica', 2025, 129, '14 anos', 8.90, 1, 'assets/IMG/superman2025.jpg'),
(4, 'Interestelar', 'Em um futuro em que a Terra está se tornando inabitável, Cooper, um ex-piloto e pai dedicado, parte em uma missão espacial através de um buraco de minhoca para encontrar um novo lar para a humanidade. Longe de sua família, ele enfrenta desafios que envolvem o espaço, o tempo e os limites do amor.', 'Ficção científica / Drama', 2014, 169, '10 anos', 10.90, 1, 'assets/IMG/interestellar2014.jpg'),
(5, 'Avatar', 'Em 2154, Jake Sully, um ex-fuzileiro paraplégico, é enviado ao planeta Pandora para participar de um programa que utiliza corpos híbridos chamados avatares. Ao conhecer os Na\'vi e se aproximar de sua cultura, Jake passa a questionar os interesses humanos e precisa decidir de que lado ficará.', 'Ficção Científica / Aventura', 2009, 162, '12 anos', 10.90, 1, 'assets/IMG/avatar2009.jpg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `planos`
--

CREATE TABLE `planos` (
  `id_plano` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `planos`
--

INSERT INTO `planos` (`id_plano`, `nome`, `ativo`) VALUES
(1, 'Básico', 1),
(2, 'Padrão', 1),
(3, 'Premium', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone_cliente` varchar(20) NOT NULL,
  `data_nascimento` date NOT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp(),
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `baixado_em` datetime DEFAULT NULL,
  `tipo_usuario` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `id_plano` int(11) DEFAULT NULL,
  `id_endereco` int(11) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nome`, `email`, `senha`, `telefone_cliente`, `data_nascimento`, `data_cadastro`, `ativo`, `baixado_em`, `tipo_usuario`, `id_plano`, `id_endereco`, `foto_perfil`) VALUES
(8, 'Luiz Arthur', 'lath@email.com', '$2y$10$jy5ajyCYZp5pYBTbyjE1luYdIvszFux6h5RPUA7sCRxF7zLUQcQeO', '81910111213', '2007-04-17', '2026-11-15 18:32:06', 1, NULL, 'admin', 1, 6, NULL),
(9, 'Vitor Miguel', 'vtr@email.com', '$2y$10$D2OnsAGxiPSW9wlIruOXxudWi7AXDOpTfRNHyhjkQ7BwpYMNHd58K', '81912345678', '2009-08-18', '2026-11-20 11:53:18', 1, NULL, 'cliente', 1, 7, NULL),
(10, 'João Gabriel', 'bigode@email.com', '$2y$10$NJTu1DkxU2YocRwPnZ.Qd.rrPDz.UR6Vc/b5zK5qxleNd.c8Lee7q', '81911112222', '2007-06-04', '2026-11-21 13:36:52', 1, NULL, 'cliente', 1, 8, NULL),
(11, 'Isabella Nunes', 'bella@email.com', '$2y$10$0rGCVozQh3U3PihDsRNfX.Fo0YK4VRKEgC4F3GTzHVHlVtjBQNSvu', '81933334444', '2008-11-04', '2026-11-21 13:40:26', 1, NULL, 'cliente', 1, 9, NULL),
(12, 'Jalyson Henrique', 'willy_wonka@email.com', '$2y$10$98upZlV8hUnc1s8amTVJf.O8vjmfiKXM/2mzDag76hsaQOEopx1Jy', '81977778888', '2006-07-17', '2026-11-21 13:44:22', 1, NULL, 'cliente', 1, 10, NULL),
(13, 'Rafael Santana', 'coxa@email.com', '$2y$10$h4Qv/QwCP8dlDpbyubfqSeqF4/6nQgjRi77ehzLm5BBxNteyF3uO.', '81900000000', '2008-03-09', '2026-11-21 19:11:11', 1, NULL, 'cliente', 1, 23, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `aluguel`
--
ALTER TABLE `aluguel`
  ADD PRIMARY KEY (`id_aluguel`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_filme` (`id_filme`),
  ADD KEY `id_cupom` (`id_cupom`);

--
-- Índices de tabela `auditoria_usuarios`
--
ALTER TABLE `auditoria_usuarios`
  ADD PRIMARY KEY (`id_auditoria`),
  ADD KEY `id_admin` (`id_admin`),
  ADD KEY `id_usuario_afetado` (`id_usuario_afetado`);

--
-- Índices de tabela `avaliacao`
--
ALTER TABLE `avaliacao`
  ADD PRIMARY KEY (`id_avaliacao`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`,`id_filme`),
  ADD KEY `id_filme` (`id_filme`);

--
-- Índices de tabela `contato`
--
ALTER TABLE `contato`
  ADD PRIMARY KEY (`id_contato`);

--
-- Índices de tabela `cupons`
--
ALTER TABLE `cupons`
  ADD PRIMARY KEY (`id_cupom`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `id_filme` (`id_filme`);

--
-- Índices de tabela `enderecos`
--
ALTER TABLE `enderecos`
  ADD PRIMARY KEY (`id_endereco`);

--
-- Índices de tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id_filme`);

--
-- Índices de tabela `planos`
--
ALTER TABLE `planos`
  ADD PRIMARY KEY (`id_plano`),
  ADD UNIQUE KEY `uq_planos_nome` (`nome`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_usuario_plano` (`id_plano`),
  ADD KEY `idx_usuario_endereco` (`id_endereco`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `aluguel`
--
ALTER TABLE `aluguel`
  MODIFY `id_aluguel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `auditoria_usuarios`
--
ALTER TABLE `auditoria_usuarios`
  MODIFY `id_auditoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `avaliacao`
--
ALTER TABLE `avaliacao`
  MODIFY `id_avaliacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `contato`
--
ALTER TABLE `contato`
  MODIFY `id_contato` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `cupons`
--
ALTER TABLE `cupons`
  MODIFY `id_cupom` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `enderecos`
--
ALTER TABLE `enderecos`
  MODIFY `id_endereco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id_filme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `planos`
--
ALTER TABLE `planos`
  MODIFY `id_plano` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `aluguel`
--
ALTER TABLE `aluguel`
  ADD CONSTRAINT `aluguel_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `aluguel_ibfk_2` FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id_filme`),
  ADD CONSTRAINT `aluguel_ibfk_3` FOREIGN KEY (`id_cupom`) REFERENCES `cupons` (`id_cupom`);

--
-- Restrições para tabelas `auditoria_usuarios`
--
ALTER TABLE `auditoria_usuarios`
  ADD CONSTRAINT `auditoria_usuarios_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `auditoria_usuarios_ibfk_2` FOREIGN KEY (`id_usuario_afetado`) REFERENCES `usuario` (`id_usuario`);

--
-- Restrições para tabelas `avaliacao`
--
ALTER TABLE `avaliacao`
  ADD CONSTRAINT `avaliacao_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `avaliacao_ibfk_2` FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id_filme`);

--
-- Restrições para tabelas `cupons`
--
ALTER TABLE `cupons`
  ADD CONSTRAINT `cupons_ibfk_1` FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id_filme`);

--
-- Restrições para tabelas `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_fk_endereco` FOREIGN KEY (`id_endereco`) REFERENCES `enderecos` (`id_endereco`),
  ADD CONSTRAINT `usuario_fk_plano` FOREIGN KEY (`id_plano`) REFERENCES `planos` (`id_plano`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
