<?php
require_once 'config.php';
require_once 'database.php';

$pageTitle = 'Meus Pedidos';

// Verificar se está logado
if (!isClientLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$pedidos = $db->getPedidos($_SESSION['client_id']);
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4" style="color: var(--dark-color);">
            <i class="fas fa-list"></i> Meus Pedidos
        </h1>
        
        <?php if (empty($pedidos)): ?>
        <div class="text-center">
            <div class="alert alert-info">
                <i class="fas fa-info-circle fa-3x mb-3"></i>
                <h4>Você ainda não fez nenhum pedido</h4>
                <p>Que tal experimentar nossos deliciosos lanches?</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-hamburger"></i> Ver Menu
                </a>
            </div>
        </div>
        <?php else: ?>
        
        <div class="alert alert-warning text-center mb-4">
            <strong>Mostrando <?php echo count($pedidos); ?> pedidos recentes</strong>
        </div>
        
        <?php foreach ($pedidos as $pedido): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h5 class="text-danger mb-1">
                            <?php echo date('d/m/Y H:i', strtotime($pedido['data_hora'])); ?> - 
                            Pedido <?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                        </h5>
                        <span class="order-status status-<?php echo $pedido['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>Valor Total:</strong><br>
                        <span class="h5 text-success"><?php echo formatPrice($pedido['valor_total']); ?></span>
                    </div>
                    <div class="col-md-4">
                        <?php if (!empty($pedido['endereco_entrega'])): ?>
                        <strong>Endereço:</strong><br>
                        <small class="text-muted"><?php echo htmlspecialchars($pedido['endereco_entrega']); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2 text-end">
                        <button class="btn btn-outline-primary btn-sm" 
                                onclick="viewOrderDetails(<?php echo $pedido['id']; ?>)">
                            <i class="fas fa-eye"></i> Detalhes
                        </button>
                        
                        <?php if ($pedido['status'] == 'entregue'): ?>
                        <br><br>
                        <button class="btn btn-outline-warning btn-sm mt-1" 
                                onclick="rateOrder(<?php echo $pedido['id']; ?>)">
                            <i class="fas fa-star"></i> Avaliar
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php endif; ?>
    </div>
</div>

<!-- Modal de Detalhes do Pedido -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-color);">
                <h5 class="modal-title">Detalhes do Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsBody">
                <!-- Conteúdo carregado via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Modal de Avaliação -->
<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-color);">
                <h5 class="modal-title">Avaliar Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ratingForm">
                    <input type="hidden" id="ratingOrderId">
                    
                    <div class="mb-3 text-center">
                        <label class="form-label">Como foi seu pedido?</label>
                        <div class="rating-stars">
                            <i class="fas fa-star star" data-rating="1"></i>
                            <i class="fas fa-star star" data-rating="2"></i>
                            <i class="fas fa-star star" data-rating="3"></i>
                            <i class="fas fa-star star" data-rating="4"></i>
                            <i class="fas fa-star star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="rating" name="rating" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comentário (opcional)</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" 
                                  placeholder="Conte-nos sobre sua experiência..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="submitRating()">Enviar Avaliação</button>
            </div>
        </div>
    </div>
</div>

<style>
.rating-stars {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
}

.rating-stars .star {
    margin: 0 5px;
    transition: color 0.2s;
}

.rating-stars .star:hover,
.rating-stars .star.active {
    color: #ffc107;
}
</style>

<script>
function viewOrderDetails(orderId) {
    $('#orderDetailsBody').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
    $('#orderDetailsModal').modal('show');
    
    $.get('api/order-details.php?id=' + orderId, function(data) {
        $('#orderDetailsBody').html(data);
    });
}

function rateOrder(orderId) {
    $('#ratingOrderId').val(orderId);
    $('#ratingModal').modal('show');
}

// Sistema de avaliação por estrelas
$(document).ready(function() {
    $('.star').on('click', function() {
        const rating = $(this).data('rating');
        $('#rating').val(rating);
        
        $('.star').removeClass('active');
        for (let i = 1; i <= rating; i++) {
            $(`.star[data-rating="${i}"]`).addClass('active');
        }
    });
    
    $('.star').on('mouseenter', function() {
        const rating = $(this).data('rating');
        $('.star').removeClass('active');
        for (let i = 1; i <= rating; i++) {
            $(`.star[data-rating="${i}"]`).addClass('active');
        }
    });
    
    $('.rating-stars').on('mouseleave', function() {
        const currentRating = $('#rating').val();
        $('.star').removeClass('active');
        for (let i = 1; i <= currentRating; i++) {
            $(`.star[data-rating="${i}"]`).addClass('active');
        }
    });
});

function submitRating() {
    const orderId = $('#ratingOrderId').val();
    const rating = $('#rating').val();
    const comment = $('#comment').val();
    
    if (!rating) {
        alert('Por favor, selecione uma avaliação!');
        return;
    }
    
    $.post('api/submit-rating.php', {
        order_id: orderId,
        rating: rating,
        comment: comment
    }, function(response) {
        if (response.success) {
            $('#ratingModal').modal('hide');
            alert('Avaliação enviada com sucesso!');
            location.reload();
        } else {
            alert('Erro ao enviar avaliação: ' + response.message);
        }
    }, 'json');
}
</script>

<?php include 'includes/footer.php'; ?>

