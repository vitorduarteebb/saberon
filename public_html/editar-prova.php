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

// Obter ID da prova da URL
$provaId = $_GET['id'] ?? null;

if (!$provaId) {
    header('Location: relatorios.php');
    exit;
}

// Buscar dados da prova no banco de dados
$stmt = $pdo->prepare("SELECT * FROM provas WHERE id = ?");
$stmt->execute([$provaId]);
$prova = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prova) {
    header('Location: relatorios.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações da Prova - Saber ON</title>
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

        .header {
            background-color: #1a1a1a;
            padding: 1rem 2rem;
            border-bottom: 1px solid #333;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff6b9d, #ff8fab);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .brand-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff6b9d, #ff8fab);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        .user-details h3 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .user-details p {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Navegação por abas */
        .tabs {
            display: flex;
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            overflow-x: auto;
        }

        .tab {
            padding: 1rem 1.5rem;
            cursor: pointer;
            border: none;
            background: none;
            color: #9ca3af;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .tab:hover {
            color: white;
        }

        .tab.active {
            color: white;
            border-bottom: 2px solid #ff6b9d;
        }

        /* Cabeçalho da página */
        .page-header {
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .back-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .back-btn:hover {
            background-color: #374151;
        }

        .title-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
        }

        .edit-questions-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .edit-questions-btn {
            background: #ff6b9d;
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

        .edit-questions-btn:hover {
            background: #ff5a8a;
            transform: translateY(-2px);
        }

        /* Formulário de configurações */
        .config-form {
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            padding: 2rem;
            border: 1px solid #374151;
        }

        .config-section {
            margin-bottom: 2rem;
        }

        .config-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
        }

        .section-description {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
            margin-bottom: 0.5rem;
        }

        .form-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            color: white;
            width: 100%;
            font-size: 0.875rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        /* Toggle switches */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 3rem;
            height: 1.5rem;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #374151;
            transition: 0.4s;
            border-radius: 1.5rem;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 1.125rem;
            width: 1.125rem;
            left: 0.1875rem;
            bottom: 0.1875rem;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #ff6b9d;
        }

        input:checked + .slider:before {
            transform: translateX(1.5rem);
        }

        /* Configurações com toggle e input */
        .config-with-input {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .config-with-input .toggle-switch {
            flex-shrink: 0;
        }

        .config-with-input .form-input {
            width: 120px;
        }

        .config-with-input .form-label {
            margin-bottom: 0;
        }

        /* Radio-like toggles */
        .radio-toggles {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
        }

        .radio-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .radio-toggle input[type="radio"] {
            display: none;
        }

        .radio-toggle .toggle-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #4b5563;
            position: relative;
            transition: all 0.2s;
        }

        .radio-toggle input[type="radio"]:checked + .toggle-indicator {
            border-color: #ff6b9d;
            background-color: #ff6b9d;
        }

        .radio-toggle input[type="radio"]:checked + .toggle-indicator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background-color: white;
            border-radius: 50%;
        }

        .radio-toggle-label {
            color: white;
            font-size: 0.875rem;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .config-with-input {
                flex-direction: column;
                align-items: flex-start;
            }

            .radio-toggles {
                flex-direction: column;
                gap: 1rem;
            }

            .tabs {
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .tab {
                padding: 0.75rem 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-brand">
                <div class="logo">SO</div>
                <div class="brand-name">Saber ON</div>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div class="user-details">
                    <h3><?= htmlspecialchars($user['name']) ?></h3>
                    <p><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <a href="logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <!-- Navegação por abas -->
        <div class="tabs">
            <button class="tab" onclick="switchTab('conteudo')">Conteúdo</button>
            <button class="tab active" onclick="switchTab('provas')">Provas</button>
            <button class="tab" onclick="switchTab('certificado')">Certificado</button>
            <button class="tab" onclick="switchTab('exibicao')">Exibição</button>
            <button class="tab" onclick="switchTab('gamificacao')">Gamificação</button>
            <button class="tab" onclick="switchTab('definicoes')">Definições</button>
        </div>

        <!-- Cabeçalho da página -->
        <div class="page-header">
            <div class="page-title">
                <button class="back-btn" onclick="goBack()">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h1 class="title-text">Configurações da Prova</h1>
            </div>
            <div class="edit-questions-section">
                <button class="edit-questions-btn" onclick="editQuestions()">
                    Editar perguntas
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Formulário de configurações -->
        <div class="config-form">
            <!-- Título -->
            <div class="config-section">
                <div class="section-title">Título</div>
                <div class="form-group">
                    <input type="text" class="form-input" value="<?= htmlspecialchars($prova['titulo']) ?>" placeholder="Digite o título da prova">
                </div>
            </div>

            <!-- Exige nota mínima -->
            <div class="config-section">
                <div class="section-title">Exige nota mínima?</div>
                <div class="section-description">O aluno precisará atingir a nota de corte para ser aprovado.</div>
                <div class="config-with-input">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                    <input type="number" class="form-input" value="70" min="0" max="100">
                    <span class="form-label">Porcentagem mínima para aprovação</span>
                </div>
            </div>

            <!-- Sempre exibir nota -->
            <div class="config-section">
                <div class="section-title">Sempre exibir nota</div>
                <div class="section-description">Sempre exibir nota da prova (resultado)</div>
                <div class="form-group">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Prova pode ser refeita -->
            <div class="config-section">
                <div class="section-title">Essa prova pode ser refeita?</div>
                <div class="section-description">Você pode escolher apenas se o aluno for reprovado na aula, ou mesmo caso ele já tenha sido aprovado... ideal para simulados.</div>
                <div class="radio-toggles">
                    <label class="radio-toggle">
                        <input type="radio" name="retake_option" value="reprovado" checked>
                        <span class="toggle-indicator"></span>
                        <span class="radio-toggle-label">Caso Reprovado</span>
                    </label>
                    <label class="radio-toggle">
                        <input type="radio" name="retake_option" value="aprovado">
                        <span class="toggle-indicator"></span>
                        <span class="radio-toggle-label">Mesmo se Aprovado</span>
                    </label>
                </div>
            </div>

            <!-- Exibir resposta correta -->
            <div class="config-section">
                <div class="section-title">Exibir resposta correta?</div>
                <div class="section-description">Ao responder uma questão a plataforma mudará a cor da alternativa correta para verde.</div>
                <div class="form-group">
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Sortear perguntas -->
            <div class="config-section">
                <div class="section-title">Sortear perguntas?</div>
                <div class="section-description">A cada tentativa de avaliação as perguntas serão embaralhadas.</div>
                <div class="config-with-input">
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                    <input type="number" class="form-input" value="10" min="1" max="100">
                    <span class="form-label">Número máximo de perguntas</span>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Função para alternar abas
        function switchTab(tabName) {
            // Remove active de todas as abas
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Adiciona active na aba clicada
            event.target.classList.add('active');
            
            // Aqui você pode adicionar lógica para mostrar conteúdo diferente
            console.log(`Aba "${tabName}" clicada`);
        }

        // Função para voltar
        function goBack() {
            if (confirm('Tem certeza que deseja voltar? As alterações não salvas serão perdidas.')) {
                window.history.back();
            }
        }

        // Função para editar perguntas
        function editQuestions() {
            // Esta função pode redirecionar para uma página de edição de perguntas
            alert('Funcionalidade de editar perguntas em desenvolvimento');
        }

        // Funcionalidade dos toggles
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const sectionTitle = this.closest('.config-section').querySelector('.section-title').textContent;
                console.log(`${sectionTitle}: ${this.checked ? 'Ativado' : 'Desativado'}`);
            });
        });

        // Funcionalidade dos radio toggles
        document.querySelectorAll('input[name="retake_option"]').forEach(radio => {
            radio.addEventListener('change', function() {
                console.log(`Opção de refazer prova: ${this.value}`);
            });
        });

        // Funcionalidade dos inputs
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('input', function() {
                const sectionTitle = this.closest('.config-section').querySelector('.section-title').textContent;
                console.log(`${sectionTitle}: ${this.value}`);
            });
        });
    </script>
</body>
</html>