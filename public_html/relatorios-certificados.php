<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Certificados</title>
    <style>
        html,body{background:#000 !important}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#000;color:#fff;margin:0}
        .container{max-width:1400px;margin:0 auto;padding:2rem}
        .title{font-size:2rem;font-weight:800;margin-bottom:1.5rem}
        .list{background:#1a1a1a;border:1px solid #374151;border-radius:12px;overflow:hidden}
        .row{padding:1rem 1.25rem;border-bottom:1px solid #374151}
        .row:last-child{border-bottom:none}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main class="container">
        <h1 class="title">Certificados</h1>
        <div class="list">
            <div class="row">Sem dados para exibir no momento.</div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body></html>

