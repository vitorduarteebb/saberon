<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { $_SESSION['error_message'] = 'Usuário não encontrado.'; header('Location: usuarios.php'); exit; }

// Ações
$action = $_POST['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
	try {
		if ($action === 'update_user') {
			$nome = trim($_POST['nome'] ?? '');
			$email = trim($_POST['email'] ?? '');
			$cpf = trim($_POST['cpf'] ?? '');
			$celular = trim($_POST['celular'] ?? '');
			$role = $_POST['role'] ?? 'aluno';
			$supportBlocked = isset($_POST['support_blocked']) ? 1 : 0;
			$pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (id INT PRIMARY KEY, nome VARCHAR(255), email VARCHAR(255), cpf VARCHAR(20), celular VARCHAR(30), `role` ENUM('admin','revendedor','aluno') DEFAULT 'aluno', support_blocked TINYINT(1) DEFAULT 0, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
			try { $pdo->exec("ALTER TABLE usuarios ADD COLUMN `role` ENUM('admin','revendedor','aluno') DEFAULT 'aluno'"); } catch (Throwable $e) {}
			try { $pdo->exec("ALTER TABLE usuarios ADD COLUMN support_blocked TINYINT(1) DEFAULT 0"); } catch (Throwable $e) {}
			$stmt = $pdo->prepare('UPDATE usuarios SET nome=?, email=?, cpf=?, celular=?, `role`=?, support_blocked=? WHERE id=?');
			$stmt->execute([$nome,$email,$cpf,$celular,$role,$supportBlocked,$id]);
			$_SESSION['success_message'] = 'Dados atualizados!';
		} elseif ($action === 'toggle_support') {
			$blocked = (int)($_POST['value'] ?? 0);
			$pdo->prepare('UPDATE usuarios SET support_blocked=? WHERE id=?')->execute([$blocked,$id]);
			$_SESSION['success_message'] = $blocked ? 'Suporte bloqueado.' : 'Suporte desbloqueado.';
		} elseif ($action === 'add_tag') {
			$tagId = (int)($_POST['tag_id'] ?? 0);
			$pdo->exec("CREATE TABLE IF NOT EXISTS usuario_tags (usuario_id INT, tag_id INT, PRIMARY KEY(usuario_id,tag_id))");
			$pdo->prepare('REPLACE INTO usuario_tags (usuario_id, tag_id) VALUES (?,?)')->execute([$id,$tagId]);
			$_SESSION['success_message'] = 'Tag adicionada.';
		} elseif ($action === 'remove_tag') {
			$tagId = (int)($_POST['tag_id'] ?? 0);
			$pdo->prepare('DELETE FROM usuario_tags WHERE usuario_id=? AND tag_id=?')->execute([$id,$tagId]);
			$_SESSION['success_message'] = 'Tag removida.';
		} elseif ($action === 'resend_welcome') {
			// Placeholder: aqui integraria serviço de e-mail
			$_SESSION['success_message'] = 'E-mail de boas-vindas reenviado (simulado).';
		} elseif ($action === 'change_password') {
			$pw1 = $_POST['pw1'] ?? '';
			$pw2 = $_POST['pw2'] ?? '';
			if ($pw1 === '' || $pw1 !== $pw2) throw new Exception('Senhas não conferem.');
			$hash = password_hash($pw1, PASSWORD_BCRYPT);
			$pdo->exec("CREATE TABLE IF NOT EXISTS usuarios_senhas (usuario_id INT PRIMARY KEY, hash VARCHAR(255), updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)");
			$pdo->prepare('REPLACE INTO usuarios_senhas (usuario_id, hash) VALUES (?,?)')->execute([$id,$hash]);
			$_SESSION['success_message'] = 'Senha alterada (hash salvo).';
		} elseif ($action === 'delete_user') {
			$pdo->prepare('DELETE FROM usuarios WHERE id=?')->execute([$id]);
			$_SESSION['success_message'] = 'Usuário deletado.';
			header('Location: usuarios.php');
			exit;
		}
	} catch (Throwable $e) {
		$_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
	}
	header('Location: usuario-detalhes.php?id='.$id);
	exit;
}

// Buscar usuário e dados auxiliares
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$usuario) { $_SESSION['error_message'] = 'Usuário não encontrado.'; header('Location: usuarios.php'); exit; }

