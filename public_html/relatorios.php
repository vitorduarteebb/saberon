<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Se vier direto com ?tab=provas, redireciona para a página oficial de Provas
if (isset($_GET['tab']) && $_GET['tab'] === 'provas') {
    header('Location: editar-prova.php');
    exit();
}

$user = [
    'name' => $_SESSION['user_name'],
    'role' => $_SESSION['user_role']
];

// Buscar certificados do banco de dados
$stmt = $pdo->prepare("
    SELECT c.id, c.nome as product, COUNT(ce.id) as emissions 
    FROM certificados c 
    LEFT JOIN certificados_emitidos ce ON c.id = ce.certificado_id 
    GROUP BY c.id, c.nome 
    ORDER BY emissions DESC
");
$stmt->execute();
$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCertificates = count($certificates);

// Buscar provas do banco de dados
$stmt = $pdo->prepare("
    SELECT p.id, p.nome as product, p.titulo as test_name, COUNT(pr.id) as conclusions 
    FROM provas p 
    LEFT JOIN provas_realizadas pr ON p.id = pr.prova_id 
    GROUP BY p.id, p.nome, p.titulo 
    ORDER BY conclusions DESC
");
$stmt->execute();
$tests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalTests = count($tests);

// Dados de exemplo para bounces
$bounces = [
    [
        'id' => '25898193',
        'date' => '14/04/2025 às 20:08',
        'email' => 'ihmielniczek@gmail.com',
        'status' => 'Cancelado pelo servidor',
        'type' => 'Bounced Address',
        'error' => ''
    ],
    [
        'id' => '25897688',
        'date' => '14/04/2025 às 19:55',
        'email' => 'ihmielniczek@gmail.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist. Please try double-checking the recipient\'s email address for typos or unnecessary spaces. For more information, go to https://support.google.com/mail/?p=NoSuchUser 6a1803df08f44-6f0de9dcd56si115613136d6.185 - gsmtp'
    ],
    [
        'id' => '24540106',
        'date' => '18/03/2025 às 13:40',
        'email' => 'bruna.lima.polouniversitariomallet@gmail.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist. Please try double-checking the recipient\'s email address for typos or unnecessary spaces. For more information, go to https://support.google.com/mail/?p=NoSuchUser 41be03b00d2f7-af56e9d1611si14568153a12.112 - gsmtp'
    ],
    [
        'id' => '24540095',
        'date' => '18/03/2025 às 13:39',
        'email' => 'emanuellap09@gmail.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist. Please try double-checking the recipient\'s email address for typos or unnecessary spaces.'
    ],
    [
        'id' => '24540089',
        'date' => '18/03/2025 às 13:38',
        'email' => 'maria.silva@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ],
    [
        'id' => '24540082',
        'date' => '18/03/2025 às 13:37',
        'email' => 'joao.santos@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ],
    [
        'id' => '24540075',
        'date' => '18/03/2025 às 13:36',
        'email' => 'ana.costa@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ],
    [
        'id' => '24540068',
        'date' => '18/03/2025 às 13:35',
        'email' => 'pedro.oliveira@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ],
    [
        'id' => '24540061',
        'date' => '18/03/2025 às 13:34',
        'email' => 'carla.mendes@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ],
    [
        'id' => '24540054',
        'date' => '18/03/2025 às 13:33',
        'email' => 'ricardo.ferreira@email.com',
        'status' => 'Bounced',
        'type' => '',
        'error' => '550 5.1.1 The email account that you tried to reach does not exist.'
    ]
];

$totalBounces = 38;

// Dados de exemplo para ranking
$ranking = [
    [
        'position' => 1,
        'points' => 6675,
        'name' => 'Mônica Neumann',
        'email' => 'monicaneumann2003@gmail.com',
        'last_access' => '29/08/2024 às 11:00',
        'days_ago' => 381
    ],
    [
        'position' => 2,
        'points' => 5578,
        'name' => 'Maria Strada',
        'email' => 'mariastrada5@gmail.com',
        'last_access' => '30/01/2025 às 22:59',
        'days_ago' => 227
    ],
    [
        'position' => 3,
        'points' => 3214,
        'name' => 'Geovana Egewarth',
        'email' => 'geovanaegwarth@gmail.com',
        'last_access' => '02/12/2024 às 13:12',
        'days_ago' => 286
    ],
    [
        'position' => 4,
        'points' => 1757,
        'name' => 'Marli Dwulatka',
        'email' => 'marli_dw@hotmail.com',
        'last_access' => '07/08/2025 às 21:37',
        'days_ago' => 38
    ],
    [
        'position' => 5,
        'points' => 1543,
        'name' => 'Leticia Jansen',
        'email' => 'leticia.jansen@email.com',
        'last_access' => '15/07/2025 às 14:22',
        'days_ago' => 61
    ],
    [
        'position' => 6,
        'points' => 1289,
        'name' => 'Caciana Ribeiro',
        'email' => 'caciana.ribeiro@email.com',
        'last_access' => '22/06/2025 às 09:15',
        'days_ago' => 84
    ],
    [
        'position' => 7,
        'points' => 1156,
        'name' => 'Cristiane Mendes',
        'email' => 'cristiane.mendes@email.com',
        'last_access' => '10/05/2025 às 16:45',
        'days_ago' => 127
    ],
    [
        'position' => 8,
        'points' => 987,
        'name' => 'Paulo Alves',
        'email' => 'paulo.alves@email.com',
        'last_access' => '28/04/2025 às 20:30',
        'days_ago' => 139
    ],
    [
        'position' => 9,
        'points' => 834,
        'name' => 'Tatiana Silva',
        'email' => 'tatiana.silva@email.com',
        'last_access' => '12/03/2025 às 11:20',
        'days_ago' => 186
    ],
    [
        'position' => 10,
        'points' => 721,
        'name' => 'Fernando Costa',
        'email' => 'fernando.costa@email.com',
        'last_access' => '05/02/2025 às 08:15',
        'days_ago' => 221
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saber ON - Relatórios</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;550;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { font-family: 'Inter', sans-serif; background-color: #0f0f0f; color: #ffffff; min-height: 100vh; }

        .main-content { width: 100%; padding: 2rem; max-width: 1400px; margin: 0 auto; }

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

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: bold;
            color: white;
            margin: 0;
        }

        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-bar {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            padding-right: 3rem;
            color: white;
            width: 300px;
            font-size: 0.875rem;
        }

        .search-bar::placeholder {
            color: #9ca3af;
        }

        .search-icon {
            position: absolute;
            right: 1rem;
            color: #9ca3af;
            pointer-events: none;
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

        .tab.active { color: #60a5fa; border-bottom-color: #60a5fa; }

        .summary-card {
            background-color: #1a1a1a;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-text {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
        }

        .dropdown { background-color: #1a1a1a; border: 1px solid #374151;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            color: white;
            cursor: pointer;
        }

        .list-header {
            display: grid;
            grid-template-columns: 100px 1fr 1fr 120px;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #374151;
            font-weight: 600;
            color: #9ca3af;
        }

        .certificate-list { background-color: #1a1a1a;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .certificate-item {
            display: grid;
            grid-template-columns: 100px 1fr 1fr 120px;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #374151;
            align-items: center;
            transition: background-color 0.2s;
        }

        .certificate-item:hover { background-color: #232a36; }

        .certificate-item:last-child {
            border-bottom: none;
        }

        .emissions-count {
            font-size: 1.25rem;
            font-weight: bold;
            color: white;
        }

        .product-title {
            color: #e5e7eb;
            line-height: 1.5;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .action-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: color 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover { color: #60a5fa; }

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

        .bounces-list { background-color: #1a1a1a;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .bounce-item {
            display: flex;
            padding: 1.5rem;
            border-bottom: 1px solid #374151;
            gap: 2rem;
            align-items: flex-start;
            transition: background-color 0.2s;
        }

        .bounce-item:hover { background-color: #232a36; }

        .bounce-item:last-child {
            border-bottom: none;
        }

        .bounce-info {
            min-width: 200px;
            flex-shrink: 0;
        }

        .bounce-id {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.25rem;
        }

        .bounce-date {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .bounce-details {
            flex: 1;
            min-width: 0;
        }

        .bounce-email {
            font-size: 1rem;
            font-weight: 500;
            color: white;
            margin-bottom: 0.5rem;
            word-break: break-all;
        }

        .bounce-status {
            font-size: 0.875rem;
            color: #ef4444;
            margin-bottom: 0.25rem;
        }

        .bounce-type {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }

        .bounce-error {
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 1.4;
            word-break: break-all;
            background-color: #111827;
            padding: 0.5rem;
            border-radius: 0.25rem;
            margin-top: 0.5rem;
        }

        .bounce-actions {
            display: flex;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .bounce-action-btn {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background-color: #3b82f6;
            border: none;
            color: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .bounce-action-btn:hover { background-color: #2563eb; color: #ffffff; }

        .ranking-table { background-color: #1a1a1a;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .ranking-header {
            display: grid;
            grid-template-columns: 100px 150px 1fr 200px 60px;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #374151;
            font-weight: 600;
            color: #9ca3af;
            background-color: #111827;
        }

        .ranking-row {
            display: grid;
            grid-template-columns: 100px 150px 1fr 200px 60px;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #374151;
            align-items: center;
            transition: background-color 0.2s;
        }

        .ranking-row:hover {
            background-color: #374151;
        }

        .ranking-row:last-child {
            border-bottom: none;
        }

        .ranking-position {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .position-number {
            font-size: 1.25rem;
            font-weight: bold;
            color: white;
            background-color: #374151;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ranking-points {
            display: flex;
            align-items: center;
        }

        .points-number {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
        }

        .ranking-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background-color: #374151;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 1rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .user-name {
            font-size: 1rem;
            font-weight: 500;
            color: white;
        }

        .user-email {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .ranking-access {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .access-date {
            font-size: 0.875rem;
            color: white;
        }

        .access-days {
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .ranking-action {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ranking-action-btn {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background-color: #374151;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .ranking-action-btn:hover {
            background-color: #4b5563;
            color: white;
        }

        @media (max-width: 768px) {
            .nav {
                display: none;
            }
            
            .search-input {
                width: 150px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .search-bar {
                width: 100%;
            }

            .list-header,
            .certificate-item {
                grid-template-columns: 80px 1fr 1fr 100px;
            }

            .bounce-item {
                flex-direction: column;
                gap: 1rem;
            }

            .bounce-info {
                min-width: auto;
            }

            .ranking-header,
            .ranking-row {
                grid-template-columns: 80px 120px 1fr 150px 50px;
                gap: 0.5rem;
                padding: 0.75rem 1rem;
            }

            .user-info {
                gap: 0.125rem;
            }

            .user-name {
                font-size: 0.875rem;
            }

            .user-email {
                font-size: 0.75rem;
            }

            .tabs {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="breadcrumb">
            <a href="dashboard.php">← Voltar para Home</a>
        </div>
        
        <div class="page-header">
            <h1 class="page-title" id="pageTitle">Certificados</h1>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Pesquisar" id="searchInput">
                <div class="search-icon">🔍</div>
            </div>
        </div>
        
        <div class="tabs">
            <a href="#" class="tab active" data-tab="certificados">Certificados</a>
            <a href="editar-prova.php" class="tab">Provas</a>
            <a href="#" class="tab" data-tab="bounces">Bounces</a>
            <a href="#" class="tab" data-tab="ranking">Ranking</a>
        </div>

        <!-- Aba Certificados -->
        <div id="certificados-content" class="tab-content">
            <div class="summary-card">
                <div class="summary-text"><?= $totalCertificates ?> certificados cadastrados</div>
                <select class="dropdown">
                    <option>Mostrar todos</option>
                    <option>Últimos 30 dias</option>
                    <option>Últimos 90 dias</option>
                    <option>Este ano</option>
                </select>
            </div>

            <div class="certificate-list">
                <div class="list-header">
                    <div>Emissões</div>
                    <div>Produto</div>
                    <div>Ações</div>
                </div>
                
                <?php foreach ($certificates as $cert): ?>
                <div class="certificate-item">
                    <div class="emissions-count"><?= $cert['emissions'] ?></div>
                    <div class="product-title"><?= $cert['product'] ?></div>
                    <div class="actions">
                        <a href="editar-certificado.php?id=<?= $cert['id'] ?>" class="action-btn" title="Editar">✏️</a>
                        <a href="visualizar-certificado.php?id=<?= $cert['id'] ?>" class="action-btn" title="Visualizar">🔍</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Aba Provas -->
        <div id="provas-content" class="tab-content" style="display: none;">
            <div class="summary-card">
                <div class="summary-text"><?= $totalTests ?> Provas</div>
                <select class="dropdown">
                    <option>Mostrar todos</option>
                    <option>Últimos 30 dias</option>
                    <option>Últimos 90 dias</option>
                </select>
            </div>

            <div class="certificate-list">
                <div class="list-header">
                    <div>Conclusões</div>
                    <div>Produto</div>
                    <div>Prova</div>
                    <div>Ações</div>
                </div>
                
                <?php foreach ($tests as $test): ?>
                <div class="certificate-item">
                    <div class="emissions-count"><?= $test['conclusions'] ?></div>
                    <div class="product-title"><?= $test['product'] ?></div>
                    <div class="product-title"><?= $test['test_name'] ?></div>
                    <div class="actions">
                        <a href="editar-prova.php?id=<?= $test['id'] ?>" class="action-btn" title="Editar">✏️</a>
                        <button class="action-btn" title="Visualizar">🔍</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Aba Bounces -->
        <div id="bounces-content" class="tab-content" style="display: none;">
            <div class="summary-card">
                <div class="summary-text"><?= $totalBounces ?> bounces</div>
            </div>

            <div class="bounces-list">
                <?php foreach ($bounces as $bounce): ?>
                <div class="bounce-item">
                    <div class="bounce-info">
                        <div class="bounce-id"><?= $bounce['id'] ?></div>
                        <div class="bounce-date"><?= $bounce['date'] ?></div>
                    </div>
                    <div class="bounce-details">
                        <div class="bounce-email"><?= $bounce['email'] ?></div>
                        <div class="bounce-status"><?= $bounce['status'] ?></div>
                        <?php if ($bounce['type']): ?>
                        <div class="bounce-type"><?= $bounce['type'] ?></div>
                        <?php endif; ?>
                        <?php if ($bounce['error']): ?>
                        <div class="bounce-error"><?= $bounce['error'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="bounce-actions">
                        <button class="bounce-action-btn" title="Aprovar">✓</button>
                        <button class="bounce-action-btn" title="Editar">✏️</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Aba Ranking -->
        <div id="ranking-content" class="tab-content" style="display: none;">
            <div class="summary-card">
                <div class="summary-text">Ranking</div>
                <select class="dropdown">
                    <option>Mostrar todos</option>
                    <option>Este mês</option>
                    <option>Últimos 3 meses</option>
                    <option>Este ano</option>
                </select>
            </div>

            <div class="ranking-table">
                <div class="ranking-header">
                    <div>Posição</div>
                    <div>Pontos no período</div>
                    <div>Usuário</div>
                    <div>Último acesso em</div>
                    <div></div>
                </div>
                
                <?php foreach ($ranking as $user): ?>
                <div class="ranking-row">
                    <div class="ranking-position">
                        <div class="position-number"><?= $user['position'] ?></div>
                    </div>
                    <div class="ranking-points">
                        <div class="points-number"><?= number_format($user['points'], 0, ',', '.') ?></div>
                    </div>
                    <div class="ranking-user">
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?= $user['name'] ?></div>
                            <div class="user-email"><?= $user['email'] ?></div>
                        </div>
                    </div>
                    <div class="ranking-access">
                        <div class="access-date"><?= $user['last_access'] ?></div>
                        <div class="access-days">(<?= $user['days_ago'] ?> dias atrás)</div>
                    </div>
                    <div class="ranking-action">
                        <button class="ranking-action-btn" title="Ver perfil">👤+</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>

    <script>
        // Funcionalidade das abas
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active de todas as abas
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.style.display = 'none');
                
                // Adiciona active na aba clicada
                this.classList.add('active');
                
                // Mostra o conteúdo da aba
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId + '-content').style.display = 'block';
                
                // Atualiza o título da página
                const pageTitle = document.getElementById('pageTitle');
                if (tabId === 'certificados') {
                    pageTitle.textContent = 'Certificados';
                } else if (tabId === 'provas') {
                    pageTitle.textContent = 'Provas';
                } else if (tabId === 'bounces') {
                    pageTitle.textContent = 'Bounces';
                } else if (tabId === 'ranking') {
                    pageTitle.textContent = 'Ranking';
                }
            });
        });

        // Funcionalidade dos botões de ação (removido para permitir links)

        // Funcionalidade dos botões de bounce
        document.querySelectorAll('.bounce-action-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.getAttribute('title');
                alert(`Ação: ${action} - Funcionalidade em desenvolvimento`);
            });
        });

        // Funcionalidade dos botões de ranking
        document.querySelectorAll('.ranking-action-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.getAttribute('title');
                alert(`Ação: ${action} - Funcionalidade em desenvolvimento`);
            });
        });

        // Funcionalidade de pesquisa
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const currentTab = document.querySelector('.tab.active').getAttribute('data-tab');
                
                if (currentTab === 'bounces') {
                    filterBounces(searchTerm);
                } else if (currentTab === 'certificados') {
                    filterCertificates(searchTerm);
                } else if (currentTab === 'provas') {
                    filterTests(searchTerm);
                } else if (currentTab === 'ranking') {
                    filterRanking(searchTerm);
                }
            });
        }

        function filterBounces(searchTerm) {
            const bounceItems = document.querySelectorAll('.bounce-item');
            bounceItems.forEach(item => {
                const email = item.querySelector('.bounce-email').textContent.toLowerCase();
                const id = item.querySelector('.bounce-id').textContent.toLowerCase();
                const status = item.querySelector('.bounce-status').textContent.toLowerCase();
                
                if (email.includes(searchTerm) || id.includes(searchTerm) || status.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function filterCertificates(searchTerm) {
            const certificateItems = document.querySelectorAll('.certificate-item');
            certificateItems.forEach(item => {
                const product = item.querySelector('.product-title').textContent.toLowerCase();
                
                if (product.includes(searchTerm)) {
                    item.style.display = 'grid';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function filterTests(searchTerm) {
            const testItems = document.querySelectorAll('.certificate-item');
            testItems.forEach(item => {
                const product = item.querySelector('.product-title').textContent.toLowerCase();
                
                if (product.includes(searchTerm)) {
                    item.style.display = 'grid';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function filterRanking(searchTerm) {
            const rankingItems = document.querySelectorAll('.ranking-row');
            rankingItems.forEach(item => {
                const userName = item.querySelector('.user-name').textContent.toLowerCase();
                const userEmail = item.querySelector('.user-email').textContent.toLowerCase();
                const position = item.querySelector('.position-number').textContent.toLowerCase();
                
                if (userName.includes(searchTerm) || userEmail.includes(searchTerm) || position.includes(searchTerm)) {
                    item.style.display = 'grid';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
