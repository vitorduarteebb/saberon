<?php
require_once 'config/init.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Verificar se é admin
if ($_SESSION['user_role'] !== 'admin') {
    $_SESSION['error_message'] = 'Acesso negado. Apenas administradores podem acessar as configurações.';
    header('Location: dashboard.php');
    exit();
}

// Processar ações
$action = $_POST['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
    try {
        if ($action === 'update_system_settings') {
            $site_name = trim($_POST['site_name'] ?? '');
            $site_email = trim($_POST['site_email'] ?? '');
            $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
            
            // Criar tabela de configurações se não existir
            $pdo->exec("CREATE TABLE IF NOT EXISTS system_settings (
                id INT PRIMARY KEY AUTO_INCREMENT,
                setting_key VARCHAR(100) UNIQUE,
                setting_value TEXT,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            // Salvar configurações
            $settings = [
                'site_name' => $site_name,
                'site_email' => $site_email,
                'maintenance_mode' => $maintenance_mode
            ];
            
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$key, $value, $value]);
            }
            
            $_SESSION['success_message'] = 'Configurações salvas com sucesso!';
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = 'Erro ao salvar configurações: ' . $e->getMessage();
    }
    
    header('Location: configuracoes.php');
    exit();
}

// Buscar configurações atuais
$settings = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    // Tabela não existe ainda, usar valores padrão
}

