<?php
// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'hotdog_dona_jo');
define('DB_USER', 'root');
define('DB_PASS', 'hotdog123');

// Configurações da aplicação
define('BASE_URL', 'http://localhost');
define('SITE_NAME', 'Hot Dog da Dona Jo');

// Configurações de sessão
session_start();

// Função para conectar ao banco de dados
function getConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}

// Função para verificar se o usuário está logado como admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Função para verificar se o cliente está logado
function isClientLoggedIn() {
    return isset($_SESSION['client_id']);
}

// Função para redirecionar
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Função para sanitizar dados
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Função para gerar número de pedido único
function generateOrderNumber() {
    return date('ymd') . rand(100, 999);
}

// Função para formatar preço
function formatPrice($price) {
    return 'R$ ' . number_format($price, 2, ',', '.');
}

// Função para calcular total do carrinho
function calculateCartTotal($cart) {
    $total = 0;
    foreach ($cart as $item) {
        $itemTotal = $item['preco'] * $item['quantidade'];
        if (isset($item['opcoes'])) {
            foreach ($item['opcoes'] as $opcao) {
                $itemTotal += $opcao['preco'] * $item['quantidade'];
            }
        }
        $total += $itemTotal;
    }
    return $total;
}
?>

