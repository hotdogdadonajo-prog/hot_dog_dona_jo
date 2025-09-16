<?php
require_once 'config.php';

// Classe para gerenciar autenticação
class Auth {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getConnection();
    }
    
    // Login do administrador
    public function loginAdmin($email, $senha) {
        $stmt = $this->pdo->prepare("SELECT id, nome, senha FROM administradores WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($senha, $admin['senha'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nome'] = $admin['nome'];
            return true;
        }
        return false;
    }
    
    // Login do cliente
    public function loginClient($email, $senha) {
        $stmt = $this->pdo->prepare("SELECT id, nome, senha FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($cliente && password_verify($senha, $cliente['senha'])) {
            $_SESSION['client_id'] = $cliente['id'];
            $_SESSION['client_nome'] = $cliente['nome'];
            return true;
        }
        return false;
    }
    
    // Registro de cliente
    public function registerClient($nome, $email, $telefone, $endereco, $senha) {
        // Verificar se email já existe
        $stmt = $this->pdo->prepare("SELECT id FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return false; // Email já existe
        }
        
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO clientes (nome, email, telefone, endereco, senha) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$nome, $email, $telefone, $endereco, $senhaHash]);
    }
    
    // Logout
    public function logout() {
        session_destroy();
        return true;
    }
    
    // Obter dados do cliente logado
    public function getClientData($clientId) {
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$clientId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Obter dados do admin logado
    public function getAdminData($adminId) {
        $stmt = $this->pdo->prepare("SELECT * FROM administradores WHERE id = ?");
        $stmt->execute([$adminId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Processar ações de autenticação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'login_admin':
                $email = sanitize($_POST['email']);
                $senha = $_POST['senha'];
                
                if ($auth->loginAdmin($email, $senha)) {
                    redirect('admin/dashboard.php');
                } else {
                    $error = "Email ou senha incorretos.";
                }
                break;
                
            case 'login_client':
                $email = sanitize($_POST['email']);
                $senha = $_POST['senha'];
                
                if ($auth->loginClient($email, $senha)) {
                    redirect('index.php');
                } else {
                    $error = "Email ou senha incorretos.";
                }
                break;
                
            case 'register_client':
                $nome = sanitize($_POST['nome']);
                $email = sanitize($_POST['email']);
                $telefone = sanitize($_POST['telefone']);
                $endereco = sanitize($_POST['endereco']);
                $senha = $_POST['senha'];
                
                if ($auth->registerClient($nome, $email, $telefone, $endereco, $senha)) {
                    $success = "Cadastro realizado com sucesso! Faça login.";
                } else {
                    $error = "Erro no cadastro. Email pode já estar em uso.";
                }
                break;
                
            case 'logout':
                $auth->logout();
                redirect('index.php');
                break;
        }
    }
}
?>

