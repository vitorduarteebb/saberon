<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') { header('Location: index.php'); exit; }

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportações - SaberON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
        .main{flex:1;padding:2rem;max-width:1200px;margin:0 auto;width:100%}
        .page-title{font-size:2rem;font-weight:800;margin-bottom:.5rem}
        .tabs{display:flex;gap:2rem;border-bottom:1px solid #374151;margin-bottom:2rem}
        .tab{color:#9ca3af;text-decoration:none;padding:.75rem 0;position:relative;font-weight:600}
        .tab:hover{color:#fff}
        .tab.active{color:#3bbcf2}
        .tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3bbcf2}

        .export-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
        .card{background:#1a1a1a;border:1px solid #374151;border-radius:12px;padding:1.25rem}
        .card-title{font-weight:700;margin-bottom:.5rem}
        .card-desc{color:#9ca3af;margin-bottom:1rem}
        .btn{background:#3bbcf2;border:none;color:#fff;padding:.75rem 1.25rem;border-radius:8px;cursor:pointer;font-weight:600}
        .btn:hover{background:#1ea6e0}
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="main">
    <h1 class="page-title">Exportações</h1>
    <div class="tabs">
        <a href="usuarios.php" class="tab">Usuários</a>
        <a href="tags.php" class="tab">Tags</a>
        <a href="exportacoes.php" class="tab active">Exportações</a>
    </div>

    <?php if ($success_message): ?><div class="alert" style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#22c55e;padding:1rem;border-radius:8px;margin-bottom:1rem;display:flex;gap:.5rem;align-items:center"><i class="fas fa-check-circle"></i><?= htmlspecialchars($success_message) ?></div><?php endif; ?>
    <?php if ($error_message): ?><div class="alert" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#ef4444;padding:1rem;border-radius:8px;margin-bottom:1rem;display:flex;gap:.5rem;align-items:center"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error_message) ?></div><?php endif; ?>

    <div class="export-grid">
        <div class="card">
            <div class="card-title">Exportar Usuários</div>
            <div class="card-desc">Baixe um arquivo CSV com os usuários cadastrados.</div>
            <form method="post" action="exportar-usuarios.php">
                <button class="btn"><i class="fas fa-download"></i> Baixar CSV</button>
            </form>
        </div>
        <div class="card">
            <div class="card-title">Exportar Tags</div>
            <div class="card-desc">Baixe um arquivo CSV com todas as tags.</div>
            <form method="post" action="exportar-tags.php">
                <button class="btn"><i class="fas fa-download"></i> Baixar CSV</button>
            </form>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>


