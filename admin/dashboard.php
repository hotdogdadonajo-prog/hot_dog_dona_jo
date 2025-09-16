<?php
require_once '../config.php';
require_once '../database.php';

// Verificar se está logado como admin
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$pageTitle = 'Dashboard';

// Estatísticas
$totalPedidos = count($db->getPedidos());
$pedidosPendentes = count($db->getPedidos(null, 'pendente'));
$pedidosConfirmados = count($db->getPedidos(null, 'confirmado'));
$pedidosEntregues = count($db->getPedidos(null, 'entregue'));

$totalProdutos = count($db->getProdutos(null, false));
$totalCategorias = count($db->getCategorias(false));

// Pedidos recentes
$pedidosRecentes = array_slice($db->getPedidos(), 0, 10);

// Calcular receita do dia
$hoje = date('Y-m-d');
$pedidosHoje = $db->getPedidos();
$receitaHoje = 0;
foreach ($pedidosHoje as $pedido) {
    if (date('Y-m-d', strtotime($pedido['data_hora'])) == $hoje && $pedido['status'] != 'cancelado') {
        $receitaHoje += $pedido['valor_total'];
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Estatísticas -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                <h3><?php echo $totalPedidos; ?></h3>
                <p class="mb-0">Total de Pedidos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <h3><?php echo $pedidosPendentes; ?></h3>
                <p class="mb-0">Pedidos Pendentes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-hamburger fa-2x mb-2"></i>
                <h3><?php echo $totalProdutos; ?></h3>
                <p class="mb-0">Produtos Cadastrados</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                <h3><?php echo formatPrice($receitaHoje); ?></h3>
                <p class="mb-0">Receita Hoje</p>
            </div>
        </div>
    </div>
</div>

<!-- Status dos Pedidos -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Status dos Pedidos</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-warning"><?php echo $pedidosPendentes; ?></h4>
                            <small>Pendentes</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-info"><?php echo $pedidosConfirmados; ?></h4>
                            <small>Confirmados</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-success"><?php echo $pedidosEntregues; ?></h4>
                            <small>Entregues</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-primary"><?php echo $totalCategorias; ?></h4>
                            <small>Categorias</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informações do Sistema</h5>
            </div>
            <div class="card-body">
                <p><strong>Data/Hora:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
                <p><strong>Último Pedido:</strong> 
                    <?php if (!empty($pedidosRecentes)): ?>
                        <?php echo date('d/m/Y H:i', strtotime($pedidosRecentes[0]['data_hora'])); ?>
                    <?php else: ?>
                        Nenhum pedido ainda
                    <?php endif; ?>
                </p>
                <p><strong>Status do Sistema:</strong> <span class="text-success">Online</span></p>
                <p><strong>Versão:</strong> 1.0.0</p>
            </div>
        </div>
    </div>
</div>

<!-- Pedidos Recentes -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> Pedidos Recentes</h5>
                <a href="pedidos.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-eye"></i> Ver Todos
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($pedidosRecentes)): ?>
                <div class="text-center text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Nenhum pedido encontrado</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Cliente</th>
                                <th>Data/Hora</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidosRecentes as $pedido): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($pedido['numero_pedido']); ?></strong></td>
                                <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($pedido['data_hora'])); ?></td>
                                <td><?php echo formatPrice($pedido['valor_total']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $pedido['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($pedido['status'] == 'pendente'): ?>
                                    <button class="btn btn-sm btn-success" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'confirmado')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

