<?php
require_once 'config.php';
require_once 'database.php';

$db = new Database();
$categorias = $db->getCategorias();
$categoriaAtual = isset($_GET['categoria']) ? (int)$_GET['categoria'] : null;
$produtos = $db->getProdutos($categoriaAtual);

$pageTitle = 'Menu';
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4" style="color: var(--dark-color);">
            <i class="fas fa-hamburger"></i> Nosso Menu
        </h1>
        
        <!-- Valor do Pedido -->
        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="alert alert-warning text-center">
            <strong>Valor do Pedido: <?php echo formatPrice(calculateCartTotal($_SESSION['cart'])); ?></strong>
        </div>
        <?php else: ?>
        <div class="alert alert-warning text-center">
            <strong>Valor do Pedido: R$ 0,00</strong>
        </div>
        <?php endif; ?>
        
        <!-- Categorias -->
        <div class="text-center mb-4">
            <a href="index.php" class="category-btn <?php echo !$categoriaAtual ? 'active' : ''; ?>">
                <i class="fas fa-star"></i> Todas
            </a>
            <?php foreach ($categorias as $categoria): ?>
            <a href="index.php?categoria=<?php echo $categoria['id']; ?>" 
               class="category-btn <?php echo $categoriaAtual == $categoria['id'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($categoria['nome']); ?>
                <?php if ($categoria['nome'] == 'Promoções'): ?>
                    <i class="fas fa-star"></i>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Produtos -->
        <div class="row">
            <?php if (empty($produtos)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Nenhum produto encontrado nesta categoria.
                </div>
            </div>
            <?php else: ?>
                <?php foreach ($produtos as $produto): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card product-card h-100" onclick="viewProduct(<?php echo $produto['id']; ?>)">
                        <div class="card-img-top" style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <?php if ($produto['imagem']): ?>
                                <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
                                     alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                                     style="max-width: 100%; max-height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-hamburger fa-3x text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-danger"><?php echo htmlspecialchars($produto['nome']); ?></h5>
                            <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0"><?php echo formatPrice($produto['preco']); ?></span>
                                <button class="btn btn-primary btn-sm" onclick="event.stopPropagation(); quickAdd(<?php echo $produto['id']; ?>)">
                                    <i class="fas fa-plus"></i> Adicionar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de Produto -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-color);">
                <h5 class="modal-title" id="productModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="productModalBody">
                <!-- Conteúdo carregado via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function viewProduct(productId) {
    $('#productModalBody').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
    $('#productModal').modal('show');
    
    $.get('produto-detalhes.php?id=' + productId, function(data) {
        $('#productModalBody').html(data);
    });
}

function quickAdd(productId) {
    $.post('api/add-to-cart.php', {
        product_id: productId,
        quantity: 1,
        options: [],
        observations: ''
    }, function(response) {
        if (response.success) {
            updateCartCount();
            // Mostrar feedback visual
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Adicionado!';
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            }, 1500);
        } else {
            alert('Erro ao adicionar produto: ' + response.message);
        }
    }, 'json');
}
</script>

<?php include 'includes/footer.php'; ?>

