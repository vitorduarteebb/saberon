<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

// Contagens rápidas
function quickCount($pdo, $sql){ try{ return (int)$pdo->query($sql)->fetchColumn(); } catch(Throwable $e){ return 0; } }
$totalCertificados = quickCount($pdo, "SELECT COUNT(*) FROM certificados");
$totalProvas = quickCount($pdo, "SELECT COUNT(*) FROM provas");
$totalBounces = quickCount($pdo, "SELECT COUNT(*) FROM email_bounces");
$totalRanking = quickCount($pdo, "SELECT COUNT(*) FROM usuarios");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
        .container{max-width:1400px;margin:0 auto;padding:2rem}
        .page-title{font-size:2rem;font-weight:800;margin-bottom:1.5rem}
        .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem}
        .card{background:#1a1a1a;border:1px solid #374151;border-radius:12px;padding:1.5rem;display:flex;flex-direction:column;gap:.75rem}
        .card h3{margin:0;font-size:1rem;color:#9ca3af}
        .card .count{font-size:2rem;font-weight:800}
        .card .actions{margin-top:auto;display:flex;gap:.5rem}
        .btn{background:#3b82f6;color:#fff;border:none;border-radius:.5rem;padding:.5rem .9rem;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:.5rem}
        .btn:hover{background:#2563eb}
        @media(max-width:1024px){.grid{grid-template-columns:1fr 1fr}}
        @media(max-width:640px){.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <h1 class="page-title">Relatórios</h1>
        <div class="grid">
            <div class="card">
                <h3>Certificados</h3>
                <div class="count"><?= $totalCertificados ?></div>
                <div class="actions">
                    <a class="btn" href="relatorios-certificados.php"><i class="fas fa-certificate"></i> Abrir</a>
                </div>
            </div>
            <div class="card">
                <h3>Bounces</h3>
                <div class="count"><?= $totalBounces ?></div>
                <div class="actions">
                    <a class="btn" href="relatorios-bounces.php"><i class="fas fa-envelope"></i> Abrir</a>
                </div>
            </div>
            <div class="card">
                <h3>Ranking</h3>
                <div class="count"><?= $totalRanking ?></div>
                <div class="actions">
                    <a class="btn" href="relatorios-ranking.php"><i class="fas fa-trophy"></i> Abrir</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