$tags = $pdo->query('SELECT * FROM tags ORDER BY nome ASC')->fetchAll(PDO::FETCH_ASSOC);
$tagIds = $pdo->prepare('SELECT tag_id FROM usuario_tags WHERE usuario_id=?');
$tagIds->execute([$id]);
$tagIds = array_column($tagIds->fetchAll(PDO::FETCH_ASSOC),'tag_id');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Perfil do Usuário - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
		.header{background:#000;border-bottom:1px solid #333;padding:1rem 2rem}
		.header-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:2rem}
		.nav a{color:#9ca3af;text-decoration:none;font-weight:600;padding:0.5rem 1rem;border-radius:8px}
		.nav a.active{color:#60a5fa}
		.container{max-width:1200px;margin:1.25rem auto;padding:0 2rem}
		.breadcrumb{display:flex;align-items:center;gap:.5rem;color:#9ca3af;margin-bottom:.5rem}
		.breadcrumb a{color:#9ca3af;text-decoration:none}
		.breadcrumb a:hover{color:#60a5fa}
		.page-title{font-size:2rem;font-weight:800;margin-bottom:.75rem}
		.tabs{display:flex;gap:1.5rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem}
		.tab{color:#9ca3af;text-decoration:none;padding:0.75rem 0;position:relative;cursor:pointer}
		.tab.active{color:#60a5fa}
		.tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#60a5fa}
		.card{background:#141414;border:1px solid #2a2a2a;border-radius:12px}
		.card-header{padding:1rem 1.25rem;border-bottom:1px solid #2a2a2a;font-weight:800}
		.card-body{padding:1.25rem}
		.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
		.grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem}
		.label{font-size:.9rem;color:#cbd5e1;margin-bottom:.5rem}
		.input, .select{width:100%;background:#0f0f0f;border:1px solid #262626;border-radius:10px;color:#fff;padding:0.9rem}
		.row{display:flex;gap:1rem;align-items:center}
		.btn{border:none;border-radius:999px;padding:0.9rem 1.25rem;font-weight:700;cursor:pointer}
		.btn-primary{background:#3b82f6;color:#fff}
		.btn-primary:hover{background:#2563eb}
		.btn-danger{background:transparent;border:1px solid #444;color:#ddd}
		.btn-danger:hover{background:#374151;border-color:#60a5fa}
		.badge{display:inline-flex;align-items:center;gap:.5rem;border:1px solid #333;border-radius:999px;padding:.5rem .8rem;color:#ddd}
		.small{font-size:.85rem;color:#9ca3af}
		.tag{background:#1f1f1f;border:1px solid #2f2f2f;border-radius:999px;padding:.4rem .7rem;margin:.25rem;display:inline-flex;gap:.4rem;align-items:center}
		.toggle{position:relative;width:42px;height:24px}
		.toggle input{display:none}
		.toggle span{position:absolute;inset:0;background:#2a2a2a;border-radius:999px;transition:.2s}
		.toggle span:before{content:'';position:absolute;width:18px;height:18px;left:3px;top:3px;background:#9ca3af;border-radius:50%;transition:.2s}
		.toggle input:checked + span{background:#3b82f6}
		.toggle input:checked + span:before{transform:translateX(18px);background:#fff}
		.footer-links{display:flex;gap:1.25rem;justify-content:flex-end;margin-top:1.25rem}
		.footer-links a{color:#9ca3af;text-decoration:none}
		.section{display:none}
		.section.active{display:block}
		.input:focus, .select:focus{outline:none;border-color:#3b82f6}
		.tag:hover{background:#2f2f2f;border-color:#3b82f6}
		.badge{transition:all 0.2s}
		.btn{transition:all 0.2s}
		.tab:hover{color:#fff}
		.footer-links a:hover{color:#60a5fa}
		
		/* Novos estilos para reorganização */
		.main-content {
			flex: 1;
			padding: 2rem;
			max-width: 1200px;
			margin: 0 auto;
			width: 100%;
		}

		.page-header {
			margin-bottom: 2rem;
		}

		.page-title-section {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-top: 1rem;
		}

		.delete-form {
			margin: 0;
		}

		.alert {
			padding: 1rem;
			border-radius: 8px;
			margin-bottom: 1.5rem;
			display: flex;
			align-items: center;
			gap: 0.75rem;
		}

		.alert-success {
			background: rgba(34, 197, 94, 0.1);
			border: 1px solid rgba(34, 197, 94, 0.3);
			color: #22c55e;
		}

		.alert-error {
			background: rgba(239, 68, 68, 0.1);
			border: 1px solid rgba(239, 68, 68, 0.3);
			color: #ef4444;
		}

		.user-info-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 1.5rem;
			margin-bottom: 2rem;
		}

		.info-card {
			background: #1a1a1a;
			border: 1px solid #374151;
			border-radius: 12px;
			padding: 1.5rem;
			display: flex;
			align-items: center;
			gap: 1rem;
		}

		.info-icon {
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

		.info-content {
			flex: 1;
		}

		.info-label {
			font-size: 0.875rem;
			color: #9ca3af;
			margin-bottom: 0.25rem;
		}

		.info-value {
			font-size: 1rem;
			font-weight: 600;
			color: #fff;
		}

		.form-section {
			margin: 2rem 0;
		}

		.section-title {
			font-size: 1.125rem;
			font-weight: 700;
			color: #fff;
			margin-bottom: 1rem;
			display: flex;
			align-items: center;
			gap: 0.5rem;
		}

		.tags-container {
			display: flex;
			flex-wrap: wrap;
			gap: 0.5rem;
		}

		.tag-form {
			margin: 0;
		}

		.tag-active {
			background: #3b82f6 !important;
			border-color: #3b82f6 !important;
			color: white !important;
		}

		.tag-inactive {
			background: #374151 !important;
			border-color: #4b5563 !important;
			color: #9ca3af !important;
		}

		.support-settings {
			background: #1a1a1a;
			border: 1px solid #374151;
			border-radius: 8px;
			padding: 1.5rem;
		}

		.support-description {
			color: #9ca3af;
			margin-bottom: 1rem;
		}

		.support-toggle-form {
			margin: 0;
		}

		.toggle-container {
			display: flex;
			align-items: center;
			gap: 1rem;
		}

		.toggle-label {
			color: #e5e7eb;
			font-weight: 600;
		}

		.form-actions {
			display: flex;
			justify-content: flex-end;
			margin-top: 2rem;
			padding-top: 1.5rem;
			border-top: 1px solid #374151;
		}

		.password-section {
			margin-top: 2rem;
		}

		.password-action {
			background: #1a1a1a;
			border: 1px solid #374151;
			border-radius: 8px;
			padding: 1.5rem;
			margin-bottom: 1.5rem;
		}

		.password-action:last-child {
			margin-bottom: 0;
		}

		.action-info {
			margin-bottom: 1rem;
		}

		.action-title {
			font-size: 1rem;
			font-weight: 600;
			color: #fff;
			margin-bottom: 0.5rem;
		}

		.action-description {
			color: #9ca3af;
			font-size: 0.875rem;
		}

		.action-form {
			margin: 0;
		}

		.link-container {
			display: flex;
			align-items: center;
			gap: 0.75rem;
		}

		.login-link {
			flex: 1;
			background: #374151;
			border: 1px solid #4b5563;
			border-radius: 8px;
			padding: 0.75rem 1rem;
			color: #e5e7eb;
			font-family: monospace;
			font-size: 0.875rem;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}

		.password-form {
			margin: 0;
		}

		.password-inputs {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 1rem;
			margin-bottom: 1rem;
		}

		.input-group {
			display: flex;
			flex-direction: column;
		}

		.form-label {
			font-size: 0.875rem;
			font-weight: 600;
			color: #e5e7eb;
			margin-bottom: 0.5rem;
		}

		.access-header {
			display: flex;
			align-items: center;
			gap: 1rem;
		}

		.access-title {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			font-weight: 700;
		}

		.access-count {
			background: #374151;
			color: #9ca3af;
			padding: 0.25rem 0.75rem;
			border-radius: 999px;
			font-size: 0.875rem;
		}

		.access-list {
			padding: 0;
		}

		.access-item {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 1.5rem;
			border-bottom: 1px solid #374151;
		}

		.access-item:last-child {
			border-bottom: none;
		}

		.access-info {
			flex: 1;
		}

		.access-name {
			font-size: 1rem;
			font-weight: 600;
			color: #fff;
			margin-bottom: 0.25rem;
		}

		.access-subtitle {
			font-size: 0.875rem;
			color: #9ca3af;
		}

		.access-details {
			display: flex;
			align-items: center;
			gap: 2rem;
		}

		.access-expiry {
			text-align: right;
		}

		.detail-label {
			font-size: 0.75rem;
			color: #9ca3af;
			margin-bottom: 0.25rem;
		}

		.detail-value {
			font-size: 0.875rem;
			font-weight: 600;
			color: #fff;
		}

		.status-badge {
			padding: 0.25rem 0.75rem;
			border-radius: 999px;
			font-size: 0.75rem;
			font-weight: 600;
			text-transform: uppercase;
		}

		.status-not-started {
			background: rgba(239, 68, 68, 0.1);
			color: #ef4444;
			border: 1px solid rgba(239, 68, 68, 0.3);
		}

		.btn-secondary {
			background: #374151;
			color: #e5e7eb;
			border: 1px solid #4b5563;
		}

		.btn-secondary:hover {
			background: #4b5563;
		}

		@media (max-width: 768px) {
			.main-content {
				padding: 1rem;
			}

			.page-title-section {
				flex-direction: column;
				align-items: flex-start;
				gap: 1rem;
			}

			.user-info-grid {
				grid-template-columns: 1fr;
			}

			.password-inputs {
				grid-template-columns: 1fr;
			}

			.access-item {
				flex-direction: column;
				align-items: flex-start;
				gap: 1rem;
			}

			.access-details {
				width: 100%;
				justify-content: space-between;
			}
		}
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>

	<main class="main-content">
		<div class="page-header">
			<div class="breadcrumb">
				<a href="usuarios.php">Voltar para Usuários</a>
			</div>
			<div class="page-title-section">
				<h1 class="page-title"><?= htmlspecialchars($usuario['nome']) ?></h1>
				<form method="post" class="delete-form">
					<input type="hidden" name="action" value="delete_user">
					<button class="btn btn-danger" onclick="return confirm('Deletar usuário?')">
						<i class="fas fa-trash"></i>
						Deletar Usuário
					</button>
				</form>
			</div>
		</div>

		<?php if (!empty($_SESSION['success_message'])): ?>
			<div class="alert alert-success">
				<i class="fas fa-check-circle"></i>
				<?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
			</div>
		<?php endif; ?>

		<?php if (!empty($_SESSION['error_message'])): ?>
			<div class="alert alert-error">
				<i class="fas fa-exclamation-circle"></i>
				<?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
			</div>
		<?php endif; ?>

		<div class="tabs">
			<div class="tab active" data-tab="perfil">Perfil</div>
			<div class="tab" data-tab="acessos">Acessos</div>
		</div>

		<!-- PERFIL -->
		<div id="perfil" class="section active">
			<!-- Informações do Usuário -->
			<div class="user-info-grid">
				<div class="info-card">
					<div class="info-icon">
						<i class="fas fa-calendar-plus"></i>
					</div>
					<div class="info-content">
						<div class="info-label">Criado em</div>
						<div class="info-value"><?= htmlspecialchars(date('d/m/Y \à\s H:i', strtotime($usuario['created_at'] ?? date('Y-m-d H:i:s')))) ?></div>
					</div>
				</div>
				<div class="info-card">
					<div class="info-icon">
						<i class="fas fa-clock"></i>
					</div>
					<div class="info-content">
						<div class="info-label">Último acesso</div>
						<div class="info-value">Nunca acessou</div>
					</div>
				</div>
				<div class="info-card">
					<div class="info-icon">
						<i class="fas fa-trophy"></i>
					</div>
					<div class="info-content">
						<div class="info-label">Pontuação</div>
						<div class="info-value">Nenhum ponto</div>
					</div>
				</div>
			</div>

			<!-- Formulário de Edição -->
			<div class="card">
				<div class="card-header">
					<i class="fas fa-user-edit"></i>
					Editar Perfil
				</div>
				<div class="card-body">
					<form method="post">
						<input type="hidden" name="action" value="update_user">
						<div class="grid-2">
							<div>
								<div class="label">Nome</div>
								<input class="input" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>">
							</div>
							<div>
								<div class="label">E-mail</div>
								<input class="input" name="email" type="email" value="<?= htmlspecialchars($usuario['email']) ?>">
							</div>
							<div>
								<div class="label">CPF</div>
								<input class="input" name="cpf" value="<?= htmlspecialchars($usuario['cpf'] ?? '') ?>">
							</div>
							<div>
								<div class="label">Celular</div>
								<div class="row"><div class="input" style="max-width:80px;">+55</div><input class="input" name="celular" value="<?= htmlspecialchars($usuario['celular'] ?? '') ?>" placeholder="Não Informado"></div>
							</div>
							<div>
								<div class="label">Categoria</div>
								<select class="select" name="role">
									<option value="aluno" <?= ($usuario['role']??'')==='aluno'?'selected':'' ?>>Aluno</option>
									<option value="revendedor" <?= ($usuario['role']??'')==='revendedor'?'selected':'' ?>>Revendedor</option>
									<option value="admin" <?= ($usuario['role']??'')==='admin'?'selected':'' ?>>Administrador</option>
								</select>
							</div>
						</div>

						<div class="form-section">
							<div class="section-title">
								<i class="fas fa-tags"></i>
								Tags do Usuário
							</div>
							<div class="tags-container">
								<?php foreach ($tags as $t): ?>
									<form method="post" class="tag-form">
										<input type="hidden" name="tag_id" value="<?= (int)$t['id'] ?>">
										<?php if (in_array($t['id'],$tagIds)): ?>
											<input type="hidden" name="action" value="remove_tag">
											<button class="tag tag-active" title="Remover tag">
												<i class="fas fa-check"></i>
												<?= htmlspecialchars($t['nome']) ?>
											</button>
										<?php else: ?>
											<input type="hidden" name="action" value="add_tag">
											<button class="tag tag-inactive" title="Adicionar tag">
												<i class="fas fa-plus"></i>
												<?= htmlspecialchars($t['nome']) ?>
											</button>
										<?php endif; ?>
									</form>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="form-section">
							<div class="section-title">
								<i class="fas fa-headset"></i>
								Configurações de Atendimento
							</div>
							<div class="support-settings">
								<div class="support-description">
									Bloquear canais de interação deste usuário
								</div>
								<form method="post" class="support-toggle-form">
									<input type="hidden" name="action" value="toggle_support">
									<input type="hidden" name="value" value="<?= (int)!($usuario['support_blocked'] ?? 0) ?>">
									<div class="toggle-container">
										<span class="toggle-label">Bloquear Suporte?</span>
										<label class="toggle">
											<input type="checkbox" <?= ($usuario['support_blocked'] ?? 0) ? 'checked' : '' ?> onchange="this.form.submit()">
											<span></span>
										</label>
									</div>
								</form>
							</div>
						</div>

						<div class="form-actions">
							<button class="btn btn-primary" type="submit" name="save">
								<i class="fas fa-save"></i>
								Salvar Alterações
							</button>
						</div>
					</form>
				</div>
			</div>

			<!-- Seção de Senha -->
			<div class="card password-section">
				<div class="card-header">
					<i class="fas fa-key"></i>
					Gerenciamento de Senha
				</div>
				<div class="card-body">
					<!-- Reenviar Boas Vindas -->
					<div class="password-action">
						<div class="action-info">
							<div class="action-title">Reenviar Boas Vindas</div>
							<div class="action-description">Ao reenviar o email de boas vindas uma nova senha é criada automaticamente.</div>
						</div>
						<form method="post" class="action-form">
							<input type="hidden" name="action" value="resend_welcome">
							<button class="btn btn-primary">
								<i class="fas fa-paper-plane"></i>
								Reenviar E-mail
							</button>
						</form>
					</div>

					<!-- Link de Login Automático -->
					<div class="password-action">
						<div class="action-info">
							<div class="action-title">Link de Login Automático</div>
							<div class="action-description">Através desse link esse usuário acessará a plataforma automaticamente sem a necessidade de login.</div>
						</div>
						<div class="link-container">
							<div class="login-link" id="loginLink">https://aluno.saberon.com.br/auth/login?crstk=EXEMPLO</div>
							<button class="btn btn-secondary" onclick="copyLogin()" title="Copiar link">
								<i class="fas fa-copy"></i>
							</button>
						</div>
					</div>

					<!-- Alterar Senha -->
					<div class="password-action">
						<div class="action-info">
							<div class="action-title">Alterar Senha</div>
							<div class="action-description">Defina uma nova senha para este usuário.</div>
						</div>
						<form method="post" class="password-form">
							<input type="hidden" name="action" value="change_password">
							<div class="password-inputs">
								<div class="input-group">
									<label class="form-label">Nova senha</label>
									<input class="input" type="password" name="pw1" required>
								</div>
								<div class="input-group">
									<label class="form-label">Repita a senha</label>
									<input class="input" type="password" name="pw2" required>
								</div>
							</div>
							<button class="btn btn-primary">
								<i class="fas fa-key"></i>
								Alterar Senha
							</button>
						</form>
					</div>
				</div>
			</div>
		</div>

		<!-- ACESSOS -->
		<div id="acessos" class="section">
			<div class="card">
				<div class="card-header">
					<div class="access-header">
						<div class="access-title">
							<i class="fas fa-unlock"></i>
							Acessos do Usuário
						</div>
						<div class="access-count">2 Acessos</div>
					</div>
					<button class="btn btn-primary">
						<i class="fas fa-play"></i>
						Iniciar Todos
					</button>
				</div>
				<div class="card-body access-list">
					<div class="access-item">
						<div class="access-info">
							<div class="access-name">BÔNUS: Pílulas de Conhecimento</div>
							<div class="access-subtitle">Pílulas de Conhecimento</div>
						</div>
						<div class="access-details">
							<div class="access-expiry">
								<div class="detail-label">ENCERRA EM</div>
								<div class="detail-value">Acesso vitalício</div>
							</div>
							<div class="access-status">
								<div class="status-badge status-not-started">NÃO COMEÇOU</div>
							</div>
						</div>
					</div>
					<div class="access-item">
						<div class="access-info">
							<div class="access-name">Como utilizar a plataforma?</div>
							<div class="access-subtitle">Tutorial da Plataforma</div>
						</div>
						<div class="access-details">
							<div class="access-expiry">
								<div class="detail-label">ENCERRA EM</div>
								<div class="detail-value">Acesso vitalício</div>
							</div>
							<div class="access-status">
								<div class="status-badge status-not-started">NÃO COMEÇOU</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<?php include 'includes/footer.php'; ?>

	<script>
		// Alternar abas
		document.querySelectorAll('.tab[data-tab]').forEach(tab=>{
			tab.addEventListener('click',()=>{
				document.querySelectorAll('.tab[data-tab]').forEach(t=>t.classList.remove('active'));
				tab.classList.add('active');
				document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
				document.getElementById(tab.getAttribute('data-tab')).classList.add('active');
			});
		});
		function copyLogin(){
			const el=document.getElementById('loginLink');
			const text=el.textContent.trim();
			navigator.clipboard.writeText(text).then(()=>alert('Link copiado!'));}
	</script>
</body>
</html>
