<?php
require_once '../config.php';
require_once '../database.php';

if (!isset($_GET['id'])) {
    echo '<div class="alert alert-danger">Pedido não encontrado.</div>';
    exit;
}

$db = new Database();
$pedidoId = (int)$_GET['id'];
$pedido = $db->getPedido($pedidoId);
$itens = $db->getItensPedido($pedidoId);

if (!$pedido) {
    echo '<div class="alert alert-danger">Pedido não encontrado.</div>';
    exit;
}

// Verificar se o pedido pertence ao cliente logado (se não for admin)
if (!isAdminLoggedIn() && isClientLoggedIn() && $pedido['id_cliente'] != $_SESSION['client_id']) {
    echo '<div class="alert alert-danger">Acesso negado.</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-6">
        <h5>Informações do Pedido</h5>
        <table class="table table-borderless">
            <tr>
                <td><strong>Número:</strong></td>
                <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
            </tr>
            <tr>
                <td><strong>Data/Hora:</strong></td>
                <td><?php echo date('d/m/Y H:i', strtotime($pedido['data_hora'])); ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td>
                    <span class="order-status status-<?php echo $pedido['status']; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Cliente:</strong></td>
                <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
            </tr>
            <tr>
                <td><strong>Telefone:</strong></td>
                <td><?php echo htmlspecialchars($pedido['telefone_cliente']); ?></td>
            </tr>
        </table>
    </div>
    <div class="col-md-6">
        <h5>Endereço de Entrega</h5>
        <p><?php echo htmlspecialchars($pedido['endereco_entrega']); ?></p>
        
        <?php if (!empty($pedido['observacoes'])): ?>
        <h5>Observações</h5>
        <p><?php echo htmlspecialchars($pedido['observacoes']); ?></p>
        <?php endif; ?>
    </div>
</div>

<hr>

<h5>Itens do Pedido</h5>
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($itens as $item): ?>
            <tr>
                <td>
                    <strong><?php echo htmlspecialchars($item['nome_produto']); ?></strong>
                    
                    <?php if (!empty($item['opcoes'])): ?>
                    <br><small class="text-success">
                        <?php foreach ($item['opcoes'] as $opcao): ?>
                            + <?php echo htmlspecialchars($opcao['nome_opcao']); ?> (<?php echo formatPrice($opcao['preco_opcao']); ?>)<br>
                        <?php endforeach; ?>
                    </small>
                    <?php endif; ?>
                    
                    <?php if (!empty($item['observacoes'])): ?>
                    <br><small class="text-muted"><strong>Obs:</strong> <?php echo htmlspecialchars($item['observacoes']); ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo $item['quantidade']; ?></td>
                <td><?php echo formatPrice($item['preco_unitario']); ?></td>
                <td>
                    <?php 
                    $itemTotal = $item['preco_unitario'] * $item['quantidade'];
                    foreach ($item['opcoes'] as $opcao) {
                        $itemTotal += $opcao['preco_opcao'] * $item['quantidade'];
                    }
                    echo formatPrice($itemTotal);
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total do Pedido:</th>
                <th><?php echo formatPrice($pedido['valor_total']); ?></th>
            </tr>
        </tfoot>
    </table>
</div>

