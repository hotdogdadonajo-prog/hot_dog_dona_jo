<?php
require_once '../config.php';
require_once '../database.php';

// Verificar se está logado como admin
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$pageTitle = 'Gerenciar Produtos';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_product':
                $nome = sanitize($_POST['nome']);
                $descricao = sanitize($_POST['descricao']);
                $preco = (float)$_POST['preco'];
                $categoriaId = (int)$_POST['categoria_id'];
                
                if ($db->adicionarProduto($nome, $descricao, $preco, $categoriaId)) {
                    $success = "Produto adicionado com sucesso!";
                } else {
                    $error = "Erro ao adicionar produto.";
                }
                break;
                
            case 'edit_product':
                $id = (int)$_POST['id'];
                $nome = sanitize($_POST['nome']);
                $descricao = sanitize($_POST['descricao']);
                $preco = (float)$_POST['preco'];
                $categoriaId = (int)$_POST['categoria_id'];
                
                if ($db->atualizarProduto($id, $nome, $descricao, $preco, $categoriaId)) {
                    $success = "Produto atualizado com sucesso!";
                } else {
                    $error = "Erro ao atualizar produto.";
                }
                break;
                
            case 'delete_product':
                $id = (int)$_POST['id'];
                if ($db->deletarProduto($id)) {
                    $success = "Produto removido com sucesso!";
                } else {
                    $error = "Erro ao remover produto.";
                }
                break;
        }
    }
}

$produtos = $db->getProdutos(null, false);
$categorias = $db->getCategorias();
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

<!-- Botão Adicionar Produto -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-hamburger"></i> Produtos</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
        <i class="fas fa-plus"></i> Adicionar Produto
    </button>
</div>

<!-- Lista de Produtos -->
<div class="card">
    <div class="card-body">
        <?php if (empty($produtos)): ?>
        <div class="text-center text-muted">
            <i class="fas fa-hamburger fa-3x mb-3"></i>
            <p>Nenhum produto cadastrado</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?php echo $produto['id']; ?></td>
                        <td>
                            <div>
                                <strong><?php echo htmlspecialchars($produto['nome']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars(substr($produto['descricao'], 0, 50)); ?>...</small>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($produto['categoria_nome']); ?></td>
                        <td><strong><?php echo formatPrice($produto['preco']); ?></strong></td>
                        <td>
                            <?php if ($produto['ativo']): ?>
                                <span class="badge bg-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="editProduct(<?php echo htmlspecialchars(json_encode($produto)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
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

<!-- Modal Produto -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="productForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalTitle">Adicionar Produto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="productAction" value="add_product">
                    <input type="hidden" name="id" id="productId">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome do Produto</label>
                                <input type="text" class="form-control" name="nome" id="productName" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="preco" class="form-label">Preço</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control" name="preco" id="productPrice" 
                                           step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoria</label>
                        <select class="form-select" name="categoria_id" id="productCategory" required>
                            <option value="">Selecione uma categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>">
                                <?php echo htmlspecialchars($categoria['nome']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao" id="productDescription" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="productSubmitBtn">Adicionar Produto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editProduct(produto) {
    document.getElementById('productModalTitle').textContent = 'Editar Produto';
    document.getElementById('productAction').value = 'edit_product';
    document.getElementById('productId').value = produto.id;
    document.getElementById('productName').value = produto.nome;
    document.getElementById('productPrice').value = produto.preco;
    document.getElementById('productCategory').value = produto.id_categoria;
    document.getElementById('productDescription').value = produto.descricao;
    document.getElementById('productSubmitBtn').textContent = 'Atualizar Produto';
    
    new bootstrap.Modal(document.getElementById('productModal')).show();
}

// Reset modal quando fechar
document.getElementById('productModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('productForm').reset();
    document.getElementById('productModalTitle').textContent = 'Adicionar Produto';
    document.getElementById('productAction').value = 'add_product';
    document.getElementById('productId').value = '';
    document.getElementById('productSubmitBtn').textContent = 'Adicionar Produto';
});
</script>

<?php include 'includes/footer.php'; ?>

