<?php
require_once 'config/init.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userId = $_SESSION['user_id'];

// Buscar certificados do usuário
$certificados = [];
try {
    $stmt = $pdo->prepare("
        SELECT c.*, p.produto_nome, v.name as vitrine_nome
        FROM certificados c
        JOIN produto_provas pp ON c.prova_id = pp.id
        JOIN produto_modulos pm ON pp.modulo_id = pm.id
        JOIN vitrine_produtos vp ON pm.produto_id = vp.produto_id
        JOIN produtos p ON vp.produto_id = p.id
        JOIN vitrines v ON vp.vitrine_id = v.id
        WHERE c.usuario_id = ?
        ORDER BY c.data_emissao DESC
    ");
    $stmt->execute([$userId]);
    $certificados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar certificados: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte - Saber ON</title>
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
            display: flex;
            flex-direction: column;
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
            transition: all 0.2s;
        }

        .user-btn:hover {
            background: #374151;
        }

        .user-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            min-width: 200px;
            display: none;
            z-index: 1000;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }

        .user-menu.active {
            display: block;
        }

        .user-menu a {
            display: block;
            padding: 0.75rem 1rem;
            color: #e5e7eb;
            text-decoration: none;
            transition: background-color 0.2s;
            font-size: 0.875rem;
        }

        .user-menu a:hover {
            background: #374151;
            color: white;
        }

        .toggle-switch {
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 999px;
            width: 44px;
            height: 24px;
            position: relative;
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
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            transition: transform 0.2s;
        }

        .toggle-switch.active .toggle-handle {
            transform: translateX(20px);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            width: 100%;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #e5e7eb;
        }

        .open-ticket-btn {
            background: #374151;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.2s;
        }

        .open-ticket-btn:hover {
            background: #4b5563;
        }

        .open-ticket-btn i {
            color: #10b981;
        }

        /* Sub Navigation */
        .sub-nav {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .sub-nav-item {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            padding: 0.75rem 0;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .sub-nav-item:hover {
            color: white;
        }

        .sub-nav-item.active {
            color: #60a5fa;
            border-bottom-color: #60a5fa;
        }

        /* Support Content */
        .support-content {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            padding: 3rem;
            text-align: center;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .no-tickets-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .no-tickets-message {
            font-size: 1.125rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }

        .support-emoji {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Profile Card */
        .profile-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 1.5rem;
        }

        .profile-content {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
        }

        /* Photo Upload */
        .photo-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            min-width: 200px;
        }

        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #374151;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid #4b5563;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-preview i {
            font-size: 3rem;
            color: #9ca3af;
        }

        .upload-btn {
            background: transparent;
            border: 2px solid #ff6b9d;
            color: #ff6b9d;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .upload-btn:hover {
            background: #ff6b9d;
            color: white;
        }

        .upload-info {
            font-size: 0.75rem;
            color: #9ca3af;
            text-align: center;
        }

        /* Form Fields */
        .form-section {
            flex: 1;
        }

        .form-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            flex: 1;
        }

        .form-group.full-width {
            flex: 1;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #e5e7eb;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem;
            color: white;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        /* Phone Input */
        .phone-input {
            display: flex;
            gap: 0.5rem;
        }

        .country-select {
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem;
            color: white;
            font-size: 0.875rem;
            min-width: 80px;
        }

        .phone-field {
            flex: 1;
        }

        /* Password Section */
        .password-section {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            padding: 2rem;
        }

        .password-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 1.5rem;
        }

        .password-form {
            display: flex;
            gap: 1rem;
        }

        .password-group {
            flex: 1;
        }

        /* Certificates */
        .certificates-list {
            padding: 0;
        }

        .certificates-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 1.5rem;
        }

        .certificates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .certificate-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            padding: 1.5rem;
            transition: all 0.2s;
        }

        .certificate-card:hover {
            border-color: #60a5fa;
            transform: translateY(-2px);
        }

        .certificate-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .certificate-icon {
            width: 50px;
            height: 50px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .certificate-info {
            flex: 1;
        }

        .certificate-course {
            font-size: 1rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 0.25rem;
        }

        .certificate-vitrine {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .certificate-details {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .certificate-date,
        .certificate-score {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .certificate-date i,
        .certificate-score i {
            color: #60a5fa;
        }

        .certificate-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-download,
        .btn-view {
            flex: 1;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-download {
            background: #3b82f6;
            color: white;
            border: none;
        }

        .btn-download:hover {
            background: #2563eb;
        }

        .btn-view {
            background: transparent;
            color: #60a5fa;
            border: 1px solid #60a5fa;
        }

        .btn-view:hover {
            background: #60a5fa;
            color: white;
        }

        /* Search Modal */
        .search-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
            display: none;
        }

        .search-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }

        .search-container {
            position: relative;
            width: 90%;
            max-width: 600px;
            background: #1a1a1a;
            border-radius: 1rem;
            padding: 2rem;
            border: 1px solid #374151;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .search-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #374151;
            border: none;
            color: #60a5fa;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            transition: all 0.2s;
        }

        .search-close:hover {
            background: #4b5563;
            color: white;
        }

        .search-bar-container {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .search-input {
            flex: 1;
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        .search-btn {
            background: #60a5fa;
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            transition: background-color 0.2s;
        }

        .search-btn:hover {
            background: #3b82f6;
        }

        .search-results {
            max-height: 400px;
            overflow-y: auto;
        }

        .search-result-item {
            padding: 1rem;
            border-bottom: 1px solid #374151;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .search-result-item:hover {
            background: #374151;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-title {
            font-size: 1rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 0.25rem;
        }

        .search-result-description {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .search-no-results {
            text-align: center;
            padding: 2rem;
            color: #9ca3af;
        }

        /* Notifications Modal */
        .notifications-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
            display: none;
        }

        .notifications-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notifications-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }

        .notifications-container {
            position: relative;
            width: 90%;
            max-width: 500px;
            background: #1a1a1a;
            border-radius: 1rem;
            padding: 0;
            border: 1px solid #374151;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            max-height: 80vh;
            overflow: hidden;
        }

        .notifications-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #374151;
            border: none;
            color: #60a5fa;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            transition: all 0.2s;
            z-index: 10;
        }

        .notifications-close:hover {
            background: #4b5563;
            color: white;
        }

        .notifications-header {
            padding: 2rem 2rem 1rem 2rem;
            border-bottom: 1px solid #374151;
        }

        .notifications-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #e5e7eb;
            margin: 0;
        }

        .notifications-content {
            max-height: 400px;
            overflow-y: auto;
        }

        .no-notifications {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            text-align: center;
        }

        .no-notifications-icon {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .no-notifications-text {
            font-size: 1.125rem;
            color: #9ca3af;
        }

        .notifications-list {
            padding: 0;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem 2rem;
            border-bottom: 1px solid #374151;
            cursor: pointer;
            transition: background-color 0.2s;
            position: relative;
        }

        .notification-item:hover {
            background: #374151;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item.unread {
            background: rgba(59, 130, 246, 0.05);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            background: #374151;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-size: 1rem;
            font-weight: 600;
            color: #e5e7eb;
            margin-bottom: 0.25rem;
        }

        .notification-message {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .notification-date {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .notification-dot {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 8px;
            height: 8px;
            background: #60a5fa;
            border-radius: 50%;
        }

        /* Footer */
        .footer {
            background: #000000;
            padding: 2rem;
            border-top: 1px solid #333;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-copyright {
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: underline;
            font-size: 0.875rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: white;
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

            .sub-nav {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .footer-links {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Suporte</h1>
            <button class="open-ticket-btn" onclick="openTicket()">
                <i class="fas fa-plus"></i>
                Abrir Ticket
            </button>
        </div>

        <!-- Sub Navigation -->
        <div class="sub-nav">
            <div class="sub-nav-item" onclick="switchTab('profile')">Perfil</div>
            <div class="sub-nav-item" onclick="switchTab('certificates')">Certificados</div>
            <div class="sub-nav-item active" onclick="switchTab('support')">Suporte</div>
            <a href="perguntas-frequentes.php" class="sub-nav-item">Perguntas Frequentes</a>
        </div>

        <!-- Profile Tab Content -->
        <div id="profileTab" class="tab-content" style="display: none;">
            <!-- Profile Card -->
            <div class="profile-card">
                <h2 class="card-title">Meu Perfil</h2>
                
                <div class="profile-content">
                    <!-- Photo Upload Section -->
                    <div class="photo-section">
                        <div class="photo-preview" id="photoPreview">
                            <i class="fas fa-user"></i>
                        </div>
                        <button class="upload-btn" onclick="document.getElementById('photoInput').click()">
                            <i class="fas fa-arrow-up"></i>
                            Enviar
                        </button>
                        <div class="upload-info">até 1mb</div>
                        <input type="file" id="photoInput" accept="image/*" style="display: none;" onchange="handlePhotoUpload(this)">
                    </div>

                    <!-- Form Fields -->
                    <div class="form-section">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nome</label>
                                <input type="text" class="form-input" value="TI" placeholder="Digite seu nome">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">E-mail</label>
                                <input type="email" class="form-input" value="vitorduarteebb@gmail.com" placeholder="Digite seu e-mail">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">CPF</label>
                                <input type="text" class="form-input" placeholder="Digite seu CPF">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Celular</label>
                                <div class="phone-input">
                                    <select class="country-select">
                                        <option value="+55">🇧🇷 +55</option>
                                        <option value="+1">🇺🇸 +1</option>
                                        <option value="+44">🇬🇧 +44</option>
                                    </select>
                                    <input type="tel" class="form-input phone-field" value="Não Informado" placeholder="Digite seu celular">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password Section -->
            <div class="password-section">
                <h2 class="password-title">Alterar senha</h2>
                
                <div class="password-form">
                    <div class="password-group">
                        <label class="form-label">Nova senha</label>
                        <input type="password" class="form-input" placeholder="Digite sua nova senha">
                    </div>
                    <div class="password-group">
                        <label class="form-label">Repita a senha</label>
                        <input type="password" class="form-input" placeholder="Repita sua nova senha">
                    </div>
                </div>
            </div>
        </div>

        <!-- Certificates Tab Content -->
        <div id="certificatesTab" class="tab-content" style="display: none;">
            <?php if (empty($certificados)): ?>
                <div class="support-content">
                    <div class="no-tickets-title">Certificados</div>
                    <div class="support-emoji">📜</div>
                    <div class="no-tickets-message">Nenhum certificado disponível</div>
                </div>
            <?php else: ?>
                <div class="certificates-list">
                    <h2 class="certificates-title">Meus Certificados</h2>
                    <div class="certificates-grid">
                        <?php foreach ($certificados as $certificado): ?>
                            <div class="certificate-card">
                                <div class="certificate-header">
                                    <div class="certificate-icon">
                                        <i class="fas fa-certificate"></i>
                                    </div>
                                    <div class="certificate-info">
                                        <h3 class="certificate-course"><?= htmlspecialchars($certificado['produto_nome']) ?></h3>
                                        <p class="certificate-vitrine"><?= htmlspecialchars($certificado['vitrine_nome']) ?></p>
                                    </div>
                                </div>
                                <div class="certificate-details">
                                    <div class="certificate-date">
                                        <i class="fas fa-calendar"></i>
                                        <span>Emitido em: <?= date('d/m/Y', strtotime($certificado['data_emissao'])) ?></span>
                                    </div>
                                    <div class="certificate-score">
                                        <i class="fas fa-star"></i>
                                        <span>Nota: <?= $certificado['nota'] ?? 'N/A' ?></span>
                                    </div>
                                </div>
                                <div class="certificate-actions">
                                    <button class="btn-download" onclick="downloadCertificate(<?= $certificado['id'] ?>)">
                                        <i class="fas fa-download"></i>
                                        Baixar
                                    </button>
                                    <button class="btn-view" onclick="viewCertificate(<?= $certificado['id'] ?>)">
                                        <i class="fas fa-eye"></i>
                                        Visualizar
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Support Tab Content -->
        <div id="supportTab" class="tab-content">
            <div class="support-content">
                <div class="no-tickets-title">Sem tickets</div>
                <div class="support-emoji">🤯</div>
                <div class="no-tickets-message">Nenhum ticket de suporte</div>
            </div>
        </div>

    </main>

    <?php include 'includes/footer.php'; ?>


    <script>

        // Funcionalidade do botão Abrir Ticket
        function openTicket() {
            console.log('Abrindo ticket de suporte...');
            // Aqui você pode implementar a lógica para abrir um modal ou redirecionar para uma página de criação de ticket
            alert('Funcionalidade de abrir ticket será implementada em breve!');
        }

        // Funcionalidade das abas de sub-navegação
        function switchTab(tabName) {
            // Remover active de todas as abas
            document.querySelectorAll('.sub-nav-item').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Esconder todo conteúdo
            document.querySelectorAll('.tab-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Mostrar aba selecionada
            if (tabName === 'profile') {
                document.querySelector('.sub-nav-item:nth-child(1)').classList.add('active');
                document.getElementById('profileTab').style.display = 'block';
            } else if (tabName === 'certificates') {
                document.querySelector('.sub-nav-item:nth-child(2)').classList.add('active');
                document.getElementById('certificatesTab').style.display = 'block';
            } else if (tabName === 'support') {
                document.querySelector('.sub-nav-item:nth-child(3)').classList.add('active');
                document.getElementById('supportTab').style.display = 'block';
            }
        }

        // Funcionalidade do upload de foto
        function handlePhotoUpload(input) {
            const file = input.files[0];
            if (file) {
                // Verificar tamanho (1MB)
                if (file.size > 1024 * 1024) {
                    alert('Arquivo muito grande! Máximo permitido: 1MB');
                    return;
                }
                
                // Verificar tipo
                if (!file.type.startsWith('image/')) {
                    alert('Por favor, selecione apenas imagens!');
                    return;
                }
                
                // Mostrar preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    preview.innerHTML = `<img src="${e.target.result}" alt="Foto do usuário">`;
                };
                reader.readAsDataURL(file);
                
                console.log('Foto enviada:', file.name, 'Tamanho:', (file.size / 1024).toFixed(2) + 'KB');
            }
        }

        // Funcionalidade dos campos de senha
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInputs = document.querySelectorAll('.password-form input');
            if (passwordInputs.length >= 2) {
                passwordInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        const newPassword = passwordInputs[0].value;
                        const repeatPassword = passwordInputs[1].value;
                        
                        if (newPassword && repeatPassword) {
                            if (newPassword === repeatPassword) {
                                console.log('Senhas coincidem!');
                            } else {
                                console.log('Senhas não coincidem!');
                            }
                        }
                    });
                });
            }
        });

        // Funcionalidade dos certificados
        function downloadCertificate(certificateId) {
            console.log('Baixando certificado:', certificateId);
            // Aqui você pode implementar a lógica para baixar o certificado
            alert('Funcionalidade de download será implementada em breve!');
        }

        function viewCertificate(certificateId) {
            console.log('Visualizando certificado:', certificateId);
            // Aqui você pode implementar a lógica para visualizar o certificado
            window.open(`visualizar-certificado.php?id=${certificateId}`, '_blank');
        }

    </script>
</head>
</body>
</html>
