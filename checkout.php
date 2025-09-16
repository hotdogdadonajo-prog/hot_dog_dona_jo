<?php
require_once 'config.php';
require_once 'database.php';
require_once 'auth.php';

$pageTitle = 'Finalizar Pedido';

// Verificar se está logado
if (!isClientLoggedIn()) {
    redirect('login.php');
}

// Verificar se há itens no carrinho
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    redirect('carrinho.php');
}

$db = new Database();
$auth = new Auth();
$cliente = $auth->getClientData($_SESSION['client_id']);
$cart = $_SESSION['cart'];
$total = calculateCartTotal($cart);

// Processar pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_pedido'])) {
    $endereco = sanitize($_POST['endereco_entrega']);
    $observacoes = sanitize($_POST['observacoes_pedido']);
    
    try {
        // Preparar dados do pedido
        $dadosPedido = [
            'id_cliente' => $_SESSION['client_id'],
            'valor_total' => $total,
            'endereco_entrega' => $endereco,
            'observacoes' => $observacoes,
            'nome_cliente' => $cliente['nome'],
            'telefone_cliente' => $cliente['telefone'],
            'itens' => []
        ];
        
        // Preparar itens do pedido
        foreach ($cart as $item) {
            $dadosPedido['itens'][] = [
                'id_produto' => $item['id'],
                'nome_produto' => $item['nome'],
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $item['preco'],
                'observacoes' => $item['observacoes'],
                'opcoes' => $item['opcoes']
            ];
        }
        
        // Criar pedido
        $numeroPedido = $db->criarPedido($dadosPedido);
        
        // Limpar carrinho
        $_SESSION['cart'] = [];
        
        // Redirecionar para página de sucesso
        redirect('pedido-confirmado.php?numero=' . $numeroPedido);
        
    } catch (Exception $e) {
        $error = "Erro ao processar pedido: " . $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <h2><i class="fas fa-credit-card"></i> Finalizar Pedido</h2>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <!-- Dados do Cliente -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Dados do Cliente</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nome:</strong> <?php echo htmlspecialchars($cliente['nome']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($cliente['email']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($cliente['telefone']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Endereço de Entrega -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Endereço de Entrega</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="endereco_entrega" class="form-label">Endereço Completo</label>
                        <textarea class="form-control" id="endereco_entrega" name="endereco_entrega" rows="3" 
                                  required><?php echo htmlspecialchars($cliente['endereco']); ?></textarea>
                        <div class="form-text">Confirme ou altere seu endereço de entrega</div>
                    </div>
                </div>
            </div>
            
            <!-- Observações -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <h5 class="mb-0"><i class="fas fa-comment"></i> Observações do Pedido</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <textarea class="form-control" id="observacoes_pedido" name="observacoes_pedido" rows="3" 
                                  placeholder="Alguma observação especial para seu pedido? (opcional)"></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Forma de Pagamento -->
            <div class="card mb-4">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <h5 class="mb-0"><i class="fas fa-credit-card"></i> Forma de Pagamento</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Pagamento na Entrega</strong><br>
                        Você pode pagar em dinheiro, cartão de débito ou crédito no momento da entrega.
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="carrinho.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar ao Carrinho
                </a>
                <button type="submit" name="finalizar_pedido" class="btn btn-danger btn-lg">
                    <i class="fas fa-check"></i> Confirmar Pedido
                </button>
            </div>
        </form>
    </div>
    
    <div class="col-lg-4">
        <!-- Resumo do Pedido -->
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color);">
                <h5 class="mb-0"><i class="fas fa-receipt"></i> Resumo do Pedido</h5>
            </div>
            <div class="card-body">
                <!-- Itens -->
                <?php foreach ($cart as $item): ?>
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <strong><?php echo htmlspecialchars($item['nome']); ?></strong><br>
                        <small class="text-muted">Qtd: <?php echo $item['quantidade']; ?></small>
                        
                        <?php if (!empty($item['opcoes'])): ?>
                        <br><small class="text-success">
                            <?php foreach ($item['opcoes'] as $opcao): ?>
                                + <?php echo htmlspecialchars($opcao['nome']); ?><br>
                            <?php endforeach; ?>
                        </small>
                        <?php endif; ?>
                    </div>
                    <div class="text-end">
                        <?php 
                        $itemTotal = $item['preco'] * $item['quantidade'];
                        foreach ($item['opcoes'] as $opcao) {
                            $itemTotal += $opcao['preco'] * $item['quantidade'];
                        }
                        ?>
                        <strong><?php echo formatPrice($itemTotal); ?></strong>
                    </div>
                </div>
                <hr>
                <?php endforeach; ?>
                
                <!-- Total -->
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span><?php echo formatPrice($total); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Taxa de Entrega:</span>
                    <span class="text-success">Grátis</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong class="text-success h4"><?php echo formatPrice($total); ?></strong>
                </div>
            </div>
        </div>
        
        <!-- Tempo de Entrega -->
        <div class="card mt-3">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h6>Tempo de Entrega</h6>
                <p class="text-muted mb-0">30 a 45 minutos</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

