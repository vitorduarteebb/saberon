<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$role = $_SESSION['user_role'] ?? 'aluno';
if (!in_array($role, ['admin','revendedor'])) { header('Location: area-aluno.php'); exit; }

$revendedorId = (int)($_SESSION['user_id'] ?? 0);

// Detectar coluna de vínculo na tabela usuarios
function detectLinkColumn(PDO $pdo): ?string {
	try {
		$cols = $pdo->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN, 0);
		if (in_array('revendedor_id', $cols)) return 'revendedor_id';
		if (in_array('created_by', $cols)) return 'created_by';
	} catch (Throwable $e) {}
	return null;
}

$linkColumn = detectLinkColumn($pdo);
// Se não existir coluna de vínculo, criaremos 'revendedor_id' como fallback simples
if ($linkColumn === null) {
	try { $pdo->exec("ALTER TABLE usuarios ADD COLUMN revendedor_id INT NULL"); $linkColumn = 'revendedor_id'; } catch (Throwable $e) { $linkColumn = null; }
}

// Cadastro de novo aluno (somente para revendedor)
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_aluno') {
	$nome = trim($_POST['nome'] ?? '');
	$email = trim($_POST['email'] ?? '');
	if ($nome && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
		try {
			// Garantir coluna role
			try { $pdo->exec("ALTER TABLE usuarios ADD COLUMN `role` ENUM('admin','revendedor','aluno') DEFAULT 'aluno'"); } catch (Throwable $e) {}
			// Inserir aluno vinculado ao revendedor
			$sql = "INSERT INTO usuarios (nome,email,`role`,{$linkColumn}) VALUES (?,?, 'aluno', ?)";
			$st = $pdo->prepare($sql);
			$st->execute([$nome,$email,$revendedorId]);
			$success = 'Aluno criado com sucesso!';
		} catch (Throwable $e) {
			$error = 'Erro ao criar aluno: ' . $e->getMessage();
		}
	} else {
		$error = 'Preencha nome e um e-mail válido.';
	}
}

// Buscar alunos do revendedor
$alunos = [];
try {
	$params = [':rid' => $revendedorId];
	$sql = "SELECT id, nome, email, created_at FROM usuarios WHERE `role`='aluno" . ($linkColumn ? "' AND {$linkColumn} = :rid" : "' AND 1=0") . " ORDER BY created_at DESC LIMIT 200";
	$st = $pdo->prepare($sql);
	$st->execute($params);
	$alunos = $st->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) { $alunos = []; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Alunos do Revendedor - Saber ON</title>
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
		.container{max-width:1200px;margin:0 auto;padding:2rem}
		.title{font-size:2rem;font-weight:800;margin-bottom:1rem}
		.grid{display:grid;grid-template-columns:1fr 380px;gap:1.25rem}
		.card{background:#1a1a1a;border:1px solid #374151;border-radius:12px}
		.card h3{margin:0;color:#9ca3af;padding:1rem 1.25rem;border-bottom:1px solid #374151;font-size:.95rem}
		.list{max-height:70vh;overflow:auto}
		.row{display:grid;grid-template-columns:100px 1fr 220px;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid #374151;align-items:center}
		.row.header{color:#9ca3af;font-weight:700;background:#111827;position:sticky;top:0}
		.row:last-child{border-bottom:none}
		.form{padding:1rem 1.25rem;display:flex;flex-direction:column;gap:.75rem}
		.input{background:#111827;border:1px solid #374151;color:#fff;border-radius:10px;padding:.8rem 1rem}
		.btn{background:#3b82f6;border:none;color:#fff;padding:.8rem 1rem;border-radius:10px;cursor:pointer;font-weight:600}
		.notice{padding:.8rem 1rem;margin:1rem 1.25rem;border-radius:10px}
		.notice.ok{background:#065f46;color:#d1fae5;border:1px solid #10b981}
		.notice.err{background:#5b1111;color:#ffe4e6;border:1px solid #ef4444}
		@media(max-width:960px){.grid{grid-template-columns:1fr}}
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>
	<main class="container">
		<h1 class="title">Alunos do Revendedor</h1>
		<div class="grid">
			<div class="card">
				<h3>Lista</h3>
				<div class="list">
					<div class="row header"><div>ID</div><div>Aluno</div><div>Criado em</div></div>
					<?php if (empty($alunos)): ?>
						<div class="row"><div>-</div><div>Nenhum aluno encontrado.</div><div></div></div>
					<?php else: foreach($alunos as $a): ?>
						<div class="row">
							<div>#<?= str_pad((int)$a['id'],6,'0',STR_PAD_LEFT) ?></div>
							<div><?= htmlspecialchars($a['nome'] ?: ($a['email'] ?: 'Aluno')) ?><br><span style="color:#9ca3af;font-size:.85rem;"><?= htmlspecialchars($a['email']) ?></span></div>
							<div><?= htmlspecialchars(date('d/m/Y H:i', strtotime($a['created_at'] ?? 'now'))) ?></div>
						</div>
					<?php endforeach; endif; ?>
				</div>
			</div>
			<div class="card">
				<h3>Novo aluno</h3>
				<?php if ($success): ?><div class="notice ok"><?= htmlspecialchars($success) ?></div><?php endif; ?>
				<?php if ($error): ?><div class="notice err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
				<form class="form" method="POST">
					<input type="hidden" name="action" value="create_aluno">
					<input class="input" name="nome" placeholder="Nome" required>
					<input class="input" name="email" type="email" placeholder="E-mail" required>
					<button class="btn" type="submit">Cadastrar aluno</button>
				</form>
			</div>
		</div>
	</main>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
