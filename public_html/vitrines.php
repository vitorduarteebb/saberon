<?php
require_once 'config/init.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Verificar se é admin
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

// Dados do usuário
$user = [
    'name' => $_SESSION['user_name'],
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role']
];

// Processar salvamento de nova vitrine
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_vitrine') {
    $nome = trim($_POST['nome'] ?? '');
    if ($nome) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vitrines (name, status) VALUES (?, 'draft')");
            $stmt->execute([$nome]);
            $_SESSION['success_message'] = "Vitrine '{$nome}' criada com sucesso!";
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao criar vitrine: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Nome da vitrine é obrigatório!";
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar salvamento de novo produto
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_product') {
    $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
    $produto_nome = trim($_POST['produto_nome'] ?? '');
    
    if ($vitrine_id && $produto_nome) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vitrine_produtos (vitrine_id, produto_nome, produto_tipo, conteudos_count, status) VALUES (?, ?, 'Produto', 0, 'published')");
            $stmt->execute([$vitrine_id, $produto_nome]);
            $_SESSION['success_message'] = "Produto '{$produto_nome}' adicionado com sucesso!";
            // Atualizar cache da área do aluno
            clearStudentAreaCache();
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao criar produto: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Vitrine e nome do produto são obrigatórios!";
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar atualização de status
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $item_id = (int)($_POST['item_id'] ?? 0);
    $item_type = $_POST['item_type'] ?? ''; // 'vitrine' ou 'produto'
    $status = $_POST['status'] ?? '';
    
    if ($item_id && $item_type && $status) {
        try {
            if ($item_type === 'vitrine') {
                $stmt = $pdo->prepare("UPDATE vitrines SET status = ? WHERE id = ?");
            } else {
                $stmt = $pdo->prepare("UPDATE vitrine_produtos SET status = ? WHERE id = ?");
            }
            $stmt->execute([$status, $item_id]);
            $_SESSION['success_message'] = "Status atualizado com sucesso!";
            // Atualizar cache da área do aluno
            clearStudentAreaCache();
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao atualizar status: " . $e->getMessage();
        }
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar duplicação de produto
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'duplicate_product') {
    $produto_id = (int)($_POST['produto_id'] ?? 0);
    
    if ($produto_id) {
        try {
            // Buscar dados do produto original
            $stmt = $pdo->prepare("SELECT * FROM vitrine_produtos WHERE id = ?");
            $stmt->execute([$produto_id]);
            $produto_original = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($produto_original) {
                // Criar cópia do produto
                $stmt = $pdo->prepare("INSERT INTO vitrine_produtos (vitrine_id, produto_nome, produto_tipo, conteudos_count, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $produto_original['vitrine_id'],
                    $produto_original['produto_nome'] . ' (Cópia)',
                    $produto_original['produto_tipo'],
                    $produto_original['conteudos_count'],
                    'draft' // Status como rascunho
                ]);
                $_SESSION['success_message'] = "Produto duplicado com sucesso!";
            } else {
                $_SESSION['error_message'] = "Produto não encontrado!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao duplicar produto: " . $e->getMessage();
        }
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar exclusão de produto
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'delete_product') {
    $produto_id = (int)($_POST['produto_id'] ?? 0);
    
    if ($produto_id) {
        try {
            // Buscar nome do produto antes de deletar
            $stmt = $pdo->prepare("SELECT produto_nome FROM vitrine_produtos WHERE id = ?");
            $stmt->execute([$produto_id]);
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($produto) {
                // Deletar o produto
                $stmt = $pdo->prepare("DELETE FROM vitrine_produtos WHERE id = ?");
                $stmt->execute([$produto_id]);
                $_SESSION['success_message'] = "Produto '{$produto['produto_nome']}' deletado com sucesso!";
            } else {
                $_SESSION['error_message'] = "Produto não encontrado!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao deletar produto: " . $e->getMessage();
        }
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar duplicação de vitrine
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'duplicate_vitrine') {
    error_log('Ação duplicate_vitrine recebida');
    $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
    error_log('Vitrine ID: ' . $vitrine_id);
    
    if ($vitrine_id) {
        try {
            // Buscar dados da vitrine original
            $stmt = $pdo->prepare("SELECT * FROM vitrines WHERE id = ?");
            $stmt->execute([$vitrine_id]);
            $vitrine_original = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($vitrine_original) {
                // Duplicar a vitrine
                $stmt = $pdo->prepare("INSERT INTO vitrines (name, status) VALUES (?, ?)");
                $stmt->execute([
                    $vitrine_original['name'] . ' (Cópia)',
                    'draft' // Status como rascunho
                ]);
                $_SESSION['success_message'] = "Vitrine duplicada com sucesso!";
            } else {
                $_SESSION['error_message'] = "Vitrine não encontrada!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao duplicar vitrine: " . $e->getMessage();
        }
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Processar exclusão de vitrine
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'delete_vitrine') {
    error_log('Ação delete_vitrine recebida');
    error_log('POST data: ' . print_r($_POST, true));
    $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
    error_log('Vitrine ID: ' . $vitrine_id);
    
    if ($vitrine_id) {
        try {
            // Buscar nome da vitrine antes de deletar
            $stmt = $pdo->prepare("SELECT name FROM vitrines WHERE id = ?");
            $stmt->execute([$vitrine_id]);
            $vitrine = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($vitrine) {
                // Deletar todos os produtos da vitrine primeiro
                $stmt = $pdo->prepare("DELETE FROM vitrine_produtos WHERE vitrine_id = ?");
                $stmt->execute([$vitrine_id]);
                
                // Deletar a vitrine
                $stmt = $pdo->prepare("DELETE FROM vitrines WHERE id = ?");
                $stmt->execute([$vitrine_id]);
                error_log('Vitrine deletada com sucesso: ' . $vitrine['name']);
                $_SESSION['success_message'] = "Vitrine '{$vitrine['name']}' e todos os seus produtos foram deletados com sucesso!";
            } else {
                $_SESSION['error_message'] = "Vitrine não encontrada!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao deletar vitrine: " . $e->getMessage();
        }
    }
    // Redirecionar para evitar reenvio do formulário
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Recuperar mensagens da sessão
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';

// Limpar mensagens da sessão após exibir
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

// Buscar vitrines do banco de dados
$stmt = $pdo->prepare("
    SELECT v.*, 
           COUNT(vp.id) as produtos_count
    FROM vitrines v 
    LEFT JOIN vitrine_produtos vp ON v.id = vp.vitrine_id 
    GROUP BY v.id 
    ORDER BY v.created_at DESC
");
$stmt->execute();
$vitrines = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar produtos das vitrines com configurações de exibição
$stmt = $pdo->prepare("
    SELECT vp.*, v.name as vitrine_nome, pc.miniatura_url, pc.cor_destaque
    FROM vitrine_produtos vp
    JOIN vitrines v ON vp.vitrine_id = v.id
    LEFT JOIN produto_configuracoes pc ON vp.id = pc.produto_id
    ORDER BY vp.ordem ASC
");
$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrines - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f0f0f;
            color: white;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background-color: #000000;
            padding: 1rem 2rem;
            border-bottom: 1px solid #333;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #60a5fa;
        }

        .logo-badge {
            background: #3b82f6;
            color: #fff;
            padding: 0.25rem 0.5rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .toggle-switch {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #1a1a1a;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            border: 1px solid #374151;
        }

        .toggle-switch input[type="checkbox"] {
            display: none;
        }

        .toggle-slider {
            width: 2rem;
            height: 1rem;
            background-color: #374151;
            border-radius: 1rem;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 50%;
            background-color: white;
            top: 0.125rem;
            left: 0.125rem;
            transition: transform 0.3s;
        }

        .toggle-switch input[type="checkbox"]:checked + .toggle-slider {
            background-color: #60a5fa;
        }

        .toggle-switch input[type="checkbox"]:checked + .toggle-slider::before {
            transform: translateX(1rem);
        }

        .toggle-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-item {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-item:hover {
            color: white;
        }

        .nav-item.active {
            color: #60a5fa;
            border-bottom: 2px solid #60a5fa;
        }

        /* Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .icon-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: color 0.2s;
            font-size: 1.125rem;
        }

        .icon-btn:hover {
            color: white;
        }

        .user-dropdown {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .user-btn {
            background: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            display: flex;
            gap: 0.5rem;
            align-items: center;
            cursor: pointer;
        }

        .user-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 0.5rem;
            min-width: 280px;
            display: none;
            box-shadow: 0 10px 25px rgba(0,0,0,.3);
            z-index: 1000;
        }

        .user-menu.active {
            display: block;
        }

        .user-menu a {
            display: block;
            padding: 1rem 1.25rem;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid #2a2a2a;
        }

        .user-menu a:hover {
            background: #2a2a2a;
        }

        .user-menu a:last-child {
            border-bottom: none;
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: bold;
            color: white;
        }

        .new-showcase-btn {
            background: #3b82f6;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .new-showcase-btn:hover {
            background: #ff5a8a;
            transform: translateY(-2px);
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .tab {
            background: none;
            border: none;
            color: #9ca3af;
            font-weight: 500;
            padding: 1rem 0;
            cursor: pointer;
            position: relative;
            transition: color 0.2s;
        }

        .tab:hover {
            color: white;
        }

        .tab.active {
            color: #3b82f6;
        }

        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #3b82f6;
        }

        /* Showcase Sections */
        .showcase-section {
            background-color: #1a1a1a;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid #374151;
            overflow: visible;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #374151;
            position: relative;
            z-index: 1;
        }

        .section-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .drag-handle {
            color: #9ca3af;
            cursor: grab;
            font-size: 1.125rem;
        }

        .expand-icon {
            color: #9ca3af;
            cursor: pointer;
            font-size: 1rem;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
        }

        .section-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 2;
        }

        .status-btn {
            border: none;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            position: relative;
        }
        
        
        /* Seta customizada mais elegante */
        .status-btn::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 5px solid currentColor;
            margin-left: 0.5rem;
            opacity: 0.85;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
        }
        
        .status-btn:hover::after {
            opacity: 1;
            transform: translateY(1px) scale(1.15);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.15));
        }
        
        /* Animação suave para a seta */
        .status-btn:active::after {
            transform: translateY(2px) scale(1.05);
            transition: all 0.1s ease;
        }
        
        /* Seta específica para produtos dentro das vitrines */
        .content-item .status-btn::after {
            border-left: 3px solid transparent;
            border-right: 3px solid transparent;
            border-top: 4px solid currentColor;
            margin-left: 0.4rem;
            opacity: 0.9;
        }
        
        .content-item .status-btn:hover::after {
            opacity: 1;
            transform: translateY(1px) scale(1.2);
        }

        .status-btn.published {
            background-color: #10b981;
            color: white;
        }

        .status-btn.unlisted {
            background-color: #f59e0b;
            color: white;
        }

        .status-btn.draft {
            background-color: #6b7280;
            color: white;
        }

        .status-btn.hidden {
            background-color: #ef4444;
            color: white;
        }

        /* Dropdown Styles */
        .status-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            min-width: 150px;
            display: none;
            overflow: hidden;
        }

        .dropdown-menu.active {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: white;
            cursor: pointer;
            transition: background-color 0.2s;
            font-size: 0.875rem;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .dropdown-item:hover {
            background-color: #374151;
        }

        .dropdown-item:first-child {
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }

        .dropdown-item:last-child {
            border-bottom-left-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
        }

        .dropdown-icon {
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dropdown-icon.published {
            color: #10b981;
        }

        .dropdown-icon.draft {
            color: #6b7280;
        }

        .dropdown-icon.unlisted {
            color: #f59e0b;
        }

        .dropdown-icon.hidden {
            color: #ef4444;
        }

        .dropdown-separator {
            height: 1px;
            background-color: #374151;
            margin: 0.5rem 0;
        }

        /* Estilos para o menu de mais opções */
        .more-options-dropdown {
            position: relative;
            display: inline-block;
            z-index: 99998;
        }

        .more-options {
            background: #374151;
            border: none;
            color: #9ca3af;
            padding: 0.5rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            font-size: 1rem;
        }
        
        .more-options i {
            font-size: 1rem !important;
            color: inherit !important;
            display: inline-block !important;
            visibility: visible !important;
        }
        
        .more-options i.fa-ellipsis-v:before {
            content: "\f142" !important;
        }

        .more-options:hover {
            background: #4b5563;
            color: #d1d5db;
        }

        .more-options-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            min-width: 180px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            z-index: 99999;
            display: none;
        }
        
        /* Menu específico para vitrines - aparece para cima */
        .section-right .more-options-menu {
            top: auto;
            bottom: 100%;
            margin-bottom: 0.5rem;
            z-index: 99999;
        }
        
        /* Garantir que o menu das vitrines não seja cortado */
        .section-right .more-options-dropdown {
            z-index: 99998;
        }

        .more-options-menu.active {
            display: block;
        }

        .more-options-item {
            width: 100%;
            background: none;
            border: none;
            color: #d1d5db;
            padding: 0.75rem 1rem;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
        }

        .more-options-item:hover {
            background: #374151;
            color: #ffffff;
        }

        .more-options-item.delete {
            color: #ef4444;
        }

        .more-options-item.delete:hover {
            background: #dc2626;
            color: #ffffff;
        }

        .more-options-item i {
            width: 1rem;
            text-align: center;
        }

        .dropdown-item.publish-all {
            color: #ff6b9d;
            font-weight: 500;
        }

        .dropdown-item.publish-all:hover {
            background-color: #374151;
        }


        /* Content Items */
        .content-items {
            padding: 1.5rem;
        }

        .content-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background-color: #111827;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #374151;
            position: relative;
            z-index: 1;
        }

        .content-item:last-child {
            margin-bottom: 0;
        }

        .item-thumbnail {
            width: 48px;
            height: 48px;
            background-color: #374151;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 1.25rem;
        }

        .item-info {
            flex: 1;
        }

        .item-title {
            font-weight: 600;
            color: white;
            margin-bottom: 0.25rem;
        }

        .item-subtitle {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .item-stats {
            text-align: center;
            margin: 0 1rem;
        }

        .stats-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }

        .stats-label {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .item-badges {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .free-badge {
            background-color: #374151;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            z-index: 99997;
        }

        .view-icon {
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.125rem;
            transition: all 0.2s;
        }

        .view-icon:hover {
            color: #60a5fa;
            transform: scale(1.1);
        }

        .new-product-btn {
            background: #3b82f6;
            border: none;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-left: auto;
            transition: all 0.2s;
        }

        .new-product-btn:hover {
            background: #2563eb;
            transform: scale(1.05);
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
            z-index: 1000;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background-color: #1a1a1a;
            border-radius: 0.75rem;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            border: 1px solid #374151;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1.5rem;
        }

        .modal-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
        }

        .form-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: white;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        .modal-btn {
            border: none;
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .modal-btn.cancel {
            background-color: #374151;
            color: white;
        }

        .modal-btn.cancel:hover {
            background-color: #4b5563;
        }

        .modal-btn.save {
            background-color: #3b82f6;
            color: white;
        }

        .modal-btn.save:hover {
            background-color: #2563eb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .nav {
                gap: 1rem;
            }

            .main-content {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .content-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .item-badges {
                flex-direction: column;
                align-items: flex-start;
            }

            .modal {
                margin: 1rem;
                padding: 1.5rem;
            }

            .modal-actions {
                flex-direction: column;
            }

            .modal-btn {
                width: 100%;
            }
        }
        .tab.active{color:#3bbcf2}
        .tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3bbcf2}
        .new-product-btn{background:#3bbcf2}
        .new-product-btn:hover{background:#1ea6e0}
        .btn-primary{background:#3bbcf2}
        .btn-primary:hover{background:#1ea6e0}
        .status-dropdown .selected{border-color:#3bbcf2}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Vitrines</h1>
            <button class="new-showcase-btn" id="btnNovaVitrine" type="button" onclick="(function(){var m=document.getElementById('addShowcaseModal'); if(m){m.classList.add('active'); var i=document.getElementById('showcaseName'); if(i) i.focus();}})()">
                <i class="fas fa-plus"></i>
                Nova Vitrine
            </button>
        </div>

        <div class="tabs">
            <button class="tab active" id="tab-produtos" type="button" onclick="switchTab('produtos', this)">Produtos</button>
            <button class="tab" id="tab-entregas" type="button" onclick="switchTab('entregas', this)">Entregas</button>
            <!-- Banners oculto por solicitação -->
        </div>


        <?php foreach ($vitrines as $vitrine): ?>
        <div class="showcase-section" data-vitrine-id="<?= $vitrine['id'] ?>">
            <div class="section-header">
                <div class="section-left">
                    <i class="fas fa-grip-vertical drag-handle" title="Mover"></i>
                    <i class="fas fa-chevron-down expand-icon" title="Expandir"></i>
                    <h2 class="section-title"><?= htmlspecialchars($vitrine['name']) ?></h2>
                </div>
                <div class="section-right">
                    <div class="status-dropdown">
                        <button class="status-btn <?= $vitrine['status'] ?>" data-item-id="<?= $vitrine['id'] ?>" data-item-type="vitrine" type="button" onclick="toggleDropdown(this)">
                            <i class="fas <?= $vitrine['status'] === 'published' ? 'fa-globe' : ($vitrine['status'] === 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt') ?>"></i>
                            <?= ucfirst($vitrine['status']) ?>
                        </button>
                        <div class="dropdown-menu">
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'draft')">
                                <i class="fas fa-file-alt dropdown-icon draft"></i>
                                Rascunho
                            </button>
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'unlisted')">
                                <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                Não listado
                            </button>
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'hidden')">
                                <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                Oculto
                            </button>
                            <div class="dropdown-separator"></div>
                            <button class="dropdown-item publish-all" type="button" onclick="publishAll()">
                                Publicar tudo
                            </button>
                        </div>
                    </div>
                    <div class="more-options-dropdown">
                        <button class="more-options" data-vitrine-id="<?= $vitrine['id'] ?>" type="button" onclick="toggleVitrineMenu(<?= $vitrine['id'] ?>); event.stopPropagation();">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="more-options-menu" id="vitrine-menu-<?= $vitrine['id'] ?>" style="display: none;">
                            <button class="more-options-item" type="button" onclick="editVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="more-options-item" type="button" onclick="duplicateVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-copy"></i>
                                Duplicar
                            </button>
                            <div class="dropdown-separator"></div>
                            <button class="more-options-item delete" type="button" onclick="deleteVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-trash"></i>
                                Deletar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-items">
                <?php 
                $vitrine_produtos = array_filter($produtos, function($produto) use ($vitrine) {
                    return $produto['vitrine_id'] == $vitrine['id'];
                });
                ?>
                
                <?php foreach ($vitrine_produtos as $produto): ?>
                <div class="content-item" data-produto-id="<?= $produto['id'] ?>">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <div class="item-thumbnail">
                        <?php if (!empty($produto['miniatura_url'])): ?>
                            <img src="<?= htmlspecialchars($produto['miniatura_url']) ?>" alt="<?= htmlspecialchars($produto['produto_nome']) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 0.5rem;">
                        <?php else: ?>
                            <i class="fas fa-box"></i>
                        <?php endif; ?>
                    </div>
                    <div class="item-info">
                        <div class="item-title"><?= htmlspecialchars($produto['produto_nome']) ?></div>
                        <div class="item-subtitle"><?= htmlspecialchars($produto['produto_tipo']) ?></div>
                    </div>
                    <div class="item-stats">
                        <div class="stats-number"><?= $produto['conteudos_count'] ?></div>
                        <div class="stats-label">conteúdos</div>
                    </div>
                    <div class="item-badges">
                        <?php if ($vitrine['id'] == 1): // BÔNUS: Pílulas de Conhecimento ?>
                        <div class="free-badge">
                            <i class="fas fa-gift"></i>
                            Grátis
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="item-actions">
                        <div class="status-dropdown">
                            <button class="status-btn <?= $produto['status'] ?>" data-item-id="<?= $produto['id'] ?>" data-item-type="produto" type="button" onclick="toggleDropdown(this)">
                                <i class="fas <?= $produto['status'] === 'published' ? 'fa-globe' : ($produto['status'] === 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt') ?>"></i>
                                <?= ucfirst($produto['status']) ?>
                            </button>
                            <div class="dropdown-menu">
                                <button class="dropdown-item" type="button" onclick="changeStatus(this, 'draft')">
                                    <i class="fas fa-file-alt dropdown-icon draft"></i>
                                    Rascunho
                                </button>
                                <button class="dropdown-item" type="button" onclick="changeStatus(this, 'unlisted')">
                                    <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                    Não listado
                                </button>
                                <button class="dropdown-item" type="button" onclick="changeStatus(this, 'hidden')">
                                    <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                    Oculto
                                </button>
                                <div class="dropdown-separator"></div>
                                <button class="dropdown-item publish-all" onclick="publishAll()">
                                    Publicar tudo
                                </button>
                            </div>
                        </div>
                        <div class="more-options-dropdown">
                            <button class="more-options" data-produto-id="<?= $produto['id'] ?>" type="button" onclick="toggleMenu(<?= $produto['id'] ?>); event.stopPropagation();">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="more-options-menu" id="menu-<?= $produto['id'] ?>" style="display: none;">
                                <button class="more-options-item" type="button" onclick="openProvas(<?= $produto['id'] ?>)">
                                    <i class="fas fa-clipboard-list"></i>
                                    Provas
                                </button>
                                <button class="more-options-item" type="button" onclick="openCertificado(<?= $produto['id'] ?>)">
                                    <i class="fas fa-certificate"></i>
                                    Certificado
                                </button>
                                <button class="more-options-item" type="button" onclick="openExibicao(<?= $produto['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                    Exibição
                                </button>
                                <button class="more-options-item" type="button" onclick="openDefinicoes(<?= $produto['id'] ?>)">
                                    <i class="fas fa-cog"></i>
                                    Definições
                                </button>
                                <div class="dropdown-separator"></div>
                                <button class="more-options-item" type="button" onclick="duplicarProduto(<?= $produto['id'] ?>)">
                                    <i class="fas fa-copy"></i>
                                    Duplicar
                                </button>
                                <button class="more-options-item delete" type="button" onclick="deletarProduto(<?= $produto['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                    Deletar
                                </button>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right view-icon" title="Abrir" onclick="visualizarProduto(<?= $produto['id'] ?>); event.stopPropagation();"></i>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <button class="new-product-btn" type="button" onclick="newProduct(<?= $vitrine['id'] ?>)">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </main>

    <a href="https://wa.me/5511999999999" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Modal de Adicionar Vitrine -->
    <div id="addShowcaseModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Vitrine</h2>
            <form class="modal-form" id="addShowcaseForm" method="POST">
                <input type="hidden" name="action" value="create_vitrine">
                <div class="form-group">
                    <label for="showcaseName" class="form-label">Nome</label>
                    <input type="text" id="showcaseName" name="nome" class="form-input" placeholder="Digite o nome da vitrine" required>
                </div>
                <div class="modal-actions">
                    <button type="button" id="btnCancelShowcase" class="modal-btn cancel">Cancelar</button>
                    <button type="submit" class="modal-btn save">Salvar & Continuar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Adicionar Produto -->
    <div id="addProductModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Produto</h2>
            <form class="modal-form" id="addProductForm" method="POST">
                <input type="hidden" name="action" value="create_product">
                <input type="hidden" name="vitrine_id" id="productVitrineId">
                <div class="form-group">
                    <label for="productName" class="form-label">Nome</label>
                    <input type="text" id="productName" name="produto_nome" class="form-input" placeholder="Digite o nome do produto" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeProductModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Adicionar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fail-safe: se algo quebrar nos handlers inline, evitar erros ao clicar
        window.addEventListener('error', function(e){ 
            console && console.warn && console.warn('JS error:', e.message, e.error); 
        });
        
        // Funcionalidade das abas - melhorada
        function switchTab(tabName, el) {
            try {
                console.log('switchTab chamada com:', tabName, el);
                
                // Remove active de todas as abas
                document.querySelectorAll('.tab').forEach(tab => {
                    tab.classList.remove('active');
                });
                
                // Adiciona active na aba clicada
                if (el) { 
                    el.classList.add('active');
                    console.log('Classe active adicionada ao elemento:', el);
                }
                
                // Redireciona conforme a aba
                if (tabName === 'entregas') {
                    console.log('Redirecionando para entregas.php');
                    window.location.href = 'entregas.php';
                    return;
                }
                if (tabName === 'produtos') {
                    console.log('Redirecionando para vitrines.php');
                    // Se já estamos na página de produtos, não precisa redirecionar
                    if (window.location.pathname.includes('vitrines.php')) {
                        console.log('Já estamos na página de produtos');
                        return;
                    }
                    window.location.href = 'vitrines.php';
                    return;
                }
                
                console.log(`Aba "${tabName}" clicada - nenhuma ação definida`);
            } catch(e) {
                console.error('Erro em switchTab:', e);
                alert('Erro ao trocar de aba: ' + e.message);
            }
        }

        // Função para nova vitrine - melhorada
        function initNovaVitrineButton() {
            try {
                const btn = document.getElementById('btnNovaVitrine');
                if (btn) {
                    // Remover listeners anteriores para evitar duplicação
                    btn.removeEventListener('click', openNovaVitrineModal);
                    btn.addEventListener('click', openNovaVitrineModal);
                }
            } catch(e) {
                console.error('Erro ao inicializar botão Nova Vitrine:', e);
            }
        }
        
        function openNovaVitrineModal(e) {
            try {
                e.preventDefault();
                e.stopPropagation();
                const modal = document.getElementById('addShowcaseModal');
                const input = document.getElementById('showcaseName');
                if (modal) {
                    modal.classList.add('active');
                    if (input) {
                        setTimeout(() => input.focus(), 100);
                    }
                }
            } catch(e) {
                console.error('Erro ao abrir modal Nova Vitrine:', e);
            }
        }

        // Função para fechar modal
        function closeModal() {
            document.getElementById('addShowcaseModal').classList.remove('active');
            document.getElementById('addShowcaseForm').reset();
        }

        // Função para novo produto
        function newProduct(vitrineId) {
            const vitId = document.getElementById('productVitrineId');
            if (!vitId) return;
            vitId.value = vitrineId;
            const modal = document.getElementById('addProductModal');
            if (modal) modal.classList.add('active');
            const input = document.getElementById('productName');
            if (input) input.focus();
        }

        // Função para fechar modal de produto
        function closeProductModal() {
            document.getElementById('addProductModal').classList.remove('active');
            document.getElementById('addProductForm').reset();
        }

        // Funcionalidade do dropdown de status - melhorada
        function toggleDropdown(button) {
            try {
                if (!button) {
                    console.warn('toggleDropdown: botão não encontrado');
                    return;
                }
                
                // Fechar todos os outros dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => { 
                    if (menu !== button.nextElementSibling) {
                        menu.classList.remove('active'); 
                    }
                });
                
                // Fechar todos os menus de mais opções
                document.querySelectorAll('.more-options-menu').forEach(menu => {
                    menu.style.display = 'none';
                    menu.classList.remove('active');
                });
                
                // Toggle do dropdown atual
                const dropdown = button.nextElementSibling; 
                if (dropdown && dropdown.classList.contains('dropdown-menu')) {
                    dropdown.classList.toggle('active');
                } else {
                    console.warn('toggleDropdown: dropdown menu não encontrado');
                }
            } catch(e) {
                console.error('Erro em toggleDropdown:', e);
            }
        }

        function changeStatus(button, newStatus) {
            const dropdown = button.closest('.dropdown-menu');
            const statusBtn = dropdown.previousElementSibling;
            const statusText = button.textContent.trim();
            
            // Obter dados do botão
            const itemId = statusBtn.getAttribute('data-item-id');
            const itemType = statusBtn.getAttribute('data-item-type');
            
            // Atualizar o botão principal
            statusBtn.className = `status-btn ${newStatus}`;
            statusBtn.innerHTML = `
                <i class="fas ${getStatusIcon(newStatus)}"></i>
                ${statusText}
            `;
            
            // Salvar no banco de dados via AJAX
            updateStatusInDatabase(itemId, itemType, newStatus);
            
            // Fechar o dropdown
            dropdown.classList.remove('active');
            
            // Log da mudança
            console.log(`Status alterado para: ${statusText} (${newStatus}) para ${itemType} ID: ${itemId}`);
        }

        function updateStatusInDatabase(itemId, itemType, status) {
            // Usar formulário tradicional para garantir processamento e recarregar a página
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = window.location.href;
            form.innerHTML = '<input type="hidden" name="action" value="update_status">'
                           + '<input type="hidden" name="item_id" value="'+itemId+'">'
                           + '<input type="hidden" name="item_type" value="'+itemType+'">'
                           + '<input type="hidden" name="status" value="'+status+'">';
            document.body.appendChild(form);
            form.submit();
        }

        function getItemId(statusBtn) {
            // Tentar encontrar um ID único para o item
            const section = statusBtn.closest('.showcase-section');
            const contentItem = statusBtn.closest('.content-item');
            
            if (contentItem) {
                // Para itens dentro de content-item
                const title = contentItem.querySelector('.item-title');
                return title ? title.textContent.trim() : 'item-' + Math.random();
            } else if (section) {
                // Para seções
                const title = section.querySelector('.section-title');
                return title ? title.textContent.trim() : 'section-' + Math.random();
            }
            
            return 'unknown-' + Math.random();
        }

        function saveStatus(itemId, status, statusText) {
            const statusData = {
                status: status,
                text: statusText,
                timestamp: Date.now()
            };
            localStorage.setItem(`vitrine_status_${itemId}`, JSON.stringify(statusData));
        }

        function loadStatus(itemId) {
            const saved = localStorage.getItem(`vitrine_status_${itemId}`);
            if (saved) {
                try {
                    return JSON.parse(saved);
                } catch (e) {
                    console.error('Erro ao carregar status:', e);
                }
            }
            return null;
        }

        function applySavedStatuses() {
            // Aplicar status salvos para todos os botões de status
            document.querySelectorAll('.status-btn').forEach(btn => {
                const itemId = getItemId(btn);
                const savedStatus = loadStatus(itemId);
                
                if (savedStatus) {
                    btn.className = `status-btn ${savedStatus.status}`;
                    btn.innerHTML = `
                        <i class="fas ${getStatusIcon(savedStatus.status)}"></i>
                        ${savedStatus.text}
                    `;
                }
            });
        }

        function getStatusIcon(status) {
            const icons = {
                'published': 'fa-globe',
                'draft': 'fa-file-alt',
                'unlisted': 'fa-eye-slash',
                'hidden': 'fa-eye-slash'
            };
            return icons[status] || 'fa-circle';
        }

        // Função para limpar todos os status salvos (útil para testes)
        function clearAllStatuses() {
            const keys = Object.keys(localStorage);
            keys.forEach(key => {
                if (key.startsWith('vitrine_status_')) {
                    localStorage.removeItem(key);
                }
            });
            console.log('Todos os status foram limpos');
        }

        // Função para mostrar todos os status salvos (útil para debug)
        function showSavedStatuses() {
            const keys = Object.keys(localStorage);
            const statusKeys = keys.filter(key => key.startsWith('vitrine_status_'));
            console.log('Status salvos:', statusKeys.map(key => ({
                item: key.replace('vitrine_status_', ''),
                data: JSON.parse(localStorage.getItem(key))
            })));
        }

        // Função para publicar tudo
        function publishAll() {
            if (confirm('Tem certeza que deseja publicar todos os itens desta vitrine?')) {
                // Alterar todos os botões de status para "Publicado"
                document.querySelectorAll('.status-btn').forEach(btn => {
                    const itemId = btn.getAttribute('data-item-id');
                    const itemType = btn.getAttribute('data-item-type');
                    
                    if (itemId && itemType) {
                        // Atualizar visualmente
                        btn.className = 'status-btn published';
                        btn.innerHTML = `
                            <i class="fas fa-globe"></i>
                            Publicado
                        `;
                        
                        // Salvar no banco de dados
                        updateStatusInDatabase(itemId, itemType, 'published');
                    }
                });
                
                // Fechar todos os dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
                
                alert('Todos os itens foram publicados com sucesso!');
                console.log('Todos os itens foram publicados');
            }
        }

        // Toggle do menu (delegação para evitar conflitos) - melhorado
        function toggleMenu(produtoId) {
            try {
                if (!produtoId) {
                    console.warn('toggleMenu: produtoId não fornecido');
                    return;
                }
                
                // Fechar menus e dropdowns antes
                document.querySelectorAll('.more-options-menu').forEach(m => { 
                    m.style.display = 'none'; 
                    m.classList.remove('active'); 
                });
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));
                
                const menu = document.getElementById('menu-' + produtoId);
                if (!menu) {
                    console.warn('toggleMenu: menu não encontrado para produto', produtoId);
                    return;
                }
                
                const visible = menu.style.display === 'block' || menu.classList.contains('active');
                if (visible) { 
                    menu.style.display = 'none'; 
                    menu.classList.remove('active'); 
                } else { 
                    menu.style.display = 'block'; 
                    menu.classList.add('active'); 
                }
            } catch(e) {
                console.error('Erro em toggleMenu:', e);
            }
        }

        // Funções para as opções do menu
        function openProvas(produtoId) {
            window.location.href = `produto-detalhes.php?id=${produtoId}&tab=provas`;
        }

        function openCertificado(produtoId) {
            window.location.href = `produto-detalhes.php?id=${produtoId}&tab=certificado`;
        }

        function openExibicao(produtoId) {
            window.location.href = `produto-detalhes.php?id=${produtoId}&tab=exibicao`;
        }

        function openDefinicoes(produtoId) {
            window.location.href = `produto-detalhes.php?id=${produtoId}&tab=definicoes`;
        }

        function duplicarProduto(produtoId) {
            if (confirm(`Tem certeza que deseja duplicar este produto?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.innerHTML = '<input type="hidden" name="action" value="duplicate_product"><input type="hidden" name="produto_id" value="'+produtoId+'">';
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deletarProduto(produtoId) {
            if (confirm(`Tem certeza que deseja deletar este produto? Esta ação não pode ser desfeita.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                form.innerHTML = '<input type="hidden" name="action" value="delete_product"><input type="hidden" name="produto_id" value="'+produtoId+'">';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Funções para o menu das vitrines - melhoradas
        function toggleVitrineMenu(vitrineId) {
            try {
                if (!vitrineId) {
                    console.warn('toggleVitrineMenu: vitrineId não fornecido');
                    return;
                }
                
                // Fechar todos os outros menus
                document.querySelectorAll('.more-options-menu').forEach(menu => {
                    menu.style.display = 'none';
                    menu.classList.remove('active');
                });
                
                // Fechar todos os dropdowns de status
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
                
                // Encontrar o menu pelo ID
                const menu = document.getElementById('vitrine-menu-' + vitrineId);
                
                if (menu) {
                    const visible = menu.style.display === 'block' || menu.classList.contains('active');
                    if (visible) {
                        menu.style.display = 'none';
                        menu.classList.remove('active');
                    } else {
                        menu.style.display = 'block';
                        menu.classList.add('active');
                    }
                } else {
                    console.warn('toggleVitrineMenu: menu não encontrado para vitrine', vitrineId);
                }
            } catch(e) {
                console.error('Erro em toggleVitrineMenu:', e);
            }
        }

        function editVitrine(vitrineId) {
            console.log('editVitrine chamada para ID:', vitrineId);
            alert(`Editando vitrine ID: ${vitrineId}`);
            // Aqui você pode redirecionar para a página de edição da vitrine
            // window.location.href = `editar-vitrine.php?id=${vitrineId}`;
        }

        function duplicateVitrine(vitrineId) {
            console.log('duplicateVitrine chamada para ID:', vitrineId);
            console.log('Tipo do ID:', typeof vitrineId);
            
            if (confirm(`Tem certeza que deseja duplicar esta vitrine?`)) {
                console.log('Usuário confirmou duplicação');
                
                // Criar formulário e enviar via POST
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'duplicate_vitrine';
                form.appendChild(actionInput);
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'vitrine_id';
                idInput.value = vitrineId;
                form.appendChild(idInput);
                
                document.body.appendChild(form);
                console.log('Formulário criado e enviado');
                form.submit();
            }
        }

        function deleteVitrine(vitrineId) {
            console.log('deleteVitrine chamada para ID:', vitrineId);
            console.log('Tipo do ID:', typeof vitrineId);
            
            if (confirm(`Tem certeza que deseja deletar esta vitrine? Esta ação não pode ser desfeita e todos os produtos serão removidos.`)) {
                console.log('Usuário confirmou exclusão');
                
                // Criar formulário e enviar via POST
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href;
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete_vitrine';
                form.appendChild(actionInput);
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'vitrine_id';
                idInput.value = vitrineId;
                form.appendChild(idInput);
                
                document.body.appendChild(form);
                console.log('Formulário criado e enviado');
                form.submit();
            }
        }

        // Função para visualizar produto
        function visualizarProduto(produtoId) {
            console.log('Visualizando produto ID:', produtoId);
            window.location.href = `produto-detalhes.php?id=${produtoId}`;
        }

        // Remover binds diretos que podem quebrar em DOMs dinâmicos

        // Delegar expand/contrair
        document.addEventListener('click', function(e){
            const icon = e.target.closest('.expand-icon');
            if (icon) {
                e.preventDefault();
                const section = icon.closest('.showcase-section');
                if (section) {
                    const list = section.querySelector('.content-items');
                    if (list) { list.style.display = (list.style.display==='none'?'':'none'); }
                }
            }
        });

        // Funcionalidade do toggle de tema
        (function(){
            const themeToggle = document.getElementById('theme-toggle');
            if (themeToggle) {
                themeToggle.addEventListener('change', function(){
                    console.log(`Tema alterado para: ${this.checked ? 'Escuro' : 'Claro'}`);
                });
            }
        })();

        // Funcionalidade do formulário de adicionar vitrine (à prova de erros)
        (function(){
            const form = document.getElementById('addShowcaseForm');
            if (!form) return;
            form.addEventListener('submit', function(e) {
                const showcaseName = document.getElementById('showcaseName').value.trim();
                if (!showcaseName) {
                    e.preventDefault();
                    alert('Por favor, digite um nome para a vitrine.');
                }
            });
        })();

        // Fechar modal ao clicar fora dele
        (function(){
            const overlay = document.getElementById('addShowcaseModal');
            if (overlay) overlay.addEventListener('click', function(e){ if(e.target===this){ closeModal(); }});
            const cancelBtn = document.getElementById('btnCancelShowcase');
            if (cancelBtn) cancelBtn.addEventListener('click', function(e){ e.preventDefault(); closeModal(); });
        })();

        // Fechar modal de produto ao clicar fora dele
        (function(){
            const overlay = document.getElementById('addProductModal');
            if (overlay) overlay.addEventListener('click', function(e){ if(e.target===this){ closeProductModal(); }});
        })();

        // Fechar modal com tecla ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeProductModal();
            }
        });

        // Fechar dropdowns ao clicar fora (delegado e tolerante)
        document.addEventListener('click', function(e){
            if (!e.target.closest('.status-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(function(menu){ menu.classList.remove('active'); });
            }
            if (!e.target.closest('.more-options-dropdown')) {
                document.querySelectorAll('.more-options-menu').forEach(function(menu){ menu.style.display='none'; menu.classList.remove('active'); });
            }
        });

        // Bloquear propagação interna nos botões de três pontos para não fechar imediatamente
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.more-options');
            if (btn) { e.stopPropagation(); }
        }, true);

        // Delegação abrangente para garantir funcionamento mesmo após atualizações DOM
        document.addEventListener('click', function(e){
            // Botões de navegação das abas
            const tabBtn = e.target.closest('.tab');
            if (tabBtn) {
                e.preventDefault();
                const tabId = tabBtn.getAttribute('id');
                console.log('Botão de aba clicado via delegação:', tabId);
                if (tabId === 'tab-produtos') {
                    switchTab('produtos', tabBtn);
                    return;
                } else if (tabId === 'tab-entregas') {
                    switchTab('entregas', tabBtn);
                    return;
                }
            }
            
            // Abrir dropdown de status
            const statusBtn = e.target.closest('.status-btn');
            if (statusBtn) { e.preventDefault(); toggleDropdown(statusBtn); return; }

            // Abrir menu de mais opções do produto
            const moreProd = e.target.closest('.more-options-dropdown .more-options');
            if (moreProd && moreProd.getAttribute('data-produto-id')) {
                e.preventDefault();
                const id = moreProd.getAttribute('data-produto-id');
                toggleMenu(id);
                return;
            }

            // Abrir menu de mais opções da vitrine
            const moreVit = e.target.closest('.section-right .more-options');
            if (moreVit && moreVit.getAttribute('data-vitrine-id')) {
                e.preventDefault();
                const id = moreVit.getAttribute('data-vitrine-id');
                toggleVitrineMenu(id);
                return;
            }

            // Botão global Nova Vitrine
            const nova = e.target.closest('#btnNovaVitrine');
            if (nova) {
                e.preventDefault();
                const modal = document.getElementById('addShowcaseModal');
                if (modal) { modal.classList.add('active'); var i=document.getElementById('showcaseName'); if(i) i.focus(); }
                return;
            }
        });

        // Funcionalidade do menu do usuário
        function initUserMenu() {
            const userBtn = document.getElementById('userBtn');
            const userMenu = document.getElementById('userMenu');
            
            if (userBtn && userMenu) {
                userBtn.addEventListener('click', () => {
                    userMenu.classList.toggle('active');
                });
                
                document.addEventListener('click', e => {
                    if (!e.target.closest('.user-dropdown')) {
                        userMenu.classList.remove('active');
                    }
                });
            }
        }

        // Inicialização principal quando a página carregar
        document.addEventListener('DOMContentLoaded', function() {
            try {
                console.log('Inicializando página de vitrines...');
                
                // Aplicar status salvos
                applySavedStatuses();
                
                // Inicializar botão Nova Vitrine
                initNovaVitrineButton();
                
                // Inicializar botões de navegação das abas
                initTabButtons();
                
                // Inicializar menu do usuário
                initUserMenu();
                
                // Inicializar event listeners globais
                initGlobalEventListeners();
                
                console.log('Página de vitrines inicializada com sucesso');
            } catch(e) {
                console.error('Erro na inicialização da página:', e);
            }
        });
        
        // Função para inicializar botões das abas
        function initTabButtons() {
            try {
                // Botão Produtos
                const btnProdutos = document.getElementById('tab-produtos');
                if (btnProdutos) {
                    btnProdutos.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Botão Produtos clicado via event listener');
                        switchTab('produtos', this);
                    });
                }
                
                // Botão Entregas
                const btnEntregas = document.getElementById('tab-entregas');
                if (btnEntregas) {
                    btnEntregas.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Botão Entregas clicado via event listener');
                        switchTab('entregas', this);
                    });
                }
                
                console.log('Botões das abas inicializados');
            } catch(e) {
                console.error('Erro ao inicializar botões das abas:', e);
            }
        }
        
        // Função para inicializar event listeners globais
        function initGlobalEventListeners() {
            try {
                // Fechar menus ao clicar fora
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.more-options-dropdown')) {
                        document.querySelectorAll('.more-options-menu').forEach(menu => {
                            menu.style.display = 'none';
                            menu.classList.remove('active');
                        });
                    }
                    
                    if (!e.target.closest('.status-dropdown')) {
                        document.querySelectorAll('.dropdown-menu').forEach(menu => {
                            menu.classList.remove('active');
                        });
                    }
                });
                
                console.log('Event listeners globais inicializados');
            } catch(e) {
                console.error('Erro ao inicializar event listeners globais:', e);
            }
        }

        // Aplicar status salvos também após um pequeno delay para garantir que todos os elementos estejam carregados
        setTimeout(applySavedStatuses, 100);

        // Garantir que botões que deveriam ser button não submetam forms
        document.querySelectorAll('button').forEach(function(b){
            const type = b.getAttribute('type');
            if (!type) b.setAttribute('type','button');
        });

        // Garantir que todas as funções estão no escopo global
        window.switchTab = switchTab;
        window.toggleDropdown = toggleDropdown;
        window.toggleMenu = toggleMenu;
        window.toggleVitrineMenu = toggleVitrineMenu;
        window.visualizarProduto = visualizarProduto;
        window.newProduct = newProduct;
        window.changeStatus = changeStatus;
        window.publishAll = publishAll;
        window.duplicarProduto = duplicarProduto;
        window.deletarProduto = deletarProduto;
        window.editVitrine = editVitrine;
        window.duplicateVitrine = duplicateVitrine;
        window.deleteVitrine = deleteVitrine;
        window.openProvas = openProvas;
        window.openCertificado = openCertificado;
        window.openExibicao = openExibicao;
        window.openDefinicoes = openDefinicoes;

        console.log('Todas as funções foram registradas no escopo global');
    </script>
</body>
</html>
