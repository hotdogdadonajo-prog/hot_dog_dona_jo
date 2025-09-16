<?php
require_once '../config.php';
require_once '../database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$options = isset($_POST['options']) ? $_POST['options'] : [];
$observations = isset($_POST['observations']) ? sanitize($_POST['observations']) : '';

if ($productId <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

$db = new Database();
$produto = $db->getProduto($productId);

if (!$produto) {
    echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
    exit;
}

// Inicializar carrinho se não existir
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Criar item do carrinho
$cartItem = [
    'id' => $productId,
    'nome' => $produto['nome'],
    'preco' => $produto['preco'],
    'quantidade' => $quantity,
    'observacoes' => $observations,
    'opcoes' => []
];

// Adicionar opções se fornecidas
if (!empty($options)) {
    foreach ($options as $option) {
        if (isset($option['id']) && isset($option['name']) && isset($option['price'])) {
            $cartItem['opcoes'][] = [
                'id' => (int)$option['id'],
                'nome' => sanitize($option['name']),
                'preco' => (float)$option['price']
            ];
        }
    }
}

// Verificar se o produto já existe no carrinho com as mesmas opções
$itemExists = false;
$cartKey = null;

foreach ($_SESSION['cart'] as $key => $item) {
    if ($item['id'] == $productId && 
        $item['observacoes'] == $observations &&
        json_encode($item['opcoes']) == json_encode($cartItem['opcoes'])) {
        $itemExists = true;
        $cartKey = $key;
        break;
    }
}

if ($itemExists) {
    // Atualizar quantidade do item existente
    $_SESSION['cart'][$cartKey]['quantidade'] += $quantity;
} else {
    // Adicionar novo item ao carrinho
    $_SESSION['cart'][] = $cartItem;
}

echo json_encode([
    'success' => true, 
    'message' => 'Produto adicionado ao carrinho',
    'cart_count' => count($_SESSION['cart']),
    'cart_total' => calculateCartTotal($_SESSION['cart'])
]);
?>

