<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user = [
    'name' => $_SESSION['user_name'],
    'role' => $_SESSION['user_role']
];

// Receber ID do certificado via URL
$certificateId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$certificateId) {
    header('Location: relatorios.php');
    exit;
}

// Buscar dados do certificado no banco de dados
$stmt = $pdo->prepare("SELECT * FROM certificados WHERE id = ?");
$stmt->execute([$certificateId]);
$certificate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$certificate) {
    header('Location: relatorios.php');
    exit;
}

// Valores padrão para evitar avisos de índice indefinido
$defaults = [
    'active' => 0,
    'available_in' => 'always',
    'unique_issuance' => 0,
    'print_back' => 0,
    'teacher' => '',
    'workload' => '',
    'content' => ''
];
$certificate = array_merge($defaults, $certificate);

// Buscar dados da prova associada se existir
if ($certificate['prova_id']) {
    $stmt = $pdo->prepare("SELECT titulo FROM provas WHERE id = ?");
    $stmt->execute([$certificate['prova_id']]);
    $prova = $stmt->fetch(PDO::FETCH_ASSOC);
    $certificate['test_name'] = $prova['titulo'] ?? '';
} else {
    $certificate['test_name'] = '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saber ON - Editar Certificado</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;550;600;700&display=swap" rel="stylesheet">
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

        .header {
            background-color: #1f2937;
            border-bottom: 1px solid #374151;
            padding: 1rem 0;
        }

        .header-content {
            width: 100%;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #60a5fa;
        }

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
        }

        .nav-item:hover, .nav-item.active {
            color: #ef4444;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .search-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            color: white;
            width: 200px;
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        .icon-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: color 0.2s;
        }

        .icon-btn:hover {
            color: white;
        }

        .main-content {
            width: 100%;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .breadcrumb {
            margin-bottom: 1rem;
        }

        .breadcrumb a {
            color: white;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-title {
            font-size: 2rem;
            font-weight: bold;
            color: white;
            margin-bottom: 2rem;
        }

        .tabs {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .tab {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .tab:hover {
            color: white;
        }

        .tab.active {
            color: #60a5fa;
            border-bottom-color: #60a5fa;
        }

        .form-container {
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.5rem;
        }

        .section-description {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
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
            background-color: #3b82f6;
        }

        input:checked + .slider:before {
            transform: translateX(1.5rem);
        }

        .dropdown {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            color: white;
            width: 100%;
            font-size: 0.875rem;
            cursor: pointer;
        }

        .dropdown:focus {
            outline: none;
            border-color: #3b82f6;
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
            border-color: #3b82f6;
        }

        .form-input::placeholder {
            color: #9ca3af;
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
            border-color: #3b82f6;
        }

        .form-textarea::placeholder {
            color: #9ca3af;
        }

        .dropdown-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .dropdown-group .dropdown {
            flex: 1;
        }

        /* Seção Imagem */
        .image-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }

        .reference-btn {
            background: transparent;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            color: #3b82f6;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: flex-start;
        }

        .reference-btn:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        .certificate-preview {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #333;
        }

        .certificate-design {
            background: #000;
            border-radius: 12px;
            padding: 30px;
            min-height: 280px;
            position: relative;
            overflow: hidden;
        }

        .cert-border {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 3px solid #87ceeb;
            border-radius: 12px;
            background: linear-gradient(45deg, transparent 0%, rgba(135, 206, 235, 0.1) 50%, transparent 100%);
        }

        .cert-content {
            position: relative;
            z-index: 2;
            color: #87ceeb;
            text-align: center;
            font-family: 'Arial', sans-serif;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .cert-title {
            font-size: 48px;
            font-weight: bold;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-style: italic;
        }

        .cert-subtitle {
            font-size: 18px;
            margin: 20px 0;
            opacity: 0.9;
        }

        .cert-course {
            font-size: 16px;
            margin: 20px 0;
            line-height: 1.4;
            opacity: 0.8;
        }

        .cert-decoration {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            background: radial-gradient(circle, #87ceeb 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.6;
        }

        .cert-logo {
            position: absolute;
            bottom: 20px;
            left: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .logo-toggle {
            width: 20px;
            height: 12px;
            background: #3b82f6;
            border-radius: 6px;
            position: relative;
        }

        .logo-toggle::after {
            content: '';
            position: absolute;
            right: 2px;
            top: 2px;
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .upload-section {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .upload-btn {
            background: #3b82f6;
            border: none;
            border-radius: 8px;
            color: white;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .upload-info {
            color: #888;
            font-size: 12px;
            margin-left: 10px;
        }

        .remove-btn {
            background: transparent;
            border: 1px solid #3b82f6;
            border-radius: 8px;
            color: #3b82f6;
            padding: 10px 16px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background: #2563eb;
            color: white;
        }

        /* Seção Textos */
        .text-info {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .text-info li {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }

        .text-configs {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .text-config {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: #111827;
            border-radius: 0.5rem;
            border: 1px solid #374151;
        }

        .config-label {
            font-size: 1rem;
            font-weight: 500;
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .config-controls {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .color-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.25rem;
            padding: 0.5rem;
            color: white;
            width: 80px;
            font-size: 0.875rem;
        }

        .color-input:focus {
            outline: none;
            border-color: #ef4444;
        }

        .color-swatch {
            width: 2rem;
            height: 2rem;
            border-radius: 0.25rem;
            border: 1px solid #4b5563;
            cursor: pointer;
        }

        .font-dropdown {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
            cursor: pointer;
            min-width: 150px;
        }

        .font-dropdown:focus {
            outline: none;
            border-color: #ef4444;
        }

        /* Seção QRCode */
        .qrcode-configs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .qrcode-config {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .qrcode-config .config-label {
            font-size: 1rem;
            font-weight: 500;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .qrcode-config .config-controls {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .whatsapp-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 3rem;
            height: 3rem;
            background-color: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .nav {
                display: none;
            }
            
            .search-input {
                width: 150px;
            }

            .tabs {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .dropdown-group {
                flex-direction: column;
            }

            .image-actions {
                flex-direction: column;
            }

            .upload-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .text-config {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .config-controls {
                flex-wrap: wrap;
            }

            .qrcode-configs {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="breadcrumb">
            <a href="relatorios-home.php">← Voltar para Relatórios</a>
        </div>
        
        <h1 class="page-title">Editar Certificado</h1>
        
        <div class="tabs">
            <a href="#" class="tab">Conteúdo</a>
            <a href="#" class="tab">Provas</a>
            <a href="#" class="tab active">Certificado</a>
            <a href="#" class="tab">Exibição</a>
            <a href="#" class="tab">Gamificação</a>
            <a href="#" class="tab">Definições</a>
        </div>

        <div class="form-container">
            <!-- Ativar certificado -->
            <div class="form-section">
                <div class="section-title">Ativar certificado</div>
                <div class="section-description">Ativar a emissão de certificados para esse produto?</div>
                <label class="toggle-switch">
                    <input type="checkbox" <?= $certificate['active'] ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>

            <!-- Disponível em -->
            <div class="form-section">
                <div class="section-title">Disponível em</div>
                <div class="section-description">Forma pela qual o certificado será disponibilizado para o aluno</div>
                <div class="dropdown-group">
                    <select class="dropdown" id="availableIn">
                        <option value="always" <?= $certificate['available_in'] == 'always' ? 'selected' : '' ?>>Sempre disponível</option>
                        <option value="1week" <?= $certificate['available_in'] == '1week' ? 'selected' : '' ?>>em 1 semana</option>
                        <option value="2weeks" <?= $certificate['available_in'] == '2weeks' ? 'selected' : '' ?>>em 2 semanas</option>
                        <option value="3weeks" <?= $certificate['available_in'] == '3weeks' ? 'selected' : '' ?>>em 3 semanas</option>
                        <option value="1month" <?= $certificate['available_in'] == '1month' ? 'selected' : '' ?>>em 1 mês</option>
                        <option value="2months" <?= $certificate['available_in'] == '2months' ? 'selected' : '' ?>>em 2 meses</option>
                        <option value="75percent" <?= $certificate['available_in'] == '75percent' ? 'selected' : '' ?>>após concluído 75%</option>
                        <option value="80percent" <?= $certificate['available_in'] == '80percent' ? 'selected' : '' ?>>após concluído 80%</option>
                        <option value="85percent" <?= $certificate['available_in'] == '85percent' ? 'selected' : '' ?>>após concluído 85%</option>
                        <option value="90percent" <?= $certificate['available_in'] == '90percent' ? 'selected' : '' ?>>após concluído 90%</option>
                        <option value="95percent" <?= $certificate['available_in'] == '95percent' ? 'selected' : '' ?>>após concluído 95%</option>
                        <option value="test" <?= $certificate['available_in'] == 'test' ? 'selected' : '' ?>>ao realizar uma prova</option>
                    </select>
                    <select class="dropdown" id="testSelect">
                        <option value="1" <?= $certificate['test_name'] == 'Avaliação Final- Foi Promovido e Agora? Crie sua Rotina de Trabalho e Atenda as Perspectivas da Empresa.' ? 'selected' : '' ?>>Avaliação Final- Foi Promovido e Agora? Crie sua Rotina de Trabalho e Atenda as Perspectivas da Empresa.</option>
                    </select>
                </div>
            </div>

            <!-- Emissão Única -->
            <div class="form-section">
                <div class="section-title">Emissão Única</div>
                <div class="section-description">Cada aluno só pode emitir o certificado uma única vez. Após a emissão o mesmo certificado sempre será exibido em futuras solicitações.</div>
                <label class="toggle-switch">
                    <input type="checkbox" <?= $certificate['unique_issuance'] ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>

            <!-- Imprimir verso -->
            <div class="form-section">
                <div class="section-title">Imprimir verso</div>
                <div class="section-description">Imprime verso do certificado com mais informações sobre curso e com a listagem de conteúdos.</div>
                <label class="toggle-switch">
                    <input type="checkbox" <?= $certificate['print_back'] ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>

            <!-- Ministrado por -->
            <div class="form-section">
                <div class="section-title">Ministrado por</div>
                <div class="section-description">Nome do professor do produto</div>
                <input type="text" class="form-input" placeholder="Digite o nome do professor" value="<?= htmlspecialchars($certificate['teacher']) ?>">
            </div>

            <!-- Carga horária -->
            <div class="form-section">
                <div class="section-title">Carga horária</div>
                <div class="section-description">Horas de duração do produto</div>
                <input type="text" class="form-input" placeholder="Ex: 20 horas/aula" value="<?= htmlspecialchars($certificate['workload']) ?>">
            </div>

            <!-- Conteúdo Programático -->
            <div class="form-section">
                <div class="section-title">Conteúdo Programático</div>
                <textarea class="form-textarea" placeholder="Digite o conteúdo programático do curso"><?= htmlspecialchars($certificate['content']) ?></textarea>
            </div>

            <!-- Imagem -->
            <div class="form-section">
                <div class="section-title">Imagem</div>
                <div class="section-description">Imagem de fundo do certificado, não é possível adicionar mais informações, apenas Nome e Data.</div>
                
                <div class="image-actions">
                    <button class="reference-btn" onclick="downloadReference()">
                        <i class="fas fa-download"></i>
                        Baixar JPEG de referência
                    </button>
                    <button class="reference-btn" onclick="issueCertificate()">
                        <i class="fas fa-check"></i>
                        Emitir um certificado
                    </button>
                </div>

                <div class="certificate-preview">
                    <div class="certificate-design">
                        <div class="cert-border"></div>
                        <div class="cert-content">
                            <h1 class="cert-title">Certificado</h1>
                            <p class="cert-subtitle">O Saber On certifica que</p>
                            <p class="cert-course">concluiu o curso Foi Promovida e agora? Crie sua Rotina de Trabalho e atenda as Perspectivas</p>
                            <div class="cert-decoration"></div>
                            <div class="cert-logo">
                                <span>Saber ON</span>
                                <div class="logo-toggle"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="upload-section">
                    <button class="upload-btn" onclick="uploadImage()">
                        <i class="fas fa-upload"></i>
                        Enviar
                    </button>
                    <span class="upload-info">JPEG - 3508 x 2480px até 2mb</span>
                    <button class="remove-btn" onclick="removeImage()">
                        <i class="fas fa-trash"></i>
                        Remover
                    </button>
                </div>
            </div>

            <!-- Textos -->
            <div class="form-section">
                <div class="section-title">Textos</div>
                <div class="section-description">Textos e fontes que serão impressos no certificado</div>
                <ul class="text-info">
                    <li>Não é possível alterar o posicionamento dos textos.</li>
                    <li>Caso eles aparentem ser maiores do que o normal verifique a dimensão do seu template enviado, o tamanho correto é: 3508 x 2480px</li>
                </ul>

                <div class="text-configs">
                    <!-- Nome -->
                    <div class="text-config">
                        <div class="config-label">Nome</div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#ffffff">
                            <div class="color-swatch" style="background-color: #ffffff"></div>
                            <select class="font-dropdown">
                                <option>Arial</option>
                                <option>Arial Bold</option>
                                <option>Arial Bold Italic</option>
                                <option>Georgia</option>
                                <option>Georgia Italic</option>
                                <option>Georgia Bold</option>
                                <option>Georgia Bold Italic</option>
                                <option>Open Sans Bold Italic</option>
                                <option>Open Sans Italic</option>
                            </select>
                        </div>
                    </div>

                    <!-- Documento -->
                    <div class="text-config">
                        <div class="config-label">
                            Documento
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#ffffff">
                            <div class="color-swatch" style="background-color: #ffffff"></div>
                            <select class="font-dropdown">
                                <option>Arial</option>
                                <option>Arial Bold</option>
                                <option>Arial Bold Italic</option>
                                <option>Georgia</option>
                                <option>Georgia Italic</option>
                                <option>Georgia Bold</option>
                                <option>Georgia Bold Italic</option>
                                <option>Open Sans Bold Italic</option>
                                <option>Open Sans Italic</option>
                            </select>
                        </div>
                    </div>

                    <!-- Data -->
                    <div class="text-config">
                        <div class="config-label">
                            Data
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#ffffff">
                            <div class="color-swatch" style="background-color: #ffffff"></div>
                            <select class="font-dropdown">
                                <option>Arial</option>
                                <option>Arial Bold</option>
                                <option>Arial Bold Italic</option>
                                <option>Georgia</option>
                                <option>Georgia Italic</option>
                                <option>Georgia Bold</option>
                                <option>Georgia Bold Italic</option>
                                <option>Open Sans Bold Italic</option>
                                <option>Open Sans Italic</option>
                            </select>
                        </div>
                    </div>

                    <!-- Sequência -->
                    <div class="text-config">
                        <div class="config-label">
                            Sequência
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#ffffff">
                            <div class="color-swatch" style="background-color: #ffffff"></div>
                            <select class="font-dropdown">
                                <option>Arial</option>
                                <option>Arial Bold</option>
                                <option>Arial Bold Italic</option>
                                <option>Georgia</option>
                                <option>Georgia Italic</option>
                                <option>Georgia Bold</option>
                                <option>Georgia Bold Italic</option>
                                <option>Open Sans Bold Italic</option>
                                <option>Open Sans Italic</option>
                            </select>
                            <select class="font-dropdown">
                                <option>deste certificado</option>
                                <option>da plataforma</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QRCode -->
            <div class="form-section">
                <div class="section-title">QRCode</div>
                <div class="section-description">Posição e cores do QRCode</div>

                <div class="qrcode-configs">
                    <!-- Exibir -->
                    <div class="qrcode-config">
                        <div class="config-label">
                            Exibir?
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Posição -->
                    <div class="qrcode-config">
                        <div class="config-label">Posição</div>
                        <select class="dropdown">
                            <option>certificados.canto_inferior</option>
                            <option>certificados.canto_superior</option>
                            <option>certificados.centro</option>
                        </select>
                    </div>

                    <!-- Cor -->
                    <div class="qrcode-config">
                        <div class="config-label">Cor</div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#000000">
                            <div class="color-swatch" style="background-color: #000000"></div>
                        </div>
                    </div>

                    <!-- Cor de fundo -->
                    <div class="qrcode-config">
                        <div class="config-label">Cor de fundo</div>
                        <div class="config-controls">
                            <input type="text" class="color-input" value="#ffffff">
                            <div class="color-swatch" style="background-color: #ffffff"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <a href="https://wa.me/5511999999999" target="_blank" class="whatsapp-float">
        📱
    </a>

    <script>
        // Funcionalidade das abas
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active de todas as abas
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                
                // Adiciona active na aba clicada
                this.classList.add('active');
                
                // Aqui você pode adicionar lógica para mostrar conteúdo diferente
                alert(`Aba "${this.textContent}" clicada - Funcionalidade em desenvolvimento`);
            });
        });

        // Funcionalidade dos toggles
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const sectionTitle = this.closest('.form-section').querySelector('.section-title').textContent;
                console.log(`${sectionTitle}: ${this.checked ? 'Ativado' : 'Desativado'}`);
            });
        });

        // Funcionalidade dos dropdowns
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            dropdown.addEventListener('change', function() {
                const sectionTitle = this.closest('.form-section').querySelector('.section-title').textContent;
                console.log(`${sectionTitle}: ${this.value}`);
            });
        });

        // Funções para botões da seção Imagem
        function downloadReference() {
            alert('Download do JPEG de referência iniciado!');
            // Aqui você pode implementar a lógica de download
            console.log('Download do JPEG de referência');
        }

        function issueCertificate() {
            alert('Emissão de certificado iniciada!');
            // Aqui você pode implementar a lógica de emissão
            console.log('Emissão de certificado');
        }

        function uploadImage() {
            alert('Upload de imagem iniciado!');
            // Aqui você pode implementar a lógica de upload
            console.log('Upload de imagem');
        }

        function removeImage() {
            if (confirm('Tem certeza que deseja remover a imagem?')) {
                alert('Imagem removida com sucesso!');
                // Aqui você pode implementar a lógica de remoção
                console.log('Imagem removida');
            }
        }

        // Funcionalidade dos inputs
        document.querySelectorAll('.form-input, .form-textarea').forEach(input => {
            input.addEventListener('input', function() {
                const sectionTitle = this.closest('.form-section').querySelector('.section-title').textContent;
                console.log(`${sectionTitle}: ${this.value}`);
            });
        });

        // Mostrar/ocultar dropdown de prova baseado na seleção
        document.getElementById('availableIn').addEventListener('change', function() {
            const testSelect = document.getElementById('testSelect');
            if (this.value === 'test') {
                testSelect.style.display = 'block';
            } else {
                testSelect.style.display = 'none';
            }
        });

        // Inicializar estado do dropdown de prova
        document.addEventListener('DOMContentLoaded', function() {
            const availableIn = document.getElementById('availableIn');
            const testSelect = document.getElementById('testSelect');
            
            if (availableIn.value !== 'test') {
                testSelect.style.display = 'none';
            }
        });

        // Funcionalidade dos botões rosa
        document.querySelectorAll('.pink-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const btnText = this.textContent.trim();
                alert(`Ação: ${btnText} - Funcionalidade em desenvolvimento`);
            });
        });

        // Funcionalidade do botão remover
        document.querySelector('.remove-btn').addEventListener('click', function() {
            if (confirm('Tem certeza que deseja remover a imagem do certificado?')) {
                alert('Imagem removida com sucesso!');
            }
        });

        // Funcionalidade dos inputs de cor
        document.querySelectorAll('.color-input').forEach(input => {
            input.addEventListener('input', function() {
                const swatch = this.nextElementSibling;
                if (swatch && swatch.classList.contains('color-swatch')) {
                    swatch.style.backgroundColor = this.value;
                }
            });
        });

        // Funcionalidade dos color swatches
        document.querySelectorAll('.color-swatch').forEach(swatch => {
            swatch.addEventListener('click', function() {
                const input = this.previousElementSibling;
                if (input && input.classList.contains('color-input')) {
                    // Simular seletor de cor (em produção, você usaria um color picker real)
                    const colors = ['#ffffff', '#000000', '#ef4444', '#3b82f6', '#10b981', '#f59e0b'];
                    const randomColor = colors[Math.floor(Math.random() * colors.length)];
                    input.value = randomColor;
                    this.style.backgroundColor = randomColor;
                }
            });
        });

        // Funcionalidade dos dropdowns de fonte
        document.querySelectorAll('.font-dropdown').forEach(dropdown => {
            dropdown.addEventListener('change', function() {
                const configLabel = this.closest('.text-config').querySelector('.config-label').textContent.split(' ')[0];
                console.log(`${configLabel}: Fonte alterada para ${this.value}`);
            });
        });

        // Funcionalidade dos dropdowns do QRCode
        document.querySelectorAll('.qrcode-config .dropdown').forEach(dropdown => {
            dropdown.addEventListener('change', function() {
                const configLabel = this.closest('.qrcode-config').querySelector('.config-label').textContent;
                console.log(`QRCode ${configLabel}: ${this.value}`);
            });
        });
    </script>
</body>
</html>
