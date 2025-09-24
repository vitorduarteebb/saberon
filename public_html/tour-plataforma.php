<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour pela Plataforma - Saber ON</title>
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

        /* Video Section */
        .video-section {
            margin-bottom: 3rem;
        }

        .video-container {
            position: relative;
            width: 100%;
            height: 500px;
            background: #1a1a1a;
            border-radius: 0.75rem;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .video-player {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .video-placeholder {
            text-align: center;
            color: white;
        }

        .video-logo {
            font-size: 4rem;
            font-weight: bold;
            color: #60a5fa;
            margin-bottom: 1rem;
            position: relative;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: rgba(96, 165, 250, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .play-button:hover {
            background: rgba(96, 165, 250, 1);
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-button i {
            font-size: 2rem;
            color: white;
            margin-left: 4px;
        }

        .video-controls {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .control-btn {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.25rem;
            transition: background-color 0.2s;
        }

        .control-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .progress-bar {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
            position: relative;
            cursor: pointer;
        }

        .progress-fill {
            height: 100%;
            background: #60a5fa;
            border-radius: 2px;
            width: 0%;
            transition: width 0.1s;
        }

        .time-display {
            color: white;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .control-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Content Section */
        .content-section {
            margin-bottom: 2rem;
        }

        .content-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .breadcrumbs {
            margin-bottom: 2rem;
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .breadcrumbs a {
            color: #60a5fa;
            text-decoration: none;
        }

        .breadcrumbs a:hover {
            text-decoration: underline;
        }

        .content-description {
            font-size: 1rem;
            line-height: 1.6;
            color: #e5e7eb;
            max-width: 800px;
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

            .video-container {
                height: 300px;
            }

            .video-logo {
                font-size: 2.5rem;
            }

            .play-button {
                width: 60px;
                height: 60px;
            }

            .play-button i {
                font-size: 1.5rem;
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
                <a href="#" class="nav-item active">Tour pela Plataforma</a>
                <a href="#" class="nav-item">Perguntas Frequentes</a>
                <a href="#" class="nav-item">Suporte</a>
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
            </div>
        </div>
    </header>

    <main class="main-content">
        <!-- Video Section -->
        <section class="video-section">
            <div class="video-container">
                <div class="video-player">
                    <div class="video-placeholder">
                        <div class="video-logo">
                            Saber ON
                            <div class="play-button" onclick="playVideo()">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="video-controls">
                    <button class="control-btn" onclick="togglePlay()">
                        <i class="fas fa-play"></i>
                    </button>
                    
                    <button class="control-btn" onclick="skipBackward()">
                        <i class="fas fa-backward"></i>
                    </button>
                    
                    <button class="control-btn" onclick="skipForward()">
                        <i class="fas fa-forward"></i>
                    </button>
                    
                    <button class="control-btn" onclick="toggleMute()">
                        <i class="fas fa-volume-up"></i>
                    </button>
                    
                    <div class="progress-bar" onclick="seekVideo(event)">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    
                    <div class="time-display">
                        <span id="currentTime">00:00</span> / <span id="totalTime">03:25</span>
                    </div>
                    
                    <div class="control-group">
                        <button class="control-btn" onclick="toggleSettings()">
                            <i class="fas fa-cog"></i>
                        </button>
                        
                        <button class="control-btn" onclick="togglePictureInPicture()">
                            <i class="fas fa-expand"></i>
                        </button>
                        
                        <button class="control-btn" onclick="toggleFullscreen()">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Content Section -->
        <section class="content-section">
            <h1 class="content-title">Tour pela Plataforma</h1>
            
            <div class="breadcrumbs">
                <a href="area-aluno.php">Início</a> > 
                <a href="#">Tutorial da Plataforma</a> > 
                <span>Editar esse conteúdo</span>
            </div>
            
            <div class="content-description">
                <p>A plataforma de cursos on-line Saber On é inovadora e Premium, já que possui em sua metodologia o conceito de "Edutainment", um cruzamento entre a Educação e o Entretenimento, e ainda carrega recursos modernos por meio do conceito de cores escuras, denominado Dark UI, que comprovadamente contribui na melhora da leitura no ambiente de aprendizagem, entre outros diferenciais.</p>
            </div>
        </section>
    </main>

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

        // Funcionalidades do player de vídeo
        let isPlaying = false;
        let currentTime = 0;
        let totalTime = 205; // 3:25 em segundos

        function playVideo() {
            console.log('Reproduzindo vídeo...');
            // Aqui você pode implementar a lógica real de reprodução
        }

        function togglePlay() {
            isPlaying = !isPlaying;
            const playBtn = document.querySelector('.control-btn i');
            playBtn.className = isPlaying ? 'fas fa-pause' : 'fas fa-play';
            console.log('Play/Pause:', isPlaying ? 'Playing' : 'Paused');
        }

        function skipBackward() {
            currentTime = Math.max(0, currentTime - 10);
            updateProgress();
            console.log('Voltar 10s');
        }

        function skipForward() {
            currentTime = Math.min(totalTime, currentTime + 10);
            updateProgress();
            console.log('Avançar 10s');
        }

        function toggleMute() {
            console.log('Alternar mudo');
        }

        function seekVideo(event) {
            const progressBar = event.currentTarget;
            const rect = progressBar.getBoundingClientRect();
            const clickX = event.clientX - rect.left;
            const percentage = clickX / rect.width;
            currentTime = percentage * totalTime;
            updateProgress();
            console.log('Buscar para:', formatTime(currentTime));
        }

        function toggleSettings() {
            console.log('Configurações');
        }

        function togglePictureInPicture() {
            console.log('Picture-in-Picture');
        }

        function toggleFullscreen() {
            console.log('Tela cheia');
        }

        function updateProgress() {
            const percentage = (currentTime / totalTime) * 100;
            document.getElementById('progressFill').style.width = percentage + '%';
            document.getElementById('currentTime').textContent = formatTime(currentTime);
        }

        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }

        // Simular progresso do vídeo
        setInterval(() => {
            if (isPlaying && currentTime < totalTime) {
                currentTime += 0.1;
                updateProgress();
            }
        }, 100);
    </script>
</body>
</html>
