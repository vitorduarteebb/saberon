<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

// Sem dados por padrão até cadastros reais
$bounces = [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Bounces</title>
    <style>
        html,body{background:#000 !important}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#000;color:#fff;margin:0}
        .container{max-width:1200px;margin:0 auto;padding:2rem}
        .title{font-size:2rem;font-weight:800;margin-bottom:1.5rem}
        .list{background:#1a1a1a;border:1px solid #374151;border-radius:12px;overflow:hidden}
        .item{display:flex;gap:1rem;padding:1rem 1.25rem;border-bottom:1px solid #374151}
        .item:last-child{border-bottom:none}
        .info{min-width:220px}
        .id{font-weight:700}
        .status{color:#ef4444}
        .pill{background:#3b82f6;color:#fff;border:none;border-radius:999px;padding:.25rem .6rem;font-size:.75rem}
        .error{font-size:.8rem;color:#9ca3af;background:#111;padding:.5rem;border-radius:.5rem;margin-top:.4rem}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="container">
        <h1 class="title">Bounces</h1>
        <div class="list">
            <div class="item"><div>Sem dados para exibir no momento.</div></div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body></html>

