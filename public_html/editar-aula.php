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

// Obter ID da aula da URL
$aula_id = (int)($_GET['id'] ?? 0);

if (!$aula_id) {
    header('Location: vitrines.php');
    exit;
}

// Buscar dados da aula
try {
    $stmt = $pdo->prepare("
        SELECT pa.*, pm.nome as modulo_nome, vp.produto_nome 
        FROM produto_aulas pa 
        JOIN produto_modulos pm ON pa.modulo_id = pm.id 
        JOIN vitrine_produtos vp ON pa.produto_id = vp.id 
        WHERE pa.id = ?
    ");
    $stmt->execute([$aula_id]);
    $aula = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$aula) {
        header('Location: vitrines.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: vitrines.php');
    exit;
}

// Processar atualização da aula
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_lesson') {
    $titulo = trim($_POST['titulo'] ?? '');
    $midia_url = trim($_POST['midia_url'] ?? '');
    $conteudo = trim($_POST['conteudo'] ?? '');
    $formato = trim($_POST['formato'] ?? 'padrao');
    $resumo = trim($_POST['resumo'] ?? '');
    $status = trim($_POST['status'] ?? 'draft');
    
    if ($titulo) {
        try {
            $stmt = $pdo->prepare("
                UPDATE produto_aulas 
                SET titulo = ?, midia_url = ?, conteudo = ?, formato = ?, resumo = ?, status = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$titulo, $midia_url, $conteudo, $formato, $resumo, $status, $aula_id]);
            
            $_SESSION['success_message'] = "Aula '{$titulo}' atualizada com sucesso!";
            
            // Redirecionar para produto-detalhes
            header('Location: produto-detalhes.php?id=' . $aula['produto_id']);
            exit;
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao atualizar aula: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Título da aula é obrigatório!";
    }
}

// Dados do usuário
$user = [
    'name' => $_SESSION['user_name'],
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role']
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aula - <?= htmlspecialchars($aula['titulo']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Copiar estilos da nova-aula.php */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #111827;
            color: white;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
        }

        .content-area {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .breadcrumb-link {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
        }

        .breadcrumb-link:hover {
            color: white;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            margin-bottom: 0.75rem;
        }

        .content-meta {
            color: #9ca3af;
            font-size: 1.125rem;
            margin-bottom: 2.5rem;
        }

        .content-tabs {
            display: flex;
            gap: 2rem;
            margin-bottom: 3rem;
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
            font-size: 1rem;
        }

        .tab:hover {
            color: white;
        }

        .tab.active { color:#3bbcf2 }
        .tab.active::after { content:''; position:absolute; bottom:-1px; left:0; right:0; height:3px; background-color:#3bbcf2 }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            color: #9ca3af;
            font-weight: 500;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-input:focus { outline:none; border-color:#3bbcf2 }

        .form-textarea {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            min-height: 300px;
            resize: vertical;
            transition: border-color 0.2s;
        }

        .form-textarea:focus { outline:none; border-color:#3bbcf2 }

        .form-select { width:100%; background-color:#1a1a1a; border:1px solid #374151; border-radius:.5rem; padding:.75rem; color:#fff; font-size:1rem; transition:border-color .2s }

        .form-select:focus { outline:none; border-color:#3bbcf2 }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-section {
            background-color: #1a1a1a;
            border-radius: 0.75rem;
            padding: 1.5rem;
            border: 1px solid #374151;
        }

        .sidebar-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
        }

        .btn {
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
        }

        .btn-primary { background:#3bbcf2; color:#fff; border:1px solid #3bbcf2 }
        .btn-primary:hover { background:#1ea6e0; border-color:#1ea6e0; transform:translateY(-1px) }

        .btn-secondary {
            background-color: #374151;
            color: white;
            border: 1px solid #374151;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
            border-color: #4b5563;
            transform: translateY(-1px);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .alert-success {
            background-color: #065f46;
            color: #10b981;
            border: 1px solid #10b981;
        }

        .alert-error {
            background-color: #7f1d1d;
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .alert i {
            font-size: 1.125rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-content">
            <div class="content-area">
                <div class="breadcrumb">
                    <a href="produto-detalhes.php?id=<?= $aula['produto_id'] ?>" class="breadcrumb-link">
                        <i class="fas fa-arrow-left"></i>
                        Voltar para <?= htmlspecialchars($aula['produto_nome']) ?>
                    </a>
                </div>

                <h1 class="page-title">Editar Aula</h1>
                <div class="content-meta"><?= htmlspecialchars($aula['modulo_nome']) ?> | <?= ucfirst($aula['formato']) ?></div>

                <div class="content-tabs">
                    <button class="tab active">Conteúdo</button>
                </div>

                <!-- Mensagens de Sucesso/Erro -->
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= htmlspecialchars($_SESSION['success_message']) ?>
                    </div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($_SESSION['error_message']) ?>
                    </div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="action" value="update_lesson">
                    
                    <div class="form-group">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" id="titulo" name="titulo" class="form-input" value="<?= htmlspecialchars($aula['titulo']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="midia_url" class="form-label">Mídia URL</label>
                        <input type="url" id="midia_url" name="midia_url" class="form-input" value="<?= htmlspecialchars($aula['midia_url']) ?>" placeholder="Insira o link completo com https://">
                    </div>

                    <div class="form-group">
                        <label for="conteudo" class="form-label">Conteúdo</label>
                        <textarea id="conteudo" name="conteudo" class="form-textarea" placeholder="Digite o conteúdo da aula..."><?= htmlspecialchars($aula['conteudo']) ?></textarea>
                    </div>
                </form>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Status -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Status</h3>
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="draft" <?= ($aula['status'] == 'draft') ? 'selected' : '' ?>>Rascunho</option>
                            <option value="published" <?= ($aula['status'] == 'published') ? 'selected' : '' ?>>Publicado</option>
                            <option value="unlisted" <?= ($aula['status'] == 'unlisted') ? 'selected' : '' ?>>Não listado</option>
                        </select>
                    </div>
                </div>

                <!-- Formato -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Formato</h3>
                    <div class="form-group">
                        <label for="formato" class="form-label">Formato</label>
                        <select id="formato" name="formato" class="form-select">
                            <option value="padrao" <?= ($aula['formato'] == 'padrao') ? 'selected' : '' ?>>Padrão</option>
                            <option value="prova" <?= ($aula['formato'] == 'prova') ? 'selected' : '' ?>>Prova</option>
                            <option value="live-youtube" <?= ($aula['formato'] == 'live-youtube') ? 'selected' : '' ?>>Live - Youtube</option>
                            <option value="live-vimeo" <?= ($aula['formato'] == 'live-vimeo') ? 'selected' : '' ?>>Live - Vimeo</option>
                        </select>
                    </div>
                </div>

                <!-- Resumo -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Resumo</h3>
                    <div class="form-group">
                        <textarea id="resumo" name="resumo" class="form-textarea" style="min-height: 100px;" placeholder="Digite um resumo da aula..."><?= htmlspecialchars($aula['resumo']) ?></textarea>
                    </div>
                </div>

                <!-- Ações -->
                <div class="sidebar-section">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-save"></i>
                            Salvar Alterações
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Submeter formulário quando botão for clicado
        document.querySelector('.btn-primary').addEventListener('click', function() {
            document.querySelector('form').submit();
        });
    </script>
</body>
</html>
