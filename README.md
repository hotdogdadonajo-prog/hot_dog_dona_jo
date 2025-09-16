# Hot Dog da Dona Jo - Sistema de Delivery

Sistema web completo para delivery de lanches inspirado no aplicativo original, desenvolvido em PHP e MySQL.

## 🍔 Características

- **Interface do Cliente**: Menu interativo, carrinho de compras, sistema de pedidos
- **Painel Administrativo**: Gerenciamento de produtos, pedidos e categorias
- **Design Responsivo**: Otimizado para dispositivos móveis
- **Sistema de Autenticação**: Login separado para clientes e administradores

## 🚀 Tecnologias Utilizadas

- **Backend**: PHP 8.0+
- **Banco de Dados**: MySQL 8.0+
- **Frontend**: HTML5, CSS3, JavaScript
- **Servidor Web**: Apache 2.4+
- **Frameworks CSS**: Bootstrap 5 (admin), CSS customizado (cliente)

## 📱 Funcionalidades

### Para Clientes:
- Visualização do menu por categorias
- Adição de produtos ao carrinho
- Personalização de produtos (extras, observações)
- Sistema de checkout com dados de entrega
- Acompanhamento de pedidos em tempo real
- Histórico de pedidos
- Sistema de avaliações

### Para Administradores:
- Dashboard com estatísticas
- Gerenciamento completo de produtos (CRUD)
- Gerenciamento de categorias
- Visualização e atualização de status dos pedidos
- Relatórios de vendas

## 🛠️ Instalação

### Pré-requisitos
- PHP 8.0 ou superior
- MySQL 8.0 ou superior
- Apache 2.4 ou superior
- Extensões PHP: PDO, PDO_MySQL

### Passos de Instalação

1. **Clone o repositório**
```bash
git clone https://github.com/hotdogdadonajo-prog/hot_dog_dona_jo.git
cd hot_dog_dona_jo
```

2. **Configure o banco de dados**
```bash
mysql -u root -p < database_schema.sql
```

3. **Configure as credenciais do banco**
Edite o arquivo `config.php` com suas credenciais:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hotdog_dona_jo');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
```

4. **Configure o Apache**
Aponte o DocumentRoot para a pasta do projeto ou configure um virtual host.

5. **Acesse o sistema**
- **Site do cliente**: `http://localhost/`
- **Painel admin**: `http://localhost/admin/`

### Credenciais Padrão do Admin
- **Email**: admin@hotdogdonajo.com
- **Senha**: password

## 📁 Estrutura do Projeto

```
hot_dog_dona_jo/
├── admin/                  # Painel administrativo
│   ├── includes/          # Headers e footers do admin
│   ├── dashboard.php      # Dashboard principal
│   ├── produtos.php       # Gerenciamento de produtos
│   ├── pedidos.php        # Gerenciamento de pedidos
│   └── login.php          # Login do admin
├── api/                   # APIs REST
│   ├── add-to-cart.php    # Adicionar ao carrinho
│   ├── cart-count.php     # Contador do carrinho
│   └── order-details.php  # Detalhes do pedido
├── includes/              # Arquivos compartilhados
│   ├── header.php         # Header do cliente
│   └── footer.php         # Footer do cliente
├── public/assets/         # Recursos estáticos
│   └── css/style.css      # Estilos principais
├── config.php             # Configurações do sistema
├── database.php           # Classe de banco de dados
├── auth.php               # Sistema de autenticação
├── index.php              # Página principal
└── database_schema.sql    # Schema do banco de dados
```

## 🎨 Design

O sistema utiliza um design inspirado no aplicativo original com:
- **Cores principais**: Vermelho (#e53e3e), Amarelo (#ffd700), Marrom (#8b4513)
- **Layout mobile-first**: Otimizado para smartphones
- **Interface intuitiva**: Navegação simples e clara
- **Componentes visuais**: Cards, botões arredondados, gradientes

## 🔧 Configuração Avançada

### Personalização de Cores
Edite o arquivo `public/assets/css/style.css` para alterar as cores do tema.

### Configuração de Email
Para notificações por email, configure SMTP no arquivo `config.php`.

### Backup do Banco
```bash
mysqldump -u root -p hotdog_dona_jo > backup.sql
```

## 📞 Suporte

Para suporte técnico ou dúvidas sobre o sistema, entre em contato através do GitHub Issues.

## 📄 Licença

Este projeto é de uso livre para fins educacionais e comerciais.

---

**Desenvolvido com ❤️ para Hot Dog da Dona Jo**

