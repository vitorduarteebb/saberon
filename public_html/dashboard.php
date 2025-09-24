<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$user = [
	'name' => $_SESSION['user_name'] ?? 'SaberON',
];

// Contadores reais (com fallback)
function safeCount($pdo, $sql, $params = []){
	try{ $st = $pdo->prepare($sql); $st->execute($params); return (int)$st->fetchColumn(); }
	catch(Throwable $e){ return 0; }
}

// Dados para o dashboard
$totalUsuarios = safeCount($pdo, "SELECT COUNT(*) FROM usuarios");
$novosUsuarios = safeCount($pdo, "SELECT COUNT(*) FROM usuarios WHERE created_at >= DATE_SUB(NOW(), INTERVAL 4 WEEK)");
$certificadosEmit = safeCount($pdo, "SELECT COUNT(*) FROM certificados WHERE status='emitido'");
$emailsInvalidos = safeCount($pdo, "SELECT COUNT(*) FROM email_bounces");
$interacoes = safeCount($pdo, "SELECT COUNT(*) FROM interacoes");
$acessos30Dias = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");

// Dados de acesso por período
$acessosHoje = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE DATE(created_at) = CURDATE()");
$acessosOntem = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE DATE(created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
$acessos2a7 = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
$acessos7a14 = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$acessos14a30 = safeCount($pdo, "SELECT COUNT(*) FROM acessos WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 14 DAY)");

// Rankings
$rankingPontos = [];
$rankingEngajamento = [];

try {
	$stmt = $pdo->prepare("SELECT name, pontos FROM usuarios WHERE pontos IS NOT NULL ORDER BY pontos DESC LIMIT 6");
	$stmt->execute();
	$rankingPontos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
	$rankingPontos = [
		['name' => 'Mônica N', 'pontos' => 1250],
		['name' => 'Carlos M', 'pontos' => 1100],
		['name' => 'Geovana E', 'pontos' => 980],
		['name' => 'Maria S', 'pontos' => 850],
		['name' => 'João P', 'pontos' => 720],
		['name' => 'Ana L', 'pontos' => 650]
	];
}

try {
	$stmt = $pdo->prepare("SELECT name, aulas_assistidas FROM usuarios WHERE aulas_assistidas IS NOT NULL ORDER BY aulas_assistidas DESC LIMIT 6");
	$stmt->execute();
	$rankingEngajamento = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
	$rankingEngajamento = [
		['name' => 'Maria S', 'aulas_assistidas' => 45],
		['name' => 'Mônica N', 'aulas_assistidas' => 38],
		['name' => 'Caciana R', 'aulas_assistidas' => 32],
		['name' => 'Viviane A', 'aulas_assistidas' => 28],
		['name' => 'Carlos M', 'aulas_assistidas' => 25],
		['name' => 'Ana L', 'aulas_assistidas' => 22]
	];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		*{box-sizing:border-box;margin:0;padding:0}
		body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#0f0f0f;color:#fff;min-height:100vh}
		
		/* Cards */
		.card{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1.5rem}
		.card-title{font-size:0.95rem;color:#9ca3af;margin-bottom:0.5rem}
		.card-number{font-size:2rem;font-weight:800;color:#fff;margin-bottom:0.5rem}
		.card-subtitle{font-size:0.875rem;color:#6b7280}
		
		/* Alunos Card */
		.alunos-card{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1.5rem;margin:2rem auto;max-width:1400px}
		.alunos-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
		.alunos-stats{display:flex;align-items:center;gap:1rem}
		.trend{display:flex;align-items:center;gap:0.5rem;color:#10b981;font-size:0.875rem}
		.ver-relatorios-btn{background:#3b82f6;color:#fff;border:none;padding:0.5rem 1rem;border-radius:0.5rem;font-size:0.875rem;cursor:pointer;display:flex;align-items:center;gap:0.5rem}
		
		/* Layout Grid */
		.dashboard-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:2rem;margin:0 auto 2rem;max-width:1400px;padding:0 2rem}
		.chart-section{grid-column:span 2}
		.metrics-section{display:flex;flex-direction:column;gap:1rem}
		
		/* Chart */
		.chart-container{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1.5rem}
		.chart-title{font-size:1.125rem;font-weight:600;margin-bottom:1rem}
		.chart{height:200px;display:flex;align-items:end;gap:0.5rem;margin-bottom:1rem}
		.chart-bar{background:#3b82f6;border-radius:0.25rem 0.25rem 0 0;min-height:20px;flex:1;position:relative}
		.chart-bar.orange{background:#f97316}
		.chart-labels{display:flex;justify-content:space-between;font-size:0.75rem;color:#6b7280}
		
		/* Metrics Cards */
		.metric-card{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1rem;display:flex;justify-content:space-between;align-items:center}
		.metric-info h3{font-size:0.875rem;color:#9ca3af;margin-bottom:0.25rem}
		.metric-info .number{font-size:1.5rem;font-weight:700;color:#fff}
		.metric-icons{display:flex;gap:0.5rem;color:#6b7280}
		
		/* Acessos Section */
		.acessos-section{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1.5rem}
		.acessos-header{margin-bottom:1rem}
		.acessos-total{font-size:1.5rem;font-weight:700;color:#fff;margin-bottom:0.25rem}
		.acessos-subtitle{font-size:0.875rem;color:#6b7280}
		.acesso-item{display:flex;align-items:center;gap:1rem;margin-bottom:0.75rem}
		.progress-bar{flex:1;height:8px;background:#374151;border-radius:4px;overflow:hidden}
		.progress-fill{height:100%;background:#3b82f6;transition:width 0.3s}
		.progress-fill.orange{background:#f97316}
		.acesso-label{font-size:0.875rem;color:#fff;min-width:80px}
		.acesso-value{font-size:0.875rem;color:#6b7280;min-width:60px;text-align:right}
		
		/* Rankings */
		.rankings-grid{display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin:0 auto 2rem;max-width:1400px;padding:0 2rem}
		.ranking-card{background:#1a1a1a;border:1px solid #374151;border-radius:0.75rem;padding:1.5rem}
		.ranking-title{font-size:1.125rem;font-weight:600;margin-bottom:0.5rem}
		.ranking-subtitle{font-size:0.875rem;color:#6b7280;margin-bottom:1rem}
		.ranking-list{display:flex;gap:1rem;overflow-x:auto;padding-bottom:0.5rem}
		.ranking-item{text-align:center;min-width:80px}
		.ranking-avatar{width:48px;height:48px;border-radius:50%;background:#374151;display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;font-size:0.875rem;font-weight:600}
		.ranking-avatar.gold{border:2px solid #fbbf24}
		.ranking-avatar.silver{border:2px solid #9ca3af}
		.ranking-avatar.bronze{border:2px solid #f97316}
		.ranking-name{font-size:0.75rem;color:#fff}
		
		/* Responsive */
		@media (max-width: 1024px) {
			.dashboard-grid{grid-template-columns:1fr}
			.chart-section{grid-column:span 1}
			.rankings-grid{grid-template-columns:1fr}
		}
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>

	<main class="main">
		<h1 class="greeting" style="max-width:1400px;margin:0 auto 2rem;padding:0 2rem;">Olá, <?= htmlspecialchars(substr($user['name'], 0, 2)) ?>!</h1>
		
		<!-- Alunos Card -->
		<div class="alunos-card">
			<div class="alunos-header">
				<div>
					<h3 class="card-title">Alunos</h3>
					<div class="card-number"><?= $totalUsuarios ?></div>
					<div class="card-subtitle"><?= $novosUsuarios ?> nas últimas 4 semanas</div>
				</div>
				<div class="alunos-stats">
					<div class="trend">
						<i class="fas fa-chart-line"></i>
						<span>100%</span>
					</div>
					<button class="ver-relatorios-btn" onclick="window.location.href='relatorios-certificados.php'">
						<i class="fas fa-chart-bar"></i>
						Ver relatórios
					</button>
				</div>
			</div>
		</div>
		
		<!-- Dashboard Grid -->
		<div class="dashboard-grid">
			<!-- Chart Section -->
			<div class="chart-section">
				<div class="chart-container">
					<h3 class="chart-title">Atividade Mensal</h3>
					<div class="chart">
						<div class="chart-bar" style="height: 60%"></div>
						<div class="chart-bar" style="height: 40%"></div>
						<div class="chart-bar" style="height: 80%"></div>
						<div class="chart-bar orange" style="height: 60%"></div>
						<div class="chart-bar" style="height: 90%"></div>
						<div class="chart-bar orange" style="height: 70%"></div>
						<div class="chart-bar" style="height: 50%"></div>
						<div class="chart-bar" style="height: 30%"></div>
						<div class="chart-bar" style="height: 85%"></div>
						<div class="chart-bar" style="height: 45%"></div>
						<div class="chart-bar" style="height: 75%"></div>
						<div class="chart-bar" style="height: 55%"></div>
					</div>
					<div class="chart-labels">
						<span>Out</span><span>Nov</span><span>Dez</span><span>Jan</span><span>Fev</span><span>Mar</span>
						<span>Abr</span><span>Mai</span><span>Jun</span><span>Jul</span><span>Ago</span><span>Set</span>
					</div>
				</div>
			</div>
			
			<!-- Metrics Section -->
			<div class="metrics-section">
				<!-- Certificados Card -->
				<div class="metric-card">
					<div class="metric-info">
						<h3>certificados emitidos</h3>
						<div class="number"><?= $certificadosEmit ?></div>
					</div>
					<div class="metric-icons">
						<i class="fas fa-check-circle"></i>
						<i class="fas fa-paper-plane"></i>
					</div>
				</div>
				
				<!-- Emails Invalidos Card -->
				<div class="metric-card">
					<div class="metric-info">
						<h3>Emails inválidos</h3>
						<div class="number"><?= $emailsInvalidos ?></div>
					</div>
					<div class="metric-icons">
						<i class="fas fa-envelope"></i>
					</div>
				</div>
				
				<!-- Interações Card -->
				<div class="metric-card">
					<div class="metric-info">
						<h3>interações</h3>
						<div class="number"><?= $interacoes ?: '-' ?></div>
					</div>
					<div class="metric-icons">
						<i class="fas fa-paper-plane"></i>
					</div>
				</div>
				
				<!-- Acessos Section -->
				<div class="acessos-section">
					<div class="acessos-header">
						<h3 class="chart-title">Acessos</h3>
						<div class="acessos-total"><?= $acessos30Dias ?></div>
						<div class="acessos-subtitle">Nos últimos 30 dias</div>
					</div>
					
					<div class="acesso-item">
						<span class="acesso-label">Hoje</span>
						<div class="progress-bar">
							<div class="progress-fill" style="width: <?= $acessos30Dias > 0 ? ($acessosHoje / $acessos30Dias) * 100 : 0 ?>%"></div>
						</div>
						<span class="acesso-value"><?= $acessosHoje ?> <?= $acessos30Dias > 0 ? round(($acessosHoje / $acessos30Dias) * 100, 1) : 0 ?>%</span>
					</div>
					
					<div class="acesso-item">
						<span class="acesso-label">Ontem</span>
						<div class="progress-bar">
							<div class="progress-fill" style="width: <?= $acessos30Dias > 0 ? ($acessosOntem / $acessos30Dias) * 100 : 0 ?>%"></div>
						</div>
						<span class="acesso-value"><?= $acessosOntem ?> <?= $acessos30Dias > 0 ? round(($acessosOntem / $acessos30Dias) * 100, 1) : 0 ?>%</span>
					</div>
					
					<div class="acesso-item">
						<span class="acesso-label">2 a 7 dias</span>
						<div class="progress-bar">
							<div class="progress-fill" style="width: <?= $acessos30Dias > 0 ? ($acessos2a7 / $acessos30Dias) * 100 : 0 ?>%"></div>
						</div>
						<span class="acesso-value"><?= $acessos2a7 ?> <?= $acessos30Dias > 0 ? round(($acessos2a7 / $acessos30Dias) * 100, 1) : 0 ?>%</span>
					</div>
					
					<div class="acesso-item">
						<span class="acesso-label">7 a 14 dias</span>
						<div class="progress-bar">
							<div class="progress-fill orange" style="width: <?= $acessos30Dias > 0 ? ($acessos7a14 / $acessos30Dias) * 100 : 0 ?>%"></div>
						</div>
						<span class="acesso-value"><?= $acessos7a14 ?> <?= $acessos30Dias > 0 ? round(($acessos7a14 / $acessos30Dias) * 100, 1) : 0 ?>%</span>
					</div>
					
					<div class="acesso-item">
						<span class="acesso-label">14 a 30 dias</span>
						<div class="progress-bar">
							<div class="progress-fill orange" style="width: <?= $acessos30Dias > 0 ? ($acessos14a30 / $acessos30Dias) * 100 : 0 ?>%"></div>
						</div>
						<span class="acesso-value"><?= $acessos14a30 ?> <?= $acessos30Dias > 0 ? round(($acessos14a30 / $acessos30Dias) * 100, 1) : 0 ?>%</span>
					</div>
				</div>
			</div>
		</div>
		
		<!-- Rankings -->
		<div class="rankings-grid">
			<!-- Ranking de Pontos -->
			<div class="ranking-card">
				<h3 class="ranking-title">Ranking de pontos</h3>
				<p class="ranking-subtitle">Pontos em progressões</p>
				<div class="ranking-list">
					<?php foreach($rankingPontos as $index => $user): ?>
					<div class="ranking-item">
						<div class="ranking-avatar <?= $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) ?>">
							<?= substr($user['name'], 0, 1) ?>
						</div>
						<div class="ranking-name"><?= $index + 1 ?>. <?= $user['name'] ?></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			
			<!-- Ranking de Engajamento -->
			<div class="ranking-card">
				<h3 class="ranking-title">Ranking de engajamento</h3>
				<p class="ranking-subtitle">Aulas assistidas por aluno</p>
				<div class="ranking-list">
					<?php foreach($rankingEngajamento as $index => $user): ?>
					<div class="ranking-item">
						<div class="ranking-avatar <?= $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) ?>">
							<?= substr($user['name'], 0, 1) ?>
						</div>
						<div class="ranking-name"><?= $index + 1 ?>. <?= $user['name'] ?></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</main>
	
	<?php include 'includes/footer.php'; ?>
</body>
</html>
