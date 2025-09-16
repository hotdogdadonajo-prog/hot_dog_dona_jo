<?php
require_once '../config.php';
require_once '../database.php';

// Verificar se está logado como admin
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$pageTitle = 'Gerenciar Pedidos';

// Filtros
$statusFiltro = isset($_GET['status']) ? $_GET['status'] : null;
$pedidos = $db->getPedidos(null, $statusFiltro);

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $pedidoId = (int)$_POST['pedido_id'];
        $novoStatus = sanitize($_POST['novo_status']);
        
        if ($db->atualizarStatusPedido($pedidoId, $novoStatus)) {
            $success = "Status do pedido atualizado com sucesso!";
        } else {
            $error = "Erro ao atualizar status do pedido.";
        }
        
        // Recarregar pedidos
        $pedidos = $db->getPedidos(null, $statusFiltro);
    }
}
?>

<?php include 'includes/header.php'; ?>

<?php if (isset($success)): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">Filtrar Pedidos</h5>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-2">
                    <a href="pedidos.php" class="btn btn-outline-secondary btn-sm <?php echo !$statusFiltro ? 'active' : ''; ?>">
                        Todos
                    </a>
                    <a href="pedidos.php?status=pendente" class="btn btn-outline-warning btn-sm <?php echo $statusFiltro == 'pendente' ? 'active' : ''; ?>">
                        Pendentes
                    </a>
                    <a href="pedidos.php?status=confirmado" class="btn btn-outline-info btn-sm <?php echo $statusFiltro == 'confirmado' ? 'active' : ''; ?>">
                        Confirmados
                    </a>
                    <a href="pedidos.php?status=preparando" class="btn btn-outline-primary btn-sm <?php echo $statusFiltro == 'preparando' ? 'active' : ''; ?>">
                        Preparando
                    </a>
                    <a href="pedidos.php?status=entregue" class="btn btn-outline-success btn-sm <?php echo $statusFiltro == 'entregue' ? 'active' : ''; ?>">
                        Entregues
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Pedidos -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-shopping-cart"></i> 
            Pedidos <?php echo $statusFiltro ? '(' . ucfirst($statusFiltro) . ')' : ''; ?>
            <span class="badge bg-primary"><?php echo count($pedidos); ?></span>
        </h5>
    </div>
    <div class="card-body">
        <?php if (empty($pedidos)): ?>
        <div class="text-center text-muted">
            <i class="fas fa-inbox fa-3x mb-3"></i>
            <p>Nenhum pedido encontrado</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover" id="orders-table">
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
                    <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($pedido['numero_pedido']); ?></strong>
                        </td>
                        <td>
                            <div>
                                <strong><?php echo htmlspecialchars($pedido['nome_cliente']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($pedido['telefone_cliente']); ?></small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <?php echo date('d/m/Y', strtotime($pedido['data_hora'])); ?><br>
                                <small class="text-muted"><?php echo date('H:i', strtotime($pedido['data_hora'])); ?></small>
                            </div>
                        </td>
                        <td>
                            <strong><?php echo formatPrice($pedido['valor_total']); ?></strong>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $pedido['status']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <?php if ($pedido['status'] != 'entregue' && $pedido['status'] != 'cancelado'): ?>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown" title="Alterar Status">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <?php if ($pedido['status'] == 'pendente'): ?>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'confirmado')">
                                            <i class="fas fa-check text-info"></i> Confirmar
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'cancelado')">
                                            <i class="fas fa-times text-danger"></i> Cancelar
                                        </a></li>
                                        <?php endif; ?>
                                        
                                        <?php if ($pedido['status'] == 'confirmado'): ?>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'preparando')">
                                            <i class="fas fa-fire text-warning"></i> Preparando
                                        </a></li>
                                        <?php endif; ?>
                                        
                                        <?php if ($pedido['status'] == 'preparando'): ?>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'saiu_entrega')">
                                            <i class="fas fa-truck text-primary"></i> Saiu para Entrega
                                        </a></li>
                                        <?php endif; ?>
                                        
                                        <?php if ($pedido['status'] == 'saiu_entrega'): ?>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus(<?php echo $pedido['id']; ?>, 'entregue')">
                                            <i class="fas fa-check-circle text-success"></i> Entregue
                                        </a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para atualizar status -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Atualizar Status do Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="pedido_id" id="modal_pedido_id">
                    
                    <div class="mb-3">
                        <label for="novo_status" class="form-label">Novo Status</label>
                        <select class="form-select" name="novo_status" id="novo_status" required>
                            <option value="pendente">Pendente</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="preparando">Preparando</option>
                            <option value="saiu_entrega">Saiu para Entrega</option>
                            <option value="entregue">Entregue</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Atualizar Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Criar API para atualizar status via AJAX
function updateOrderStatus(orderId, status) {
    if (confirm('Confirmar alteração de status?')) {
        // Criar formulário e submeter
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="pedido_id" value="${orderId}">
            <input type="hidden" name="novo_status" value="${status}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>

