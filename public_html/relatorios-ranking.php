<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

// Sem dados até cadastros reais
$users = [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Ranking</title>
    <style>
        html,body{background:#000 !important}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#000;color:#fff;margin:0}
        .container{max-width:1200px;margin:0 auto;padding:2rem}
        .title{font-size:2rem;font-weight:800;margin-bottom:1.5rem}
        .table{background:#1a1a1a;border:1px solid #374151;border-radius:12px;overflow:hidden}
        .thead,.row{display:grid;grid-template-columns:80px 1fr 1fr 220px;gap:1rem;padding:1rem;border-bottom:1px solid #374151;align-items:center}
        .thead{color:#9ca3af;font-weight:700;background:#111}
        .row:last-child{border-bottom:none}
        .rank{font-weight:800}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="container">
        <h1 class="title">Ranking</h1>
        <div class="table">
            <div class="thead"><div>#</div><div>Usuário</div><div>E-mail</div><div>Último acesso</div></div>
            <div class="row"><div>-</div><div>Sem dados para exibir no momento</div><div></div><div></div></div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body></html>

