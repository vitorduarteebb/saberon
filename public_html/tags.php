<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') { header('Location: index.php'); exit; }

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Ações: criar e deletar tag
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$action = $_POST['action'] ?? '';
	try {
		$pdo->exec("CREATE TABLE IF NOT EXISTS tags (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(255) NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
		if ($action === 'create_tag') {
			$nome = trim($_POST['nome'] ?? '');
			if ($nome === '') throw new Exception('Informe o nome da tag.');
			$stmt = $pdo->prepare('INSERT INTO tags (nome) VALUES (?)');
			$stmt->execute([$nome]);
			$_SESSION['success_message'] = 'Tag criada com sucesso!';
		} elseif ($action === 'delete_tag') {
			$id = (int)($_POST['id'] ?? 0);
			$pdo->prepare('DELETE FROM tags WHERE id=?')->execute([$id]);
			$_SESSION['success_message'] = 'Tag removida!';
		}
	} catch (Throwable $e) {
		$_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
	}
	header('Location: tags.php');
	exit;
}

// Buscar tags
$q = trim($_GET['q'] ?? '');
$where = '';
$params = [];
if ($q !== '') { $where = 'WHERE nome LIKE ?'; $params[] = "%$q%"; }
try {
	$stmt = $pdo->prepare("SELECT * FROM tags $where ORDER BY created_at DESC");
	$stmt->execute($params);
	$tags = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) { $tags = []; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Tags de Usuários - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
		.header{background:#000;border-bottom:1px solid #333;padding:1rem 2rem}
		.header-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:2rem}
		.nav a{color:#9ca3af;text-decoration:none;font-weight:600;padding:0.5rem 1rem;border-radius:8px}
		.nav a.active{color:#3bbcf2}
		.container{max-width:1200px;margin:1.25rem auto;padding:0 2rem}
		.page-title{font-size:2rem;font-weight:800;margin-bottom:.5rem}
		.tabs{display:flex;gap:2rem;border-bottom:1px solid #374151;margin-bottom:1rem}
		.tab{color:#9ca3af;text-decoration:none;padding:.75rem 0;position:relative;font-weight:600}
		.tab:hover{color:#fff}
		.tab.active{color:#3bbcf2}
		.tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3bbcf2}
		.toolbar{display:flex;gap:1rem;align-items:center;justify-content:space-between}
		.search{flex:1;position:relative;z-index:1}
		.search input{width:100%;background:#1a1a1a;border:1px solid #374151;border-radius:8px;color:#fff;padding:.9rem 3rem .9rem 1rem}
		.search input:focus{outline:none;border-color:#3bbcf2}
		.search i{position:absolute;right:.9rem;top:50%;transform:translateY(-50%);color:#9ca3af}
		.btn{border:none;border-radius:8px;padding:.8rem 1rem;font-weight:700;cursor:pointer;color:#fff;white-space:nowrap}
		.btn-primary{background:#3bbcf2;position:relative;z-index:2}
		.btn-primary:hover{background:#1ea6e0}
		.card{background:#1a1a1a;border:1px solid #374151;border-radius:12px;margin-top:1rem}
		.card-header{padding:1rem 1.25rem;border-bottom:1px solid #374151;font-weight:800;display:flex;justify-content:space-between;align-items:center}
		.list-item{padding:1rem 1.25rem;border-top:1px solid #222;display:flex;justify-content:space-between;align-items:center}
		.small{color:#9ca3af;font-size:.85rem}
		.icon-btn{width:36px;height:36px;border-radius:8px;background:#374151;border:1px solid #4b5563;color:#cbd5e1;display:flex;align-items:center;justify-content:center;cursor:pointer}
		.icon-btn:hover{background:#4b5563;color:#fff;border-color:#3bbcf2}
		.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:9999}
		.modal{background:#1a1a1a;border:1px solid #374151;border-radius:12px;max-width:600px;width:92%;overflow:hidden}
		.modal-header{padding:1rem 1.25rem;border-bottom:1px solid #374151;font-size:1.2rem;font-weight:800}
		.modal-body{padding:1.25rem}
		.label{font-size:.9rem;color:#cbd5e1;margin-bottom:.5rem}
		.input{width:100%;background:#111;border:1px solid #262626;border-radius:10px;color:#fff;padding:.9rem}
		.input:focus{outline:none;border-color:#3bbcf2}
		.modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1.25rem}
		.btn-dark{background:#0f0f0f;border:1px solid #262626;color:#cbd5e1;border-radius:8px;padding:1rem 1.25rem;font-weight:700;cursor:pointer}
	</style>
</head>
<body>
	<div class="header">
		<div class="header-inner">
			<div class="logo" style="font-weight:800;color:#60a5fa;">SaberON</div>
			<div class="nav" style="display:flex;gap:.5rem;">
				<a href="usuarios.php">Usuários</a>
				<a href="tags.php" class="active">Tags</a>
				<!-- Exportações oculto por solicitação -->
			</div>
		</div>
	</div>
	<div class="container">
		<h1 class="page-title">Tags de Usuários</h1>
		<div class="tabs">
			<a href="usuarios.php" class="tab">Usuários</a>
			<a href="tags.php" class="tab active">Tags</a>
			<!-- Exportações oculto por solicitação -->
		</div>
		<div class="toolbar">
			<form class="search" method="get"><input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Pesquisar"><i class="fas fa-search"></i></form>
			<button class="btn btn-primary" id="openModal">+ Nova Tag</button>
		</div>

		<div class="card">
			<div class="card-header">
				<div><?= count($tags) ?> tags</div>
			</div>
			<?php foreach ($tags as $t): ?>
			<div class="list-item">
				<div class="small" style="width:70px;"> <?= str_pad($t['id'],4,'0',STR_PAD_LEFT) ?> </div>
				<div><?= htmlspecialchars($t['nome']) ?></div>
				<div style="display:flex;gap:.5rem;">
					<form method="post" onsubmit="return confirm('Deletar tag?')">
						<input type="hidden" name="action" value="delete_tag">
						<input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
						<button class="icon-btn" title="Deletar"><i class="fas fa-trash"></i></button>
					</form>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Modal Nova Tag -->
	<div id="tagModal" class="modal-overlay">
		<div class="modal">
			<div class="modal-header">Adicionando Tag</div>
			<div class="modal-body">
				<form method="post">
					<input type="hidden" name="action" value="create_tag">
					<div class="label">Nome</div>
					<input class="input" name="nome" required>
					<div class="modal-actions">
						<button type="button" class="btn-dark" id="closeModal">Cancelar</button>
						<button type="submit" class="btn btn-primary">Salvar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
		document.getElementById('openModal').addEventListener('click',()=>{document.getElementById('tagModal').style.display='flex'});
		document.getElementById('closeModal').addEventListener('click',()=>{document.getElementById('tagModal').style.display='none'});
		document.getElementById('tagModal').addEventListener('click',e=>{ if(e.target.id==='tagModal') e.currentTarget.style.display='none'; });
	</script>
</body>
</html>
