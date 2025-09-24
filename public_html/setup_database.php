<?php
require_once 'config/database.php';

try {
    // Verificar se a tabela users existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        echo "Criando tabela users...\n";
        
        // Criar tabela users
        $createTable = "
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'aluno', 'revendedor') DEFAULT 'aluno',
            phone VARCHAR(20),
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $pdo->exec($createTable);
        echo "Tabela users criada com sucesso!\n";
    } else {
        echo "Tabela users já existe.\n";
    }
    
    // Verificar se existem usuários
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    
    if ($userCount == 0) {
        echo "Inserindo usuários padrão...\n";
        
        // Inserir usuários padrão
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@saberon.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'phone' => '(11) 99999-9999'
            ],
            [
                'name' => 'Maria Inês Franca Porfirio',
                'email' => 'aluno@saberon.com',
                'password' => password_hash('aluno123', PASSWORD_DEFAULT),
                'role' => 'aluno',
                'phone' => '(11) 99999-8888'
            ],
            [
                'name' => 'João Revendedor',
                'email' => 'revendedor@saberon.com',
                'password' => password_hash('revendedor123', PASSWORD_DEFAULT),
                'role' => 'revendedor',
                'phone' => '(11) 99999-7777'
            ]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($users as $user) {
            $stmt->execute([
                $user['name'],
                $user['email'],
                $user['password'],
                $user['role'],
                $user['phone']
            ]);
            echo "Usuário criado: " . $user['email'] . " (senha: " . ($user['role'] === 'admin' ? 'admin123' : $user['role'] . '123') . ")\n";
        }
    } else {
        echo "Já existem $userCount usuários no banco.\n";
        
        // Listar usuários existentes
        $stmt = $pdo->query("SELECT name, email, role FROM users");
        $users = $stmt->fetchAll();
        
        echo "\nUsuários existentes:\n";
        foreach ($users as $user) {
            echo "- {$user['name']} ({$user['email']}) - {$user['role']}\n";
        }
    }
    
    echo "\nSetup do banco concluído!\n";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
?>
