<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta - Saber ON</title>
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
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #e5e7eb;
            margin-bottom: 1rem;
        }

        /* Tab Navigation */
        .tab-nav {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .tab-nav-item {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            padding: 0.75rem 0;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            cursor: pointer;
        }

        .tab-nav-item:hover {
            color: white;
        }

        .tab-nav-item.active {
            color: #ff6b9d;
            border-bottom-color: #ff6b9d;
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

            .profile-content {
                flex-direction: column;
                align-items: center;
            }

            .form-row {
                flex-direction: column;
            }

            .password-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <span class="logo">Saber</span>
                <div class="logo-badge">ON</div>
            </div>
            
            <nav class="nav">
                <a href="area-aluno.php" class="nav-item">Início</a>
                <a href="tour-plataforma.php" class="nav-item">Tour pela Plataforma</a>
                <a href="perguntas-frequentes.php" class="nav-item">Perguntas Frequentes</a>
                <a href="suporte.php" class="nav-item">Suporte</a>
            </nav>
            
            <div class="header-actions">
                <button class="icon-btn"><i class="fas fa-search"></i></button>
                <button class="icon-btn"><i class="fas fa-bell"></i></button>
                <div class="user-dropdown" style="position: relative;">
                    <button id="userBtn" class="user-btn">
                        <i class="fas fa-user"></i>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="userMenu" class="user-menu">
                        <a href="dashboard.php">Área Administrativa</a>
                        <a href="usuario-detalhes.php?id=<?= (int)($_SESSION['user_id'] ?? 0) ?>">Meu Perfil</a>
                        <a href="#">Configurações</a>
                        <a href="logout.php">Sair</a>
                    </div>
                </div>
                <div class="toggle-switch" onclick="toggleSwitch(this)">
                    <div class="toggle-handle"></div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Minha Conta</h1>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-nav">
            <div class="tab-nav-item active" onclick="switchTab('profile')">Perfil</div>
            <div class="tab-nav-item" onclick="switchTab('billing')">Faturamento</div>
        </div>

        <!-- Profile Tab Content -->
        <div id="profileTab" class="tab-content">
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

        <!-- Billing Tab Content -->
        <div id="billingTab" class="tab-content" style="display: none;">
            <div class="profile-card">
                <h2 class="card-title">Faturamento</h2>
                <p style="color: #9ca3af;">Conteúdo de faturamento será implementado em breve.</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-copyright">
                Copyright © 2025 - Saber On. Todos os direitos reservados.
            </div>
            <div class="footer-links">
                <a href="#">Termos de Uso - Saber On</a>
                <a href="#">Suporte</a>
            </div>
        </div>
    </footer>

    <script>
        // Funcionalidade do menu do usuário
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

        // Funcionalidade do toggle switch
        function toggleSwitch(element) {
            element.classList.toggle('active');
            console.log('Toggle switch:', element.classList.contains('active') ? 'ON' : 'OFF');
        }

        // Funcionalidade das abas
        function switchTab(tabName) {
            // Remover active de todas as abas
            document.querySelectorAll('.tab-nav-item').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Esconder todo conteúdo
            document.querySelectorAll('.tab-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Mostrar aba selecionada
            if (tabName === 'profile') {
                document.querySelector('.tab-nav-item:nth-child(1)').classList.add('active');
                document.getElementById('profileTab').style.display = 'block';
            } else if (tabName === 'billing') {
                document.querySelector('.tab-nav-item:nth-child(2)').classList.add('active');
                document.getElementById('billingTab').style.display = 'block';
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
        document.querySelectorAll('.password-form input').forEach(input => {
            input.addEventListener('input', function() {
                const newPassword = document.querySelector('.password-form input[placeholder*="nova senha"]').value;
                const repeatPassword = document.querySelector('.password-form input[placeholder*="Repita"]').value;
                
                if (newPassword && repeatPassword) {
                    if (newPassword === repeatPassword) {
                        console.log('Senhas coincidem!');
                    } else {
                        console.log('Senhas não coincidem!');
                    }
                }
            });
        });
    </script>
</head>
</body>
</html>
