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

// Defaults para evitar avisos e padronizar visual
$certificate = array_merge([
    'name' => 'Certificado',
], $certificate);

// Buscar usuários certificados
$stmt = $pdo->prepare("
    SELECT ce.id, u.name, pr.pontuacao as score, pr.data_fim as test_date, ce.data_emissao as issued_date
    FROM certificados_emitidos ce
    JOIN users u ON ce.user_id = u.id
    LEFT JOIN provas_realizadas pr ON ce.user_id = pr.user_id AND ce.certificado_id = ?
    WHERE ce.certificado_id = ?
    ORDER BY ce.data_emissao DESC
");
$stmt->execute([$certificateId, $certificateId]);
$certifiedUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$certificate['total_certified'] = count($certifiedUsers);

// Dados de exemplo dos usuários certificados (remover quando tiver dados reais)
$certifiedUsers = [
    [
        'id' => '#2622118',
        'name' => 'Cristiane Matuchaki da Cruz',
        'score' => 90,
        'test_date' => '09/09/2025 às 23:25',
        'issued_date' => '09/09/2025 às 23:49'
    ],
    [
        'id' => '#2444437',
        'name' => 'Bruna Caroline Zavoiski Berger',
        'score' => 90,
        'test_date' => '09/07/2025 às 16:52',
        'issued_date' => '09/07/2025 às 16:56'
    ],
    [
        'id' => '#2382221',
        'name' => 'Ana Carolina Lopes',
        'score' => 100,
        'test_date' => '12/06/2025 às 11:05',
        'issued_date' => '12/06/2025 às 11:14'
    ],
    [
        'id' => '#2235089',
        'name' => 'Tatiane Obel',
        'score' => 100,
        'test_date' => '23/10/2024 às 16:17',
        'issued_date' => '31/03/2025 às 19:00'
    ],
    [
        'id' => '#2107571',
        'name' => 'Maria Strada',
        'score' => 80,
        'test_date' => '03/12/2024 às 21:32',
        'issued_date' => '27/01/2025 às 19:05'
    ],
    [
        'id' => '#2089456',
        'name' => 'João Silva Santos',
        'score' => 85,
        'test_date' => '15/11/2024 às 14:20',
        'issued_date' => '15/11/2024 às 14:35'
    ],
    [
        'id' => '#2056789',
        'name' => 'Fernanda Costa Lima',
        'score' => 95,
        'test_date' => '28/10/2024 às 09:15',
        'issued_date' => '28/10/2024 às 09:30'
    ],
    [
        'id' => '#2034567',
        'name' => 'Carlos Eduardo Pereira',
        'score' => 75,
        'test_date' => '12/09/2024 às 16:45',
        'issued_date' => '12/09/2024 às 17:00'
    ],
    [
        'id' => '#2012345',
        'name' => 'Mariana Oliveira Souza',
        'score' => 100,
        'test_date' => '05/08/2024 às 11:30',
        'issued_date' => '05/08/2024 às 11:45'
    ],
    [
        'id' => '#1987654',
        'name' => 'Roberto Alves Mendes',
        'score' => 88,
        'test_date' => '22/07/2024 às 13:20',
        'issued_date' => '22/07/2024 às 13:35'
    ],
    [
        'id' => '#1965432',
        'name' => 'Patricia Rodrigues',
        'score' => 92,
        'test_date' => '10/06/2024 às 15:10',
        'issued_date' => '10/06/2024 às 15:25'
    ],
    [
        'id' => '#1943210',
        'name' => 'Lucas Ferreira Gomes',
        'score' => 87,
        'test_date' => '25/05/2024 às 10:40',
        'issued_date' => '25/05/2024 às 10:55'
    ],
    [
        'id' => '#1921098',
        'name' => 'Amanda Barbosa Silva',
        'score' => 96,
        'test_date' => '18/04/2024 às 14:25',
        'issued_date' => '18/04/2024 às 14:40'
    ],
    [
        'id' => '#1898765',
        'name' => 'Diego Santos Oliveira',
        'score' => 83,
        'test_date' => '02/03/2024 às 16:50',
        'issued_date' => '02/03/2024 às 17:05'
    ],
    [
        'id' => '#1876543',
        'name' => 'Camila Ribeiro Costa',
        'score' => 91,
        'test_date' => '15/02/2024 às 12:15',
        'issued_date' => '15/02/2024 às 12:30'
    ],
    [
        'id' => '#1854321',
        'name' => 'Rafael Martins Pereira',
        'score' => 89,
        'test_date' => '28/01/2024 às 09:30',
        'issued_date' => '28/01/2024 às 09:45'
    ],
    [
        'id' => '#1832109',
        'name' => 'Juliana Almeida Santos',
        'score' => 94,
        'test_date' => '10/01/2024 às 11:20',
        'issued_date' => '10/01/2024 às 11:35'
    ],
    [
        'id' => '#1809876',
        'name' => 'Thiago Costa Lima',
        'score' => 86,
        'test_date' => '22/12/2023 às 13:45',
        'issued_date' => '22/12/2023 às 14:00'
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saber ON - Visualizar Certificado</title>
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
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            margin-bottom: 2rem;
            line-height: 1.4;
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

        .summary-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .summary-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
        }

        .dropdown {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            color: white;
            cursor: pointer;
            font-size: 0.875rem;
        }

        .dropdown:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .certified-table {
            background-color: #1a1a1a;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .table-header {
            display: grid;
            grid-template-columns: 120px 1fr 150px 180px 40px;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #374151;
            font-weight: 600;
            color: #9ca3af;
            background-color: #111827;
        }

        .table-row {
            display: grid;
            grid-template-columns: 120px 1fr 150px 180px 40px;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #374151;
            align-items: center;
            transition: background-color 0.2s;
            cursor: pointer;
        }

        .table-row:hover {
            background-color: #374151;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .user-id {
            font-size: 0.875rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .user-name {
            font-size: 1rem;
            font-weight: 500;
            color: white;
        }

        .score-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .score-number {
            font-size: 1rem;
            font-weight: 600;
            color: white;
        }

        .test-date {
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .issued-date {
            font-size: 0.875rem;
            color: white;
        }

        .arrow-icon {
            color: #9ca3af;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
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

            .summary-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .table-header,
            .table-row {
                grid-template-columns: 100px 1fr 120px 150px 30px;
                gap: 0.5rem;
                padding: 0.75rem 1rem;
            }

            .page-title {
                font-size: 1.25rem;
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
        
        <h1 class="page-title">Certificados - <?= htmlspecialchars($certificate['name']) ?></h1>
        
        <div class="tabs">
            <a href="#" class="tab active">Certificados</a>
            <a href="#" class="tab">Bounces</a>
            <a href="#" class="tab">Ranking</a>
        </div>

        <div class="summary-section">
            <div class="summary-title"><?= $certificate['total_certified'] ?> usuários certificados</div>
            <select class="dropdown">
                <option>Mostrar todos ✓</option>
                <option>Últimos 30 dias</option>
                <option>Últimos 90 dias</option>
                <option>Este ano</option>
            </select>
        </div>

        <div class="certified-table">
            <div class="table-header">
                <div>ID</div>
                <div>Usuário</div>
                <div>Nota na Prova</div>
                <div>Emitido em</div>
                <div></div>
            </div>
            
            <?php foreach ($certifiedUsers as $user): ?>
            <div class="table-row" onclick="viewUserDetails('<?= $user['id'] ?>')">
                <div class="user-id"><?= $user['id'] ?></div>
                <div class="user-name"><?= $user['name'] ?></div>
                <div class="score-info">
                    <div class="score-number"><?= $user['score'] ?></div>
                    <div class="test-date">(Prova realizada em <?= $user['test_date'] ?>)</div>
                </div>
                <div class="issued-date"><?= $user['issued_date'] ?></div>
                <div class="arrow-icon">→</div>
            </div>
            <?php endforeach; ?>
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

        // Funcionalidade de visualizar detalhes do usuário
        function viewUserDetails(userId) {
            alert(`Visualizando detalhes do usuário ${userId} - Funcionalidade em desenvolvimento`);
        }

        // Funcionalidade do dropdown
        document.querySelector('.dropdown').addEventListener('change', function() {
            console.log(`Filtro selecionado: ${this.value}`);
            // Aqui você pode adicionar lógica para filtrar os resultados
        });

        // Funcionalidade de pesquisa
        document.querySelector('.search-input').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.table-row');
            
            rows.forEach(row => {
                const userName = row.querySelector('.user-name').textContent.toLowerCase();
                const userId = row.querySelector('.user-id').textContent.toLowerCase();
                
                if (userName.includes(searchTerm) || userId.includes(searchTerm)) {
                    row.style.display = 'grid';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
