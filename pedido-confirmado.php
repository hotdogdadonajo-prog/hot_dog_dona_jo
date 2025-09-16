<?php
require_once 'config.php';
require_once 'database.php';

$pageTitle = 'Pedido Confirmado';

if (!isset($_GET['numero'])) {
    redirect('index.php');
}

$numeroPedido = sanitize($_GET['numero']);
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="text-center">
            <div class="card">
                <div class="card-body p-5">
                    <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                    <h2 class="text-success mb-3">Pedido Confirmado!</h2>
                    
                    <div class="alert alert-success">
                        <h4>Número do Pedido: <strong><?php echo htmlspecialchars($numeroPedido); ?></strong></h4>
                    </div>
                    
                    <p class="lead mb-4">
                        Seu pedido foi recebido com sucesso e está sendo preparado!
                    </p>
                    
                    <div class="row text-center mb-4">
                        <div class="col-md-6">
                            <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                            <h6>Tempo de Entrega</h6>
                            <p class="text-muted">30 a 45 minutos</p>
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                            <h6>Contato</h6>
                            <p class="text-muted">(19) 3565-2511</p>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Importante:</strong> Você pode acompanhar o status do seu pedido na seção "Meus Pedidos".
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="meus-pedidos.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-list"></i> Ver Meus Pedidos
                        </a>
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="fas fa-hamburger"></i> Fazer Novo Pedido
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Confetti animation (opcional)
setTimeout(() => {
    // Simular confetti
    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.style.position = 'fixed';
        confetti.style.left = Math.random() * 100 + 'vw';
        confetti.style.top = '-10px';
        confetti.style.width = '10px';
        confetti.style.height = '10px';
        confetti.style.backgroundColor = ['#FFD700', '#DC143C', '#32CD32'][Math.floor(Math.random() * 3)];
        confetti.style.borderRadius = '50%';
        confetti.style.zIndex = '9999';
        confetti.style.pointerEvents = 'none';
        
        document.body.appendChild(confetti);
        
        confetti.animate([
            { transform: 'translateY(-10px) rotate(0deg)', opacity: 1 },
            { transform: 'translateY(100vh) rotate(360deg)', opacity: 0 }
        ], {
            duration: 3000,
            easing: 'linear'
        }).onfinish = () => confetti.remove();
    }
}, 500);
</script>

<?php include 'includes/footer.php'; ?>

