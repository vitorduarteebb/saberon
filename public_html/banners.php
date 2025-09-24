<?php
require_once 'config/init.php';

// Apenas admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
	header('Location: index.php');
	exit;
}

// Garantir tabela banners
try {
	$pdo->exec("CREATE TABLE IF NOT EXISTS banners (
		id INT AUTO_INCREMENT PRIMARY KEY,
		titulo VARCHAR(255) NOT NULL,
		imagem_url VARCHAR(500) DEFAULT NULL,
		link_url VARCHAR(500) DEFAULT NULL,
		status ENUM('ativo','arquivado') DEFAULT 'ativo',
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
} catch (Throwable $e) {
	// Silenciar para não quebrar a UI; erros aparecerão em ações
}

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Filtros
$q = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'todos'; // todos | ativos | arquivados

// Ações rápidas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	try {
		$action = $_POST['action'] ?? '';
		if ($action === 'create_banner') {
			$titulo = trim($_POST['titulo'] ?? '');
			$imagem_url = trim($_POST['imagem_url'] ?? '');
			$link_url = trim($_POST['link_url'] ?? '');
			if ($titulo === '') { throw new Exception('Título é obrigatório.'); }
			$stmt = $pdo->prepare('INSERT INTO banners (titulo, imagem_url, link_url) VALUES (?, ?, ?)');
			$stmt->execute([$titulo, $imagem_url, $link_url]);
			$_SESSION['success_message'] = 'Banner criado com sucesso.';
		} elseif ($action === 'toggle_status') {
			$id = (int)($_POST['id'] ?? 0);
			$status = $_POST['status'] === 'arquivado' ? 'ativo' : 'arquivado';
			$pdo->prepare('UPDATE banners SET status=? WHERE id=?')->execute([$status, $id]);
			$_SESSION['success_message'] = $status === 'ativo' ? 'Banner reativado.' : 'Banner arquivado.';
		} elseif ($action === 'delete_banner') {
			$id = (int)($_POST['id'] ?? 0);
			$pdo->prepare('DELETE FROM banners WHERE id=?')->execute([$id]);
			$_SESSION['success_message'] = 'Banner deletado.';
		}
	} catch (Throwable $e) {
		$_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
	}
	header('Location: banners.php');
	exit;
}

