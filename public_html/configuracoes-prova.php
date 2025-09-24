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

// Obter ID do produto da URL
$produto_id = (int)($_GET['produto_id'] ?? 0);

if (!$produto_id) {
    header('Location: vitrines.php');
    exit;
}

// Buscar dados do produto
$stmt = $pdo->prepare("SELECT * FROM vitrine_produtos WHERE id = ?");
$stmt->execute([$produto_id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header('Location: vitrines.php');
    exit;
}

// Processar salvamento da prova
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_test') {
    $titulo = trim($_POST['titulo'] ?? '');
    $exige_nota_minima = isset($_POST['exige_nota_minima']) ? 1 : 0;
    $nota_minima = (float)($_POST['nota_minima'] ?? 0);
    $sempre_exibir_nota = isset($_POST['sempre_exibir_nota']) ? 1 : 0;
    $pode_refazer_reprovado = isset($_POST['pode_refazer_reprovado']) ? 1 : 0;
    $pode_refazer_aprovado = isset($_POST['pode_refazer_aprovado']) ? 1 : 0;
    $exibir_resposta_correta = isset($_POST['exibir_resposta_correta']) ? 1 : 0;
    $sortear_perguntas = isset($_POST['sortear_perguntas']) ? 1 : 0;
    $misturar_respostas = isset($_POST['misturar_respostas']) ? 1 : 0;
    $duracao_prova = (int)($_POST['duracao_prova'] ?? 0);
    
    if ($titulo) {
        try {
            // Criar tabela para provas se não existir
            $stmt = $pdo->prepare("
                CREATE TABLE IF NOT EXISTS produto_provas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    produto_id INT NOT NULL,
                    titulo VARCHAR(255) NOT NULL,
                    exige_nota_minima BOOLEAN DEFAULT FALSE,
                    nota_minima DECIMAL(5,2) DEFAULT 0,
                    sempre_exibir_nota BOOLEAN DEFAULT FALSE,
                    pode_refazer_reprovado BOOLEAN DEFAULT FALSE,
                    pode_refazer_aprovado BOOLEAN DEFAULT FALSE,
                    exibir_resposta_correta BOOLEAN DEFAULT FALSE,
                    sortear_perguntas BOOLEAN DEFAULT FALSE,
                    misturar_respostas BOOLEAN DEFAULT FALSE,
                    duracao_prova INT DEFAULT 0,
                    status VARCHAR(50) DEFAULT 'draft',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (produto_id) REFERENCES vitrine_produtos(id) ON DELETE CASCADE
                )
            ");
            $stmt->execute();
            
            // Inserir nova prova
            $stmt = $pdo->prepare("
                INSERT INTO produto_provas (
                    produto_id, titulo, exige_nota_minima, nota_minima, sempre_exibir_nota,
                    pode_refazer_reprovado, pode_refazer_aprovado, exibir_resposta_correta,
                    sortear_perguntas, misturar_respostas, duracao_prova, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'draft')
            ");
            $stmt->execute([
                $produto_id, $titulo, $exige_nota_minima, $nota_minima, $sempre_exibir_nota,
                $pode_refazer_reprovado, $pode_refazer_aprovado, $exibir_resposta_correta,
                $sortear_perguntas, $misturar_respostas, $duracao_prova
            ]);
            
            $_SESSION['success_message'] = "Prova '{$titulo}' criada com sucesso!";
            
            // Redirecionar para produto-detalhes
            header('Location: produto-detalhes.php?id=' . $produto_id);
            exit;
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erro ao criar prova: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Título da prova é obrigatório!";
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
    <title>Configurações da Prova - <?= htmlspecialchars($produto['produto_nome']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #111827;
            color: white;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .back-btn {
            background-color: #374151;
            border: none;
            border-radius: 50%;
            width: 2.5rem;
            height: 2.5rem;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .back-btn:hover {
            background-color: #4b5563;
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
        }

        .edit-questions-btn {
            background: #ff6b9d;
            border: none;
            border-radius: 1.5rem;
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
            transform: translateY(-1px);
        }

        /* Form */
        .form-container {
            background-color: #1f2937;
            border-radius: 0.75rem;
            padding: 2rem;
            border: 1px solid #374151;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            color: white;
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .form-input {
            width: 100%;
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .form-description {
            color: #9ca3af;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            line-height: 1.5;
        }

        /* Toggle Switch */
        .toggle-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }

        .toggle-content {
            flex: 1;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 3rem;
            height: 1.5rem;
            flex-shrink: 0;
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
            background-color: #4b5563;
            transition: 0.2s;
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
            transition: 0.2s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #ff6b9d;
        }

        input:checked + .slider:before {
            transform: translateX(1.5rem);
        }

        /* Sub-options */
        .sub-options {
            margin-top: 1rem;
            padding-left: 1rem;
        }

        .sub-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .sub-option-label {
            color: white;
            font-weight: 500;
            font-size: 0.875rem;
        }

        /* Alert Messages */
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

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .toggle-container {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <button class="back-btn" onclick="history.back()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h1 class="header-title">Configurações da Prova</h1>
            <button class="edit-questions-btn" onclick="editQuestions()">
                Editar perguntas
                <i class="fas fa-arrow-right"></i>
            </button>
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

        <!-- Form -->
        <form method="POST" class="form-container">
            <input type="hidden" name="action" value="save_test">
            <input type="hidden" name="produto_id" value="<?= $produto_id ?>">

            <!-- Título -->
            <div class="form-group">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" id="titulo" name="titulo" class="form-input" value="teste" required>
            </div>

            <!-- Exige nota mínima -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Exige nota mínima?</label>
                        <div class="form-description">
                            O aluno precisará atingir a nota de corte para ser aprovado.
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="exige_nota_minima" id="exige_nota_minima">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Sempre exibir nota -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Sempre exibir nota</label>
                        <div class="form-description">
                            Sempre exibir nota da prova (resultado)
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="sempre_exibir_nota" id="sempre_exibir_nota">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Essa prova pode ser refeita -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Essa prova pode ser refeita?</label>
                        <div class="form-description">
                            Você pode escolher apenas se o aluno for reprovado na aula, ou mesmo caso ele já tenha sido aprovado... ideal para simulados.
                        </div>
                        <div class="sub-options">
                            <div class="sub-option">
                                <span class="sub-option-label">Caso Reprovado</span>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="pode_refazer_reprovado" id="pode_refazer_reprovado">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="sub-option">
                                <span class="sub-option-label">Mesmo se Aprovado</span>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="pode_refazer_aprovado" id="pode_refazer_aprovado">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exibir resposta correta -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Exibir resposta correta?</label>
                        <div class="form-description">
                            Ao responder uma questão a plataforma mudará a cor da alternativa correta para verde.
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="exibir_resposta_correta" id="exibir_resposta_correta">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Sortear perguntas -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Sortear perguntas?</label>
                        <div class="form-description">
                            A cada tentativa de avaliação as perguntas serão embaralhadas.
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="sortear_perguntas" id="sortear_perguntas">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Misturar respostas -->
            <div class="form-group">
                <div class="toggle-container">
                    <div class="toggle-content">
                        <label class="form-label">Misturar respostas?</label>
                        <div class="form-description">
                            A cada tentativa de avaliação as alternativas serão embaralhadas.
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="misturar_respostas" id="misturar_respostas">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Duração da Prova -->
            <div class="form-group">
                <label for="duracao_prova" class="form-label">Duração da Prova</label>
                <input type="number" id="duracao_prova" name="duracao_prova" class="form-input" placeholder="Tempo em minutos para realizar a prova" min="0">
                <div class="form-description">
                    Tempo em minutos para realizar a prova
                </div>
            </div>

            <!-- Botão Salvar -->
            <div class="form-group">
                <button type="submit" class="edit-questions-btn" style="width: 100%;">
                    <i class="fas fa-save"></i>
                    Salvar Configurações
                </button>
            </div>
        </form>
    </div>

    <script>
        function editQuestions() {
            alert('Funcionalidade "Editar perguntas" em desenvolvimento!');
        }

        // Funcionalidade dos toggles
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                console.log(`Toggle ${this.name}: ${this.checked}`);
            });
        });
    </script>
</body>
</html>