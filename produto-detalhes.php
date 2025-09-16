<?php
require_once 'config.php';
require_once 'database.php';

if (!isset($_GET['id'])) {
    echo '<div class="alert alert-danger">Produto não encontrado.</div>';
    exit;
}

$db = new Database();
$produto = $db->getProduto($_GET['id']);
$opcoes = $db->getOpcoesProduto($_GET['id']);

if (!$produto) {
    echo '<div class="alert alert-danger">Produto não encontrado.</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-6">
        <div style="height: 300px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
            <?php if ($produto['imagem']): ?>
                <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
                     alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                     style="max-width: 100%; max-height: 100%; object-fit: cover; border-radius: 10px;">
            <?php else: ?>
                <i class="fas fa-hamburger fa-5x text-muted"></i>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <h3 class="text-danger"><?php echo htmlspecialchars($produto['nome']); ?></h3>
        <p class="text-muted"><?php echo htmlspecialchars($produto['descricao']); ?></p>
        
        <form id="addToCartForm">
            <input type="hidden" id="productId" value="<?php echo $produto['id']; ?>">
            
            <!-- Quantidade -->
            <div class="mb-3">
                <label class="form-label"><strong>Qtd:</strong></label>
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-outline-danger" onclick="changeQuantity(-1)">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" id="quantity" class="form-control mx-2 text-center" value="1" min="1" style="width: 80px;">
                    <button type="button" class="btn btn-outline-success" onclick="changeQuantity(1)">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            
            <!-- Valor -->
            <div class="mb-3">
                <h4 class="text-success">Valor: <span id="totalPrice"><?php echo formatPrice($produto['preco']); ?></span></h4>
            </div>
            
            <!-- Opções Extras -->
            <?php if (!empty($opcoes)): ?>
            <div class="mb-3">
                <label class="form-label"><strong>Personalize seu produto:</strong></label>
                <div class="alert alert-warning">
                    <small>Toque para abrir/fechar as opções abaixo</small>
                </div>
                
                <div class="accordion" id="optionsAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#extraOptions">
                                <i class="fas fa-plus-circle me-2"></i> EXTRA
                            </button>
                        </h2>
                        <div id="extraOptions" class="accordion-collapse collapse" data-bs-parent="#optionsAccordion">
                            <div class="accordion-body">
                                <?php foreach ($opcoes as $opcao): ?>
                                <div class="form-check">
                                    <input class="form-check-input option-checkbox" type="checkbox" 
                                           value="<?php echo $opcao['id']; ?>" 
                                           data-price="<?php echo $opcao['preco']; ?>"
                                           data-name="<?php echo htmlspecialchars($opcao['nome']); ?>"
                                           id="option<?php echo $opcao['id']; ?>">
                                    <label class="form-check-label" for="option<?php echo $opcao['id']; ?>">
                                        <?php echo htmlspecialchars($opcao['nome']); ?> 
                                        <span class="text-success">(+<?php echo formatPrice($opcao['preco']); ?>)</span>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Observações -->
            <div class="mb-3">
                <div class="accordion" id="observationsAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#observations">
                                <i class="fas fa-comment me-2"></i> Observações
                            </button>
                        </h2>
                        <div id="observations" class="accordion-collapse collapse" data-bs-parent="#observationsAccordion">
                            <div class="accordion-body">
                                <textarea class="form-control" id="productObservations" rows="3" 
                                          placeholder="Alguma observação especial para este produto?"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Valor Total e Botão -->
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-success mb-0">Valor: <span id="finalPrice"><?php echo formatPrice($produto['preco']); ?></span></h4>
                <button type="button" class="btn btn-danger btn-lg" onclick="addProductToCart()">
                    <i class="fas fa-plus"></i> ADICIONAR AO PEDIDO
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const basePrice = <?php echo $produto['preco']; ?>;

function changeQuantity(change) {
    const quantityInput = document.getElementById('quantity');
    let newQuantity = parseInt(quantityInput.value) + change;
    if (newQuantity < 1) newQuantity = 1;
    quantityInput.value = newQuantity;
    updatePrice();
}

function updatePrice() {
    const quantity = parseInt(document.getElementById('quantity').value);
    let totalPrice = basePrice;
    
    // Adicionar preço das opções selecionadas
    document.querySelectorAll('.option-checkbox:checked').forEach(checkbox => {
        totalPrice += parseFloat(checkbox.dataset.price);
    });
    
    const finalTotal = totalPrice * quantity;
    
    document.getElementById('totalPrice').textContent = 'R$ ' + totalPrice.toFixed(2).replace('.', ',');
    document.getElementById('finalPrice').textContent = 'R$ ' + finalTotal.toFixed(2).replace('.', ',');
}

function addProductToCart() {
    const productId = document.getElementById('productId').value;
    const quantity = parseInt(document.getElementById('quantity').value);
    const observations = document.getElementById('productObservations').value;
    
    // Coletar opções selecionadas
    const selectedOptions = [];
    document.querySelectorAll('.option-checkbox:checked').forEach(checkbox => {
        selectedOptions.push({
            id: checkbox.value,
            name: checkbox.dataset.name,
            price: parseFloat(checkbox.dataset.price)
        });
    });
    
    $.post('api/add-to-cart.php', {
        product_id: productId,
        quantity: quantity,
        options: selectedOptions,
        observations: observations
    }, function(response) {
        if (response.success) {
            updateCartCount();
            $('#productModal').modal('hide');
            
            // Mostrar notificação de sucesso
            const toast = $('<div class="toast position-fixed top-0 end-0 m-3" style="z-index: 9999;">' +
                '<div class="toast-header bg-success text-white">' +
                '<strong class="me-auto">Sucesso!</strong>' +
                '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>' +
                '</div>' +
                '<div class="toast-body">Produto adicionado ao carrinho!</div>' +
                '</div>');
            
            $('body').append(toast);
            toast.toast('show');
            
            setTimeout(() => toast.remove(), 3000);
        } else {
            alert('Erro ao adicionar produto: ' + response.message);
        }
    }, 'json');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Atualizar preço quando opções mudarem
    document.querySelectorAll('.option-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updatePrice);
    });
    
    // Atualizar preço quando quantidade mudar
    document.getElementById('quantity').addEventListener('input', updatePrice);
});
</script>

