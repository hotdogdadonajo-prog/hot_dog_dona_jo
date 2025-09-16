<?php
require_once 'config.php';

// Classe para operações do banco de dados
class Database {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getConnection();
    }
    
    // CATEGORIAS
    public function getCategorias($ativo = true) {
        $sql = "SELECT * FROM categorias";
        if ($ativo) {
            $sql .= " WHERE ativo = 1";
        }
        $sql .= " ORDER BY nome";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCategoria($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // PRODUTOS
    public function getProdutos($categoriaId = null, $ativo = true) {
        $sql = "SELECT p.*, c.nome as categoria_nome FROM produtos p 
                LEFT JOIN categorias c ON p.id_categoria = c.id";
        $params = [];
        
        $conditions = [];
        if ($ativo) {
            $conditions[] = "p.ativo = 1";
        }
        if ($categoriaId) {
            $conditions[] = "p.id_categoria = ?";
            $params[] = $categoriaId;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY p.nome";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProduto($id) {
        $stmt = $this->pdo->prepare("SELECT p.*, c.nome as categoria_nome FROM produtos p 
                                    LEFT JOIN categorias c ON p.id_categoria = c.id 
                                    WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getOpcoesProduto($produtoId) {
        $stmt = $this->pdo->prepare("SELECT * FROM opcoes_produto WHERE id_produto = ? AND ativo = 1 ORDER BY nome");
        $stmt->execute([$produtoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // PEDIDOS
    public function criarPedido($dadosPedido) {
        try {
            $this->pdo->beginTransaction();
            
            // Gerar número único do pedido
            do {
                $numeroPedido = generateOrderNumber();
                $stmt = $this->pdo->prepare("SELECT id FROM pedidos WHERE numero_pedido = ?");
                $stmt->execute([$numeroPedido]);
            } while ($stmt->fetch());
            
            // Inserir pedido
            $stmt = $this->pdo->prepare("INSERT INTO pedidos (numero_pedido, id_cliente, valor_total, endereco_entrega, observacoes, nome_cliente, telefone_cliente) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $numeroPedido,
                $dadosPedido['id_cliente'],
                $dadosPedido['valor_total'],
                $dadosPedido['endereco_entrega'],
                $dadosPedido['observacoes'],
                $dadosPedido['nome_cliente'],
                $dadosPedido['telefone_cliente']
            ]);
            
            $pedidoId = $this->pdo->lastInsertId();
            
            // Inserir itens do pedido
            foreach ($dadosPedido['itens'] as $item) {
                $stmt = $this->pdo->prepare("INSERT INTO itens_pedido (id_pedido, id_produto, nome_produto, quantidade, preco_unitario, observacoes) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $pedidoId,
                    $item['id_produto'],
                    $item['nome_produto'],
                    $item['quantidade'],
                    $item['preco_unitario'],
                    $item['observacoes']
                ]);
                
                $itemPedidoId = $this->pdo->lastInsertId();
                
                // Inserir opções do item
                if (isset($item['opcoes'])) {
                    foreach ($item['opcoes'] as $opcao) {
                        $stmt = $this->pdo->prepare("INSERT INTO itens_pedido_opcoes (id_item_pedido, id_opcao_produto, nome_opcao, preco_opcao) VALUES (?, ?, ?, ?)");
                        $stmt->execute([
                            $itemPedidoId,
                            $opcao['id_opcao_produto'],
                            $opcao['nome_opcao'],
                            $opcao['preco_opcao']
                        ]);
                    }
                }
            }
            
            $this->pdo->commit();
            return $numeroPedido;
            
        } catch (Exception $e) {
            $this->pdo->rollback();
            throw $e;
        }
    }
    
    public function getPedidos($clienteId = null, $status = null) {
        $sql = "SELECT * FROM pedidos";
        $params = [];
        $conditions = [];
        
        if ($clienteId) {
            $conditions[] = "id_cliente = ?";
            $params[] = $clienteId;
        }
        
        if ($status) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY data_hora DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPedido($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getItensPedido($pedidoId) {
        $stmt = $this->pdo->prepare("SELECT * FROM itens_pedido WHERE id_pedido = ?");
        $stmt->execute([$pedidoId]);
        $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Buscar opções de cada item
        foreach ($itens as &$item) {
            $stmt = $this->pdo->prepare("SELECT * FROM itens_pedido_opcoes WHERE id_item_pedido = ?");
            $stmt->execute([$item['id']]);
            $item['opcoes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $itens;
    }
    
    public function atualizarStatusPedido($pedidoId, $status) {
        $stmt = $this->pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $pedidoId]);
    }
    
    // CONFIGURAÇÕES
    public function getConfiguracao($chave) {
        $stmt = $this->pdo->prepare("SELECT valor FROM configuracoes WHERE chave = ?");
        $stmt->execute([$chave]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['valor'] : null;
    }
    
    public function getConfiguracoes() {
        $stmt = $this->pdo->prepare("SELECT * FROM configuracoes ORDER BY chave");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // ADMIN - CRUD PRODUTOS
    public function adicionarProduto($nome, $descricao, $preco, $categoriaId, $imagem = null) {
        $stmt = $this->pdo->prepare("INSERT INTO produtos (nome, descricao, preco, id_categoria, imagem) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$nome, $descricao, $preco, $categoriaId, $imagem]);
    }
    
    public function atualizarProduto($id, $nome, $descricao, $preco, $categoriaId, $imagem = null) {
        if ($imagem) {
            $stmt = $this->pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, id_categoria = ?, imagem = ? WHERE id = ?");
            return $stmt->execute([$nome, $descricao, $preco, $categoriaId, $imagem, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, id_categoria = ? WHERE id = ?");
            return $stmt->execute([$nome, $descricao, $preco, $categoriaId, $id]);
        }
    }
    
    public function deletarProduto($id) {
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // ADMIN - CRUD CATEGORIAS
    public function adicionarCategoria($nome) {
        $stmt = $this->pdo->prepare("INSERT INTO categorias (nome) VALUES (?)");
        return $stmt->execute([$nome]);
    }
    
    public function atualizarCategoria($id, $nome) {
        $stmt = $this->pdo->prepare("UPDATE categorias SET nome = ? WHERE id = ?");
        return $stmt->execute([$nome, $id]);
    }
    
    public function deletarCategoria($id) {
        $stmt = $this->pdo->prepare("UPDATE categorias SET ativo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>

