<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
	header('Location: index.php');
	exit;
}

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Criar usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_user') {
	$nome = trim($_POST['nome'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$role = $_POST['role'] ?? 'aluno';
	if ($nome === '' || $email === '') {
		$_SESSION['error_message'] = 'Preencha Nome e E-mail.';
		header('Location: usuarios.php');
		exit;
	}
	try {
		$pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
			id INT AUTO_INCREMENT PRIMARY KEY,
			nome VARCHAR(255) NOT NULL,
			email VARCHAR(255) NOT NULL,
			cpf VARCHAR(20) NULL,
			celular VARCHAR(30) NULL,
			`role` ENUM('admin','revendedor','aluno') DEFAULT 'aluno',
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP
		)");
		// tentar garantir coluna role em bases antigas
		try { $pdo->exec("ALTER TABLE usuarios ADD COLUMN `role` ENUM('admin','revendedor','aluno') DEFAULT 'aluno'"); } catch (Throwable $e) {}
		$stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, `role`) VALUES (?, ?, ?)');
		$stmt->execute([$nome, $email, $role]);
		$_SESSION['success_message'] = 'Usuário criado com sucesso!';
	} catch (Throwable $e) {
		$_SESSION['error_message'] = 'Erro ao criar usuário: ' . $e->getMessage();
	}
	header('Location: usuarios.php');
	exit;
}

