<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

// Permissão: admin e revendedor
$role = $_SESSION['user_role'] ?? 'aluno';
if (!in_array($role, ['admin','revendedor'])) { header('Location: area-aluno.php'); exit; }

$revendedorId = (int)($_SESSION['user_id'] ?? 0);

// Helpers de contagem com fallback seguro
function countSafe(PDO $pdo, string $sql, array $params = []): int {
  try { $st = $pdo->prepare($sql); $st->execute($params); return (int)$st->fetchColumn(); } catch (Throwable $e) { return 0; }
}

// Tentar detectar a coluna de vínculo (revendedor_id ou created_by)
$linkColumn = null;
try {
  $cols = $pdo->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN, 0);
  if (in_array('revendedor_id', $cols)) { $linkColumn = 'revendedor_id'; }
  elseif (in_array('created_by', $cols)) { $linkColumn = 'created_by'; }
} catch (Throwable $e) { $linkColumn = null; }

// Filtro SQL condicional
$userFilterSql = $linkColumn ? "AND $linkColumn = :rid" : "AND 1=0"; // se não houver coluna, retorna 0 (sem vínculo configurado)
$params = $linkColumn ? [':rid' => $revendedorId] : [];

// KPIs básicos
$totalAlunos = countSafe($pdo, "SELECT COUNT(*) FROM usuarios WHERE role='aluno' $userFilterSql", $params);
$novos4Sem = countSafe($pdo, "SELECT COUNT(*) FROM usuarios WHERE role='aluno' $userFilterSql AND created_at >= DATE_SUB(NOW(), INTERVAL 4 WEEK)", $params);
// Certificados emitidos para alunos do revendedor
$certEmitidos = 0;
try {
  $sql = "SELECT COUNT(*)
          FROM certificados_emitidos ce
          JOIN usuarios u ON u.id = ce.user_id
          WHERE u.role='aluno' $userFilterSql";
  $st = $pdo->prepare($sql);
  $st->execute($params);
  $certEmitidos = (int)$st->fetchColumn();
} catch (Throwable $e) { $certEmitidos = 0; }

// Listagem dos alunos do revendedor (limitada)
$alunos = [];
try {
  $sql = "SELECT id, nome, email, created_at FROM usuarios WHERE role='aluno' $userFilterSql ORDER BY created_at DESC LIMIT 50";
  $st = $pdo->prepare($sql);
  $st->execute($params);
  $alunos = $st->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) { $alunos = []; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <title>Área de Revenda - Saber ON</title>
  <style>
    body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
    .container{max-width:1200px;margin:0 auto;padding:2rem}
    .title{font-size:2rem;font-weight:800;margin-bottom:1rem}
    .kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2rem}
    .card{background:#1a1a1a;border:1px solid #374151;border-radius:12px;padding:1.5rem}
    .card h3{margin:0 0 .5rem 0;color:#9ca3af;font-size:.95rem}
    .card .num{font-size:2rem;font-weight:800}
    .list{background:#1a1a1a;border:1px solid #374151;border-radius:12px;overflow:hidden}
    .row{display:grid;grid-template-columns:100px 1fr 220px;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid #374151;align-items:center}
    .row.header{color:#9ca3af;font-weight:700;background:#111827}
    .row:last-child{border-bottom:none}
    .badge{background:#374151;color:#e5e7eb;padding:.25rem .6rem;border-radius:999px;font-size:.75rem}
    @media(max-width:768px){.kpis{grid-template-columns:1fr}.row{grid-template-columns:80px 1fr}} 
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <main class="container">
    <h1 class="title">Dashboard do Revendedor</h1>
    <div class="kpis">
      <div class="card"><h3>Total de alunos</h3><div class="num"><?= $totalAlunos ?></div></div>
      <div class="card"><h3>Novos (4 semanas)</h3><div class="num"><?= $novos4Sem ?></div></div>
      <div class="card"><h3>Certificados emitidos</h3><div class="num"><?= $certEmitidos ?></div></div>
    </div>

    <div class="card" style="margin-bottom:1rem"><h3>Seus alunos (recentes)</h3></div>
    <div class="list">
      <div class="row header"><div>ID</div><div>Aluno</div><div>Criado em</div></div>
      <?php if (empty($alunos)): ?>
        <div class="row"><div>-</div><div>Nenhum aluno vinculado a este revendedor.</div><div></div></div>
      <?php else: foreach($alunos as $a): ?>
        <div class="row">
          <div>#<?= str_pad((int)$a['id'],6,'0',STR_PAD_LEFT) ?></div>
          <div><?= htmlspecialchars($a['nome'] ?? ($a['email'] ?? 'Aluno')) ?> <span class="badge">aluno</span><br><span style="color:#9ca3af; font-size:.85rem;"><?= htmlspecialchars($a['email']) ?></span></div>
          <div><?= htmlspecialchars(date('d/m/Y H:i', strtotime($a['created_at'] ?? 'now'))) ?></div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>
</html>