// Buscar banners
$where = [];
$params = [];
if ($q !== '') { $where[] = '(titulo LIKE ? OR link_url LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($filter === 'ativos') { $where[] = "status='ativo'"; }
if ($filter === 'arquivados') { $where[] = "status='arquivado'"; }
$sql = 'SELECT * FROM banners';
if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$banners = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Banners · SaberON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
		/* Estrutura padrão (igual Entregas) */
		.main-content{flex:1;padding:2rem;max-width:1200px;margin:0 auto;width:100%}
		.page-header{margin-bottom:2rem}
		.page-title{font-size:2rem;font-weight:800;color:#fff;margin:0 0 .5rem}
		.page-description{color:#9ca3af;margin:0}
		.content-tabs{display:flex;gap:2rem;border-bottom:1px solid #374151;margin-bottom:2rem}
		.content-tab{display:flex;align-items:center;gap:.5rem;padding:.75rem 0;color:#9ca3af;text-decoration:none;font-weight:600}
		.content-tab:hover{color:#fff}
		.content-tab.active{color:#3bbcf2;position:relative}
		.content-tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3bbcf2}
		.page-toolbar{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:2rem}
		.toolbar-left{display:flex;align-items:center;gap:1rem}
		.search-input-group{position:relative}
		.search-input{width:100%;background:#1a1a1a;border:1px solid #374151;border-radius:8px;color:#fff;padding:.75rem 3rem .75rem 1rem}
		.search-btn{position:absolute;right:.5rem;top:50%;transform:translateY(-50%);background:none;border:none;color:#9ca3af;cursor:pointer;padding:.5rem}
		.filter-select{background:#1a1a1a;border:1px solid #374151;border-radius:8px;color:#fff;padding:.75rem 1rem}
		.btn-primary{background:#3bbcf2;color:#fff;border:none;padding:.75rem 1.5rem;border-radius:8px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:.5rem}
		.btn-primary:hover{background:#1ea6e0}
		
		.section-header{display:flex;justify-content:space-between;align-items:center;margin:1.5rem 0}
		.section-title{display:flex;align-items:center;gap:.5rem;font-size:1.25rem;font-weight:700;color:#fff;margin:0}
		.badge{background:#374151;color:#9ca3af;padding:.25rem .75rem;border-radius:999px;font-size:.875rem}
		
		.empty-state{text-align:center;padding:3rem 2rem;background:#1a1a1a;border:1px solid #374151;border-radius:12px}
		.empty-icon{font-size:3rem;color:#9ca3af;margin-bottom:1rem}
		
		.banner-list{display:flex;flex-direction:column;gap:1rem}
		.banner-item{display:flex;align-items:center;gap:1rem;padding:1rem;background:#1a1a1a;border:1px solid #374151;border-radius:12px}
		.banner-thumb{width:80px;height:40px;border-radius:8px;overflow:hidden;background:#111;display:flex;align-items:center;justify-content:center}
		.banner-thumb img{width:100%;height:100%;object-fit:cover}
		.banner-info{flex:1}
		.banner-title{font-weight:700}
		.banner-meta{color:#9ca3af;font-size:.875rem;margin-top:.25rem}
		.banner-actions{display:flex;align-items:center;gap:.5rem}
		.action-btn{width:36px;height:36px;background:#374151;border:1px solid #4b5563;border-radius:8px;color:#9ca3af;display:flex;align-items:center;justify-content:center;cursor:pointer}
		.action-btn:hover{background:#4b5563;color:#fff;border-color:#3bbcf2}
		.status-badge{padding:.25rem .75rem;border-radius:999px;font-size:.75rem;font-weight:600;text-transform:uppercase}
		.status-active{background:rgba(34,197,94,.1);color:#22c55e;border:1px solid rgba(34,197,94,.3)}
		.status-archived{background:rgba(239,68,68,.1);color:#ef4444;border:1px solid rgba(239,68,68,.3)}
		
		/* Modal */
		.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:9999}
		.modal{background:#1a1a1a;border:1px solid #374151;border-radius:14px;padding:1.25rem;max-width:700px;width:90%}
		.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;font-weight:800}
		.close-btn{background:#1f2937;border:1px solid #374151;color:#cbd5e1;border-radius:8px;padding:.4rem .6rem;cursor:pointer}
		.label{font-size:.85rem;color:#9ca3af;font-weight:600;margin-bottom:.45rem}
		.input{width:100%;background:#111;border:1px solid #262626;border-radius:10px;color:#fff;padding:.85rem}
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>
	<main class="main-content">
		<div class="page-header">
			<h1 class="page-title">Banners</h1>
			<p class="page-description">Gerencie os banners exibidos nas vitrines e páginas do sistema</p>
		</div>

		<?php if ($success_message): ?>
			<div class="alert alert-success" style="padding:1rem;border:1px solid rgba(34,197,94,.3);background:rgba(34,197,94,.1);border-radius:8px;color:#22c55e;margin-bottom:1.5rem;display:flex;gap:.5rem;align-items:center">
				<i class="fas fa-check-circle"></i>
				<?= htmlspecialchars($success_message) ?>
			</div>
		<?php endif; ?>
		<?php if ($error_message): ?>
			<div class="alert alert-error" style="padding:1rem;border:1px solid rgba(239,68,68,.3);background:rgba(239,68,68,.1);border-radius:8px;color:#ef4444;margin-bottom:1.5rem;display:flex;gap:.5rem;align-items:center">
				<i class="fas fa-exclamation-circle"></i>
				<?= htmlspecialchars($error_message) ?>
			</div>
		<?php endif; ?>

		<div class="content-tabs">
			<a href="vitrines.php" class="content-tab"><i class="fas fa-store"></i>Produtos</a>
			<a href="entregas.php" class="content-tab"><i class="fas fa-truck"></i>Entregas</a>
			<a href="banners.php" class="content-tab active"><i class="fas fa-image"></i>Banners</a>
		</div>

		<div class="page-toolbar">
			<div class="toolbar-left">
				<form method="get" class="search-form">
					<div class="search-input-group">
						<input class="search-input" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Pesquisar banners...">
						<button class="search-btn" type="submit"><i class="fas fa-search"></i></button>
					</div>
				</form>
				<form method="get" class="filter-form">
					<select class="filter-select" name="filter" onchange="this.form.submit()">
						<option value="todos" <?= $filter==='todos'?'selected':'' ?>>Mostrar todos</option>
						<option value="ativos" <?= $filter==='ativos'?'selected':'' ?>>Apenas ativos</option>
						<option value="arquivados" <?= $filter==='arquivados'?'selected':'' ?>>Arquivados</option>
					</select>
				</form>
			</div>
			<div class="toolbar-right">
				<button class="btn-primary" onclick="openCreate()"><i class="fas fa-plus"></i>Novo Banner</button>
			</div>
		</div>

		<div class="section-header">
			<h3 class="section-title"><i class="fas fa-image"></i>Lista de Banners</h3>
			<span class="badge"><?= count($banners) ?> banners</span>
		</div>

		<?php if (empty($banners)): ?>
			<div class="empty-state">
				<div class="empty-icon"><i class="fas fa-image"></i></div>
				<h4>Nenhum banner cadastrado</h4>
				<p>Crie seu primeiro banner para destacar suas vitrines e campanhas.</p>
				<button class="btn-primary" onclick="openCreate()"><i class="fas fa-plus"></i>Criar Primeiro Banner</button>
			</div>
		<?php else: ?>
			<div class="banner-list">
				<?php foreach ($banners as $b): ?>
				<div class="banner-item">
					<div class="banner-thumb">
						<?php if ($b['imagem_url']): ?>
							<img src="<?= htmlspecialchars($b['imagem_url']) ?>" alt="banner">
						<?php else: ?>
							<i class="fas fa-image" style="color:#9ca3af"></i>
						<?php endif; ?>
					</div>
					<div class="banner-info">
						<div class="banner-title"><?= htmlspecialchars($b['titulo']) ?></div>
						<div class="banner-meta">Criado em <?= htmlspecialchars($b['created_at']) ?> · <?= htmlspecialchars($b['link_url'] ?: 'sem link') ?></div>
					</div>
					<div class="banner-actions">
						<span class="status-badge <?= $b['status']==='arquivado'?'status-archived':'status-active' ?>"><?= $b['status']==='arquivado'?'Arquivado':'Ativo' ?></span>
						<form method="post" style="margin:0">
							<input type="hidden" name="action" value="toggle_status">
							<input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
							<input type="hidden" name="status" value="<?= $b['status'] ?>">
							<button class="action-btn" title="<?= $b['status']==='arquivado'?'Reativar':'Arquivar' ?>"><i class="fas <?= $b['status']==='arquivado'?'fa-box-open':'fa-archive' ?>"></i></button>
						</form>
						<form method="post" style="margin:0" onsubmit="return confirm('Deletar este banner?')">
							<input type="hidden" name="action" value="delete_banner">
							<input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
							<button class="action-btn" title="Deletar"><i class="fas fa-trash"></i></button>
						</form>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</main>

	<!-- Modal Novo Banner -->
	<div id="createModal" class="modal-overlay">
		<div class="modal">
			<div class="modal-header">
				<div>Novo Banner</div>
				<button class="close-btn" onclick="closeCreate()">Fechar</button>
			</div>
			<form method="post">
				<input type="hidden" name="action" value="create_banner">
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
					<div>
						<div class="label">Título</div>
						<input class="input" name="titulo" placeholder="Ex.: Banner de Lançamento" required>
					</div>
					<div>
						<div class="label">Link (opcional)</div>
						<input class="input" name="link_url" placeholder="https://...">
					</div>
				</div>
				<div style="margin-top:1rem">
					<div class="label">URL da Imagem (temporário)</div>
					<input class="input" name="imagem_url" placeholder="https://.../banner.jpg">
				</div>
				<div style="display:flex;justify-content:flex-end;margin-top:1rem">
					<button class="btn-primary" type="submit"><i class="fas fa-save"></i>Salvar</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function openCreate(){ document.getElementById('createModal').style.display='flex'; }
		function closeCreate(){ document.getElementById('createModal').style.display='none'; }
		document.getElementById('createModal').addEventListener('click',e=>{ if(e.target.id==='createModal') closeCreate(); });
	</script>

	<?php include 'includes/footer.php'; ?>
</body>
</html>


