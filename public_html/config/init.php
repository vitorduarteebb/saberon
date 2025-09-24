<?php
// Inicialização do sistema
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir configuração do banco
require_once __DIR__ . '/database.php';

// Função para verificar login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Função para verificar se é admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Função para fazer login
function login($email, $password) {
    global $pdo;
    
    try {
        error_log("Tentativa de login para: " . $email);
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            error_log("Usuário não encontrado: " . $email);
            return false;
        }
        
        error_log("Usuário encontrado: " . $user['name']);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            error_log("Login bem-sucedido para: " . $email);
            return true;
        } else {
            error_log("Senha incorreta para: " . $email);
            return false;
        }
    } catch (Exception $e) {
        error_log("Erro na função login: " . $e->getMessage());
        return false;
    }
}

// Função para fazer logout
function logout() {
    session_destroy();
    header('Location: login-vitrine.php');
    exit;
}

// Função para obter dados do usuário atual
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}
?>