$site_name = $settings['site_name'] ?? 'Saber ON';
$site_email = $settings['site_email'] ?? 'contato@saberon.com.br';
$maintenance_mode = $settings['maintenance_mode'] ?? '0';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0f0f;
            color: #fff;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }

        .breadcrumb a {
            color: #9ca3af;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #60a5fa;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            color: #fff;
        }

        .page-description {
            color: #9ca3af;
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }

        .settings-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            overflow: hidden;
        }

        .settings-card-header {
            background: #000000;
            padding: 1.5rem;
            border-bottom: 1px solid #374151;
        }

        .settings-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .settings-card-body {
            padding: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 8px;
            color: #fff;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .toggle-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 28px;
            background: #374151;
            border-radius: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .toggle-switch.active {
            background: #3b82f6;
        }

        .toggle-handle {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: transform 0.2s;
        }

        .toggle-switch.active .toggle-handle {
            transform: translateX(22px);
        }

        .toggle-label {
            font-size: 0.875rem;
            color: #e5e7eb;
        }

        .toggle-description {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-top: 0.25rem;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #374151;
            color: #e5e7eb;
            border: 1px solid #4b5563;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #60a5fa;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-action {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .quick-action:hover {
            background: #374151;
            border-color: #60a5fa;
        }

        .quick-action-icon {
            font-size: 2rem;
            color: #60a5fa;
            margin-bottom: 1rem;
        }

        .quick-action-title {
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .quick-action-description {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .settings-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="breadcrumb">
                <a href="dashboard.php">Dashboard</a>
                <span>/</span>
                <span>Configurações</span>
            </div>
            <h1 class="page-title">Configurações do Sistema</h1>
            <p class="page-description">Gerencie as configurações gerais da plataforma</p>
        </div>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <!-- Estatísticas do Sistema -->
        <div class="stats-grid">
            <?php
            try {
                $totalUsers = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
                $totalVitrines = $pdo->query("SELECT COUNT(*) FROM vitrines")->fetchColumn();
                $totalProdutos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
                $totalCertificados = $pdo->query("SELECT COUNT(*) FROM certificados")->fetchColumn();
            } catch (Exception $e) {
                $totalUsers = $totalVitrines = $totalProdutos = $totalCertificados = 0;
            }
            ?>
            <div class="stat-card">
                <div class="stat-number"><?= $totalUsers ?></div>
                <div class="stat-label">Usuários</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalVitrines ?></div>
                <div class="stat-label">Vitrines</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalProdutos ?></div>
                <div class="stat-label">Produtos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalCertificados ?></div>
                <div class="stat-label">Certificados</div>
            </div>
        </div>

        <div class="settings-grid">
            <!-- Configurações Gerais -->
            <div class="settings-card">
                <div class="settings-card-header">
                    <h2 class="settings-card-title">
                        <i class="fas fa-cog"></i>
                        Configurações Gerais
                    </h2>
                </div>
                <div class="settings-card-body">
                    <form method="post">
                        <input type="hidden" name="action" value="update_system_settings">
                        
                        <div class="form-group">
                            <label class="form-label">Nome do Site</label>
                            <input type="text" name="site_name" class="form-input" value="<?= htmlspecialchars($site_name) ?>" placeholder="Nome da plataforma">
                        </div>

                        <div class="form-group">
                            <label class="form-label">E-mail de Contato</label>
                            <input type="email" name="site_email" class="form-input" value="<?= htmlspecialchars($site_email) ?>" placeholder="contato@saberon.com.br">
                        </div>

                        <div class="form-group">
                            <div class="toggle-container">
                                <div class="toggle-switch <?= $maintenance_mode ? 'active' : '' ?>" onclick="toggleSwitch(this)">
                                    <div class="toggle-handle"></div>
                                </div>
                                <div>
                                    <div class="toggle-label">Modo de Manutenção</div>
                                    <div class="toggle-description">Bloquear acesso de usuários durante manutenção</div>
                                </div>
                            </div>
                            <input type="hidden" name="maintenance_mode" value="<?= $maintenance_mode ? '1' : '0' ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Salvar Configurações
                        </button>
                    </form>
                </div>
            </div>

            <!-- Configurações de Segurança -->
            <div class="settings-card">
                <div class="settings-card-header">
                    <h2 class="settings-card-title">
                        <i class="fas fa-shield-alt"></i>
                        Segurança
                    </h2>
                </div>
                <div class="settings-card-body">
                    <div class="section-title">
                        <i class="fas fa-key"></i>
                        Política de Senhas
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Configure as regras de segurança para senhas dos usuários.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-edit"></i>
                        Configurar Política
                    </button>

                    <div class="section-title" style="margin-top: 2rem;">
                        <i class="fas fa-user-shield"></i>
                        Controle de Acesso
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Gerencie permissões e níveis de acesso.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-users-cog"></i>
                        Gerenciar Permissões
                    </button>
                </div>
            </div>

            <!-- Configurações de E-mail -->
            <div class="settings-card">
                <div class="settings-card-header">
                    <h2 class="settings-card-title">
                        <i class="fas fa-envelope"></i>
                        E-mail
                    </h2>
                </div>
                <div class="settings-card-body">
                    <div class="section-title">
                        <i class="fas fa-server"></i>
                        Configurações SMTP
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Configure o servidor de e-mail para envio de notificações.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-cog"></i>
                        Configurar SMTP
                    </button>

                    <div class="section-title" style="margin-top: 2rem;">
                        <i class="fas fa-paper-plane"></i>
                        Templates de E-mail
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Personalize os templates de e-mail enviados aos usuários.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-edit"></i>
                        Editar Templates
                    </button>
                </div>
            </div>

            <!-- Backup e Manutenção -->
            <div class="settings-card">
                <div class="settings-card-header">
                    <h2 class="settings-card-title">
                        <i class="fas fa-database"></i>
                        Backup e Manutenção
                    </h2>
                </div>
                <div class="settings-card-body">
                    <div class="section-title">
                        <i class="fas fa-download"></i>
                        Backup do Sistema
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Crie backups regulares dos dados do sistema.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-download"></i>
                        Criar Backup
                    </button>

                    <div class="section-title" style="margin-top: 2rem;">
                        <i class="fas fa-broom"></i>
                        Limpeza de Dados
                    </div>
                    <p style="color: #9ca3af; margin-bottom: 1rem;">Remova dados antigos e otimize o banco de dados.</p>
                    
                    <button class="btn btn-secondary" onclick="alert('Funcionalidade em desenvolvimento')">
                        <i class="fas fa-trash-alt"></i>
                        Limpar Dados Antigos
                    </button>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="quick-actions">
            <a href="usuarios.php" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="quick-action-title">Gerenciar Usuários</div>
                <div class="quick-action-description">Visualizar e editar usuários do sistema</div>
            </a>

            <a href="vitrines.php" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="quick-action-title">Gerenciar Vitrines</div>
                <div class="quick-action-description">Configurar vitrines e produtos</div>
            </a>

            <a href="relatorios.php" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="quick-action-title">Relatórios</div>
                <div class="quick-action-description">Visualizar relatórios e estatísticas</div>
            </a>

            <a href="tags.php" class="quick-action">
                <div class="quick-action-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="quick-action-title">Gerenciar Tags</div>
                <div class="quick-action-description">Criar e organizar tags de usuários</div>
            </a>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        function toggleSwitch(element) {
            element.classList.toggle('active');
            const hiddenInput = element.parentElement.querySelector('input[type="hidden"]');
            hiddenInput.value = element.classList.contains('active') ? '1' : '0';
        }
    </script>
</body>
</html>
