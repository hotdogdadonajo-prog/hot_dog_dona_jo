-- Banco de dados: hotdog_dona_jo
USE hotdog_dona_jo;

-- Tabela de categorias
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de produtos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255),
    id_categoria INT,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

-- Tabela de opções de produtos (extras)
CREATE TABLE opcoes_produto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_produto INT,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) DEFAULT 0.00,
    ativo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_produto) REFERENCES produtos(id) ON DELETE CASCADE
);

-- Tabela de clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE,
    telefone VARCHAR(20),
    endereco TEXT,
    senha VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de administradores
CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_pedido VARCHAR(20) UNIQUE NOT NULL,
    id_cliente INT,
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pendente', 'confirmado', 'preparando', 'saiu_entrega', 'entregue', 'cancelado') DEFAULT 'pendente',
    valor_total DECIMAL(10,2) NOT NULL,
    endereco_entrega TEXT,
    observacoes TEXT,
    nome_cliente VARCHAR(150),
    telefone_cliente VARCHAR(20),
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);

-- Tabela de itens do pedido
CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_produto INT,
    nome_produto VARCHAR(150),
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    observacoes TEXT,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produto) REFERENCES produtos(id)
);

-- Tabela de opções selecionadas nos itens do pedido
CREATE TABLE itens_pedido_opcoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_item_pedido INT,
    id_opcao_produto INT,
    nome_opcao VARCHAR(100),
    preco_opcao DECIMAL(10,2),
    FOREIGN KEY (id_item_pedido) REFERENCES itens_pedido(id) ON DELETE CASCADE,
    FOREIGN KEY (id_opcao_produto) REFERENCES opcoes_produto(id)
);

-- Tabela de configurações
CREATE TABLE configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descricao VARCHAR(255)
);

-- Tabela de avaliações
CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_cliente INT,
    nota INT CHECK (nota >= 1 AND nota <= 5),
    comentario TEXT,
    data_avaliacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id),
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);

-- Inserindo dados iniciais

-- Categorias
INSERT INTO categorias (nome) VALUES 
('Promoções'),
('Pizza Família'),
('Pizzas Salgadas e Doces'),
('Pizza Média Salgadas'),
('Pizza Média Doces'),
('Esfihas Salgadas'),
('Esfiha Doce'),
('Combos de Esfihas Salgadas'),
('Bebidas'),
('Pizza 12 Pedaços Fidelidade');

-- Administrador padrão
INSERT INTO administradores (nome, email, senha) VALUES 
('Admin', 'admin@hotdogdonajo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- senha: password

-- Configurações básicas
INSERT INTO configuracoes (chave, valor, descricao) VALUES 
('endereco', 'Rua Visconde Do Rio Branco, 540 Centro - Pirassununga - SP', 'Endereço da loja'),
('telefone1', '(19) 3565-2511', 'Telefone principal'),
('whatsapp', '(19) 992387769', 'WhatsApp'),
('facebook_link', 'https://facebook.com/hotdogdonajo', 'Link do Facebook'),
('horario_domingo', 'Das 17:45 às 22:30', 'Horário de funcionamento domingo'),
('horario_segunda', 'Das 17:45 às 22:30', 'Horário de funcionamento segunda'),
('horario_terca', 'Das 17:45 às 22:30', 'Horário de funcionamento terça'),
('horario_quarta', 'Das 17:45 às 22:30', 'Horário de funcionamento quarta'),
('horario_quinta', 'Das 17:45 às 22:30', 'Horário de funcionamento quinta'),
('horario_sexta', 'Das 17:45 às 22:30', 'Horário de funcionamento sexta'),
('horario_sabado', 'Das 17:45 às 22:30', 'Horário de funcionamento sábado'),
('info_adicional', 'FECHAREMOS UM DOMINGO NO MÊS, ÚLTIMO DOMINGO- FOLGA DE FUNCIONÁRIOS/ NORMAS DO SINDICATO.', 'Informações adicionais');

-- Produtos de exemplo (Esfiha Doce)
INSERT INTO produtos (nome, descricao, preco, id_categoria) VALUES 
('AMOR AMOR', 'Chocolate branco, cream cheese e morangos frescos', 7.50, 7),
('AMOR AMOR COM BANANA', 'Chocolate branco, cream cheese, passa no forno e coloca banana por cima', 7.50, 7),
('AMOR AMOR 2', 'Chocolate preto, cream cheese e morango frescos', 7.50, 7),
('AMOR AMOR 3', 'Chocolate branco e cream cheese', 7.00, 7),
('BANANA 1', 'Mussarela, banana e doce de leite', 7.50, 7);

-- Opções de produtos (extras)
INSERT INTO opcoes_produto (id_produto, nome, preco) VALUES 
(1, 'Extra Morango', 2.00),
(1, 'Extra Cream Cheese', 1.50),
(2, 'Extra Banana', 1.00),
(2, 'Extra Cream Cheese', 1.50),
(5, 'Extra Doce de Leite', 1.50),
(5, 'Extra Banana', 1.00);

