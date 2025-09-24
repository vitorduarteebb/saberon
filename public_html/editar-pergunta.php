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

// Obter ID da pergunta da URL
$questionId = $_GET['id'] ?? null;

if (!$questionId) {
    header('Location: relatorios.php');
    exit;
}

// Buscar dados da pergunta no banco de dados
$stmt = $pdo->prepare("SELECT * FROM perguntas WHERE id = ?");
$stmt->execute([$questionId]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$question) {
    header('Location: relatorios.php');
    exit;
}

// Buscar opções da pergunta
$stmt = $pdo->prepare("SELECT * FROM opcoes_pergunta WHERE pergunta_id = ? ORDER BY ordem");
$stmt->execute([$questionId]);
$options = $stmt->fetchAll(PDO::FETCH_ASSOC);

$question['options'] = $options;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pergunta - Saber ON</title>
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

        .save-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .save-btn {
            background: #ff6b9d;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .save-btn:hover {
            background: #ff5a8a;
            transform: translateY(-2px);
        }

        /* Formulário de edição */
        .edit-form {
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            padding: 2rem;
            border: 1px solid #374151;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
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

        .form-textarea {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            color: white;
            width: 100%;
            font-size: 0.875rem;
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .form-textarea::placeholder {
            color: #9ca3af;
        }

        /* Seção de tipo da pergunta */
        .question-type-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #374151;
        }

        .question-type-label {
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .question-type-actions {
            display: flex;
            gap: 0.5rem;
        }

        .type-action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #4b5563;
            border-radius: 50%;
            background: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .type-action-btn:hover {
            border-color: #ff6b9d;
            color: #ff6b9d;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        /* Opções da pergunta */
        .options-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .option-item {
            background-color: #111827;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .option-checkbox {
            width: 20px;
            height: 20px;
            accent-color: #ff6b9d;
        }

        .option-input {
            flex: 1;
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
        }

        .option-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .option-input::placeholder {
            color: #9ca3af;
        }

        .option-actions {
            display: flex;
            gap: 0.5rem;
        }

        .option-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #4b5563;
            border-radius: 50%;
            background: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .option-btn:hover {
            border-color: #ff6b9d;
            color: #ff6b9d;
        }

        .add-option-btn {
            background: #ff6b9d;
            border: none;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            margin-top: 1rem;
        }

        .add-option-btn:hover {
            background: #ff5a8a;
            transform: translateY(-2px);
        }

        /* Configurações adicionais */
        .config-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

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

            .config-grid {
                grid-template-columns: 1fr;
            }

            .option-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .option-actions {
                align-self: flex-end;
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
        <!-- Cabeçalho da página -->
        <div class="page-header">
            <div class="page-title">
                <button class="back-btn" onclick="goBack()">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h1 class="title-text">Editar Pergunta</h1>
            </div>
            <div class="save-section">
                <button class="save-btn" onclick="saveQuestion()">
                    Salvar
                </button>
            </div>
        </div>

        <!-- Formulário de edição -->
        <div class="edit-form">
            <!-- Texto da pergunta -->
            <div class="form-section">
                <div class="section-title">Texto da Pergunta</div>
                <div class="form-group">
                    <textarea class="form-textarea" id="questionText" placeholder="Digite a pergunta aqui..."><?= htmlspecialchars($question['text']) ?></textarea>
                </div>
                <div class="question-type-section">
                    <span class="question-type-label">múltipla</span>
                    <div class="question-type-actions">
                        <button class="type-action-btn" onclick="deleteQuestion()" title="Deletar">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button class="type-action-btn" onclick="editQuestion()" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Opções da pergunta -->
            <div class="form-section">
                <div class="section-title">Opções de Resposta</div>
                <div class="options-list" id="optionsList">
                    <?php foreach ($question['options'] as $index => $option): ?>
                    <div class="option-item">
                        <input type="checkbox" class="option-checkbox" <?= $option['correct'] ? 'checked' : '' ?> onchange="updateCorrectAnswer(this)">
                        <input type="text" class="option-input" value="<?= htmlspecialchars($option['text']) ?>" placeholder="Digite uma opção...">
                        <div class="option-actions">
                            <button class="option-btn" onclick="removeOption(this)" title="Remover">
                                <i class="fas fa-trash"></i>
                            </button>
                            <button class="option-btn" onclick="editOption(this)" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button class="add-option-btn" onclick="addOption()">
                    <i class="fas fa-plus"></i>
                    Adicionar Opção
                </button>
            </div>

            <!-- Feedback -->
            <div class="form-section">
                <div class="section-title">Feedback</div>
                <div class="form-group">
                    <textarea class="form-textarea" id="explanation" placeholder="Digite o feedback para a resposta correta...">Feedback para a resposta correta: Parabéns! Você acertou a resposta. As competências são a combinação de conhecimentos, habilidades e atitudes que uma pessoa possui para desempenhar uma função ou tarefa de forma eficaz.</textarea>
                </div>
            </div>

            <!-- Configurações -->
            <div class="form-section">
                <div class="section-title">Configurações</div>
                <div class="config-grid">
                    <div class="form-group">
                        <label class="form-label">Pontuação</label>
                        <input type="number" class="form-input" id="points" value="10" min="1" max="100">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tempo para responder (em segundos)</label>
                        <input type="number" class="form-input" id="timeLimit" value="30" min="10" max="300">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <span>Ordem aleatória das opções</span>
                        <input type="checkbox" class="toggle-switch" id="randomizeOptions" checked>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </div>
    </main>

    <script>
        let optionCounter = <?= count($question['options']) ?>;

        // Função para voltar
        function goBack() {
            if (confirm('Tem certeza que deseja voltar? As alterações não salvas serão perdidas.')) {
                window.history.back();
            }
        }

        // Função para salvar pergunta
        function saveQuestion() {
            const questionText = document.getElementById('questionText').value;
            const explanation = document.getElementById('explanation').value;
            const points = document.getElementById('points').value;
            const timeLimit = document.getElementById('timeLimit').value;
            const randomizeOptions = document.getElementById('randomizeOptions').checked;

            if (!questionText.trim()) {
                alert('Por favor, digite o texto da pergunta.');
                return;
            }

            // Coletar opções
            const options = [];
            const optionItems = document.querySelectorAll('.option-item');
            let hasCorrectAnswer = false;

            optionItems.forEach((item, index) => {
                const text = item.querySelector('.option-input').value.trim();
                const isCorrect = item.querySelector('.option-checkbox').checked;
                
                if (text) {
                    options.push({
                        text: text,
                        correct: isCorrect
                    });
                    if (isCorrect) hasCorrectAnswer = true;
                }
            });

            if (options.length < 2) {
                alert('A pergunta deve ter pelo menos 2 opções.');
                return;
            }

            if (!hasCorrectAnswer) {
                alert('A pergunta deve ter pelo menos uma resposta correta.');
                return;
            }

            // Simular salvamento
            alert('Pergunta salva com sucesso!');
            console.log('Pergunta salva:', {
                text: questionText,
                options: options,
                explanation: explanation,
                points: points,
                timeLimit: timeLimit,
                randomizeOptions: randomizeOptions
            });
        }

        // Função para adicionar opção
        function addOption() {
            const optionsList = document.getElementById('optionsList');
            const newOption = document.createElement('div');
            newOption.className = 'option-item';
            newOption.innerHTML = `
                <input type="checkbox" class="option-checkbox" onchange="updateCorrectAnswer(this)">
                <input type="text" class="option-input" placeholder="Digite uma opção...">
                <div class="option-actions">
                    <button class="option-btn" onclick="removeOption(this)" title="Remover">
                        <i class="fas fa-trash"></i>
                    </button>
                    <button class="option-btn" onclick="editOption(this)" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            `;
            optionsList.appendChild(newOption);
            optionCounter++;
        }

        // Função para remover opção
        function removeOption(button) {
            if (confirm('Tem certeza que deseja remover esta opção?')) {
                button.closest('.option-item').remove();
            }
        }

        // Função para mover opção para cima
        function moveOptionUp(button) {
            const optionItem = button.closest('.option-item');
            const previousItem = optionItem.previousElementSibling;
            if (previousItem) {
                optionItem.parentNode.insertBefore(optionItem, previousItem);
            }
        }

        // Função para editar opção
        function editOption(button) {
            alert('Editando opção!');
            console.log('Editando opção');
        }

        // Função para deletar pergunta
        function deleteQuestion() {
            if (confirm('Tem certeza que deseja deletar esta pergunta?')) {
                alert('Pergunta deletada!');
                console.log('Pergunta deletada');
            }
        }

        // Função para editar pergunta
        function editQuestion() {
            alert('Editando pergunta!');
            console.log('Editando pergunta');
        }

        // Função para atualizar resposta correta
        function updateCorrectAnswer(checkbox) {
            // Aqui você pode adicionar lógica adicional se necessário
            console.log('Resposta correta atualizada:', checkbox.checked);
        }
    </script>
</body>
</html>