// Buscar usuários (se existir tabela usuarios)
$usuarios = [];
try {
	$stmt = $pdo->query("SELECT id, nome, email, `role`, created_at FROM usuarios ORDER BY created_at DESC LIMIT 100");
	$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
	// fallback mock quando tabela não existir
	$usuarios = [
		['id'=>1,'nome'=>'Maria Inês Franca Porfírio','email'=>'mariaporf0207@gmail.com','role'=>'aluno','created_at'=>'2024-02-17'],
	];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Usuários - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
		.header{background:#000000;border-bottom:1px solid #333;padding:1rem 2rem;position:sticky;top:0;z-index:100}
		.header-inner{max-width:1400px;margin:0 auto;display:flex;justify-content:space-between;align-items:center}
		.logo-section{display:flex;align-items:center;gap:1rem}
		.logo{font-size:1.5rem;font-weight:bold;color:#60a5fa}
		.logo-badge{background:#3b82f6;color:#fff;padding:0.25rem 0.5rem;border-radius:999px;font-size:0.75rem;font-weight:600}
		.nav{display:flex;gap:2rem;align-items:center}
		.nav a{color:#9ca3af;text-decoration:none;font-weight:500;padding:0.5rem 0;transition:color 0.2s}
		.nav a:hover{color:#fff}
		.nav a.active{color:#60a5fa;border-bottom:2px solid #60a5fa}
		.header-actions{display:flex;align-items:center;gap:1rem}
		.icon-btn{background:none;border:none;color:#9ca3af;cursor:pointer;padding:0.5rem;border-radius:0.375rem;transition:color 0.2s;font-size:1.125rem}
		.icon-btn:hover{color:#fff}
		.user-btn{background:#1a1a1a;border:1px solid #333;color:#fff;padding:0.5rem 0.75rem;border-radius:999px;display:flex;gap:0.5rem;align-items:center;cursor:pointer}
		.user-menu{position:absolute;right:0;top:100%;background:#1a1a1a;border:1px solid #333;border-radius:0.5rem;min-width:280px;display:none;box-shadow:0 10px 25px rgba(0,0,0,.3);z-index:1000}
		.user-menu.active{display:block}
		.user-menu a{display:block;padding:1rem 1.25rem;color:#fff;text-decoration:none;border-bottom:1px solid #2a2a2a}
		.user-menu a:hover{background:#2a2a2a}
		.user-menu a:last-child{border-bottom:none}
		.container{max-width:1200px;margin:1.25rem auto;padding:0 2rem}
		.page-title{font-size:2rem;font-weight:800;margin-bottom:.25rem}
		.tabs{display:flex;gap:2rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem}
		.tab{background:none;border:none;color:#9ca3af;font-weight:600;padding:0.75rem 0;cursor:pointer;position:relative;text-decoration:none}
		.tab:hover{color:#fff}
		.tab.active{color:#3b82f6}
		.tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3b82f6}
		.toolbar{display:flex;align-items:center;gap:1rem;justify-content:space-between}
		.search{flex:1;position:relative;max-width:520px}
		.search input{width:100%;background:#111;border:1px solid #262626;border-radius:999px;color:#fff;padding:0.9rem 2.5rem 0.9rem 1rem;display:block}
		.search i{position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);color:#9ca3af}
		.action-btn{border:none;background:#3b82f6;color:#fff;padding:0.8rem 1rem;border-radius:999px;font-weight:700;cursor:pointer;white-space:nowrap}
		.segment{background:#141414;border:1px solid #2a2a2a;border-radius:12px;margin-top:1rem}
		.row{display:flex;align-items:center;padding:1rem 1.25rem;border-top:1px solid #222}
		.row:first-child{border-top:none}
		.avatar{width:36px;height:36px;border-radius:50%;background:#2a2a2a;display:flex;align-items:center;justify-content:center;color:#cbd5e1;margin-right:0.75rem}
		.meta{font-size:.82rem;color:#9ca3af}
		.right{margin-left:auto;display:flex;gap:0.4rem}
		.icon-btn{width:30px;height:30px;border-radius:50%;background:#1f2937;border:1px solid #374151;color:#cbd5e1;display:flex;align-items:center;justify-content:center;cursor:pointer}
		.badge{border:1px solid #374151;background:#1f2937;color:#cbd5e1;border-radius:999px;padding:.25rem .6rem;font-size:.75rem;margin-left:.5rem}
		@media (max-width: 640px){.toolbar{flex-direction:column;align-items:stretch}.search{max-width:none}.action-btn{width:100%}}
		/* Modal */
		.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:9999}
		.modal{background:#1a1a1a;border:1px solid #2a2a2a;border-radius:12px;max-width:900px;width:92%;overflow:hidden}
		.modal-header{padding:1rem 1.25rem;border-bottom:1px solid #2a2a2a;font-size:1.4rem;font-weight:800}
		.modal-body{padding:1.25rem}
		.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
		.label{font-size:.9rem;color:#cbd5e1;margin-bottom:.5rem}
		.input, .select{width:100%;background:#0f0f0f;border:1px solid #262626;border-radius:10px;color:#fff;padding:.9rem}
		.modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1.25rem}
		.btn-dark{background:#0f0f0f;border:1px solid #262626;color:#cbd5e1;border-radius:999px;padding:1rem 1.25rem;font-weight:700;cursor:pointer}
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>

	<div class="container">
		<?php if ($success_message): ?><div class="alert success" style="background:#063;border:1px solid #0a4;color:#c8facc;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;"><?= htmlspecialchars($success_message) ?></div><?php endif; ?>
		<?php if ($error_message): ?><div class="alert error" style="background:#3b0b0b;border:1px solid #6b1f1f;color:#ffc5c5;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;"><?= htmlspecialchars($error_message) ?></div><?php endif; ?>

		<h1 class="page-title">Usuários</h1>
		<div class="tabs">
			<a href="usuarios.php" class="tab active">Usuários</a>
			<a href="tags.php" class="tab">Tags</a>
			<a href="#" class="tab">Exportações</a>
		</div>

		<div class="toolbar">
			<div class="search">
				<input placeholder="Pesquisar" />
				<i class="fas fa-search"></i>
			</div>
			<button class="action-btn" id="openNewUser"><i class="fas fa-user-plus"></i>&nbsp;Novo Usuário</button>
		</div>

		<div class="segment">
			<?php foreach ($usuarios as $u): ?>
			<div class="row">
				<div class="meta" style="width:80px;color:#9ca3af;">#<?= str_pad($u['id'],6,'0',STR_PAD_LEFT) ?></div>
				<div class="avatar"><i class="fas fa-user"></i></div>
				<div>
					<div style="font-weight:700;display:flex;align-items:center;gap:.5rem;">
						<?= htmlspecialchars($u['nome']) ?>
						<span class="badge"><?= htmlspecialchars($u['role'] ?? 'aluno') ?></span>
					</div>
					<div class="meta"><?= htmlspecialchars($u['email']) ?></div>
				</div>
				<div class="right">
					<button class="icon-btn" title="Mais opções"><i class="fas fa-ellipsis-h"></i></button>
					<a class="icon-btn" title="Editar" href="usuario-detalhes.php?id=<?= (int)$u['id'] ?>"><i class="fas fa-pen"></i></a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Modal Novo Usuário -->
	<div id="newUserModal" class="modal-overlay">
		<div class="modal">
			<div class="modal-header">Novo Usuário</div>
			<div class="modal-body">
				<form method="post">
					<input type="hidden" name="action" value="create_user">
					<div class="form-grid">
						<div>
							<div class="label">Nome</div>
							<input class="input" name="nome" required>
						</div>
						<div>
							<div class="label">E-mail</div>
							<input class="input" name="email" type="email" required>
						</div>
						<div>
							<div class="label">Categoria</div>
							<select class="select" name="role">
								<option value="aluno" selected>Aluno</option>
								<option value="revendedor">Revendedor</option>
								<option value="admin">Administrador</option>
							</select>
						</div>
					</div>
					<div class="modal-actions">
						<button type="button" class="btn-dark" id="cancelNewUser">Cancelar</button>
						<button type="submit" class="action-btn">Salvar & Continuar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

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

		// Funcionalidade do modal
		document.getElementById('openNewUser').addEventListener('click', ()=>{document.getElementById('newUserModal').style.display='flex'});
		document.getElementById('cancelNewUser').addEventListener('click', ()=>{document.getElementById('newUserModal').style.display='none'});
		document.getElementById('newUserModal').addEventListener('click', (e)=>{ if(e.target.id==='newUserModal'){ e.currentTarget.style.display='none'; }});
		document.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ const m=document.getElementById('newUserModal'); if(m.style.display==='flex') m.style.display='none'; }});
	</script>
</body>
</html>
