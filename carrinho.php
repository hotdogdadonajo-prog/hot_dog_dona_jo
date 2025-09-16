<?php
require_once 'config.php';
require_once 'database.php';

$pageTitle = 'Carrinho';

// Processar ações do carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_quantity':
                $index = (int)$_POST['index'];
                $quantity = (int)$_POST['quantity'];
                
                if (isset($_SESSION['cart'][$index]) && $quantity > 0) {
                    $_SESSION['cart'][$index]['quantidade'] = $quantity;
                }
                break;
                
            case 'remove_item':
                $index = (int)$_POST['index'];
                if (isset($_SESSION['cart'][$index])) {
                    unset($_SESSION['cart'][$index]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindexar array
                }
                break;
                
            case 'clear_cart':
                $_SESSION['cart'] = [];
                break;
        }
        
        // Redirecionar para evitar resubmissão
        redirect('carrinho.php');
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = calculateCartTotal($cart);
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4" style="color: var(--dark-color);">
            <i class="fas fa-shopping-cart"></i> Meu Carrinho
        </h1>
        
        <?php if (empty($cart)): ?>
        <div class="text-center">
            <div class="alert alert-info">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <h4>Seu carrinho está vazio</h4>
                <p>Adicione alguns produtos deliciosos ao seu carrinho!</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-hamburger"></i> Ver Menu
                </a>
            </div>
        </div>
        <?php else: ?>
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Itens do Carrinho -->
                <?php foreach ($cart as $index => $item): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div style="width: 80px; height: 80px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                                    <i class="fas fa-hamburger fa-2x text-muted"></i>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-danger"><?php echo htmlspecialchars($item['nome']); ?></h5>
                                <p class="text-muted mb-1">Preço unitário: <?php echo formatPrice($item['preco']); ?></p>
                                
                                <?php if (!empty($item['opcoes'])): ?>
                                <div class="mb-2">
                                    <small class="text-muted"><strong>Extras:</strong></small><br>
                                    <?php foreach ($item['opcoes'] as $opcao): ?>
                                    <small class="text-success">+ <?php echo htmlspecialchars($opcao['nome']); ?> (<?php echo formatPrice($opcao['preco']); ?>)</small><br>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($item['observacoes'])): ?>
                                <div class="mb-2">
                                    <small class="text-muted"><strong>Obs:</strong> <?php echo htmlspecialchars($item['observacoes']); ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="update_quantity">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <div class="input-group">
                                        <button type="button" class="btn btn-outline-secondary" onclick="changeCartQuantity(<?php echo $index; ?>, -1)">-</button>
                                        <input type="number" name="quantity" class="form-control text-center" 
                                               value="<?php echo $item['quantidade']; ?>" min="1" 
                                               onchange="updateCartItem(<?php echo $index; ?>, this.value)">
                                        <button type="button" class="btn btn-outline-secondary" onclick="changeCartQuantity(<?php echo $index; ?>, 1)">+</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-2">
                                <?php 
                                $itemTotal = $item['preco'] * $item['quantidade'];
                                foreach ($item['opcoes'] as $opcao) {
                                    $itemTotal += $opcao['preco'] * $item['quantidade'];
                                }
                                ?>
                                <h5 class="text-success"><?php echo formatPrice($itemTotal); ?></h5>
                            </div>
                            <div class="col-md-1">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="remove_item">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Remover este item do carrinho?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Ações do Carrinho -->
                <div class="d-flex justify-content-between mb-4">
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="clear_cart">
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('Limpar todo o carrinho?')">
                            <i class="fas fa-trash"></i> Limpar Carrinho
                        </button>
                    </form>
                    
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i> Adicionar Mais Itens
                    </a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Resumo do Pedido -->
                <div class="card">
                    <div class="card-header" style="background-color: var(--primary-color);">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Resumo do Pedido</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Taxa de Entrega:</span>
                            <span class="text-success">Grátis</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-success h4"><?php echo formatPrice($total); ?></strong>
                        </div>
                        
                        <?php if (isClientLoggedIn()): ?>
                        <a href="checkout.php" class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-credit-card"></i> Finalizar Pedido
                        </a>
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <small>Faça login para finalizar seu pedido</small>
                        </div>
                        <a href="login.php" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt"></i> Fazer Login
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php endif; ?>
    </div>
</div>

<script>
function changeCartQuantity(index, change) {
    const input = document.querySelector(`input[name="quantity"][onchange*="${index}"]`);
    let newQuantity = parseInt(input.value) + change;
    if (newQuantity < 1) newQuantity = 1;
    input.value = newQuantity;
    updateCartItem(index, newQuantity);
}

function updateCartItem(index, quantity) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="update_quantity">
        <input type="hidden" name="index" value="${index}">
        <input type="hidden" name="quantity" value="${quantity}">
    `;
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include 'includes/footer.php'; ?>

