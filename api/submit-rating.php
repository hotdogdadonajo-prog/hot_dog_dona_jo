<?php
require_once '../config.php';
require_once '../database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

if (!isClientLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

$orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = isset($_POST['comment']) ? sanitize($_POST['comment']) : '';

if ($orderId <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

try {
    $pdo = getConnection();
    
    // Verificar se o pedido pertence ao cliente
    $stmt = $pdo->prepare("SELECT id FROM pedidos WHERE id = ? AND id_cliente = ? AND status = 'entregue'");
    $stmt->execute([$orderId, $_SESSION['client_id']]);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Pedido não encontrado ou não pode ser avaliado']);
        exit;
    }
    
    // Verificar se já foi avaliado
    $stmt = $pdo->prepare("SELECT id FROM avaliacoes WHERE id_pedido = ? AND id_cliente = ?");
    $stmt->execute([$orderId, $_SESSION['client_id']]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Pedido já foi avaliado']);
        exit;
    }
    
    // Inserir avaliação
    $stmt = $pdo->prepare("INSERT INTO avaliacoes (id_pedido, id_cliente, nota, comentario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$orderId, $_SESSION['client_id'], $rating, $comment]);
    
    echo json_encode(['success' => true, 'message' => 'Avaliação enviada com sucesso']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
}
?>

