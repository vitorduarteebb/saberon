<?php
require_once 'config/init.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendas - Saber ON</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
    .container{max-width:1200px;margin:0 auto;padding:2rem}
    .title{font-size:2rem;font-weight:800;margin-bottom:1.5rem}
    .tabs{display:flex;gap:1rem;border-bottom:1px solid #374151;margin-bottom:1rem}
    .tab{color:#9ca3af;padding:.5rem 0;border-bottom:2px solid transparent;text-decoration:none}
    .tab.active{color:#60a5fa;border-bottom-color:#60a5fa}
    .card{background:#1a1a1a;border:1px solid #374151;border-radius:12px;padding:1.25rem}
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <main class="container">
    <h1 class="title">Vendas</h1>
    <div class="tabs">
      <a class="tab active" href="#">Últimas</a>
      <a class="tab" href="#">Na fila</a>
      <a class="tab" href="#">Com erro</a>
      <a class="tab" href="#">Importações</a>
    </div>
    <div class="card" id="tabContent">Ainda não há dados para exibir.</div>
  </main>
  <?php include 'includes/footer.php'; ?>
  <script>
    const tabs = document.querySelectorAll('.tabs .tab');
    const content = document.getElementById('tabContent');
    const messages = {
      'Últimas': 'Ainda não há dados para exibir nas últimas vendas.',
      'Na fila': 'Ainda não há dados para exibir na fila de processamento.',
      'Com erro': 'Ainda não há dados para exibir na lista de erros.',
      'Importações': 'Ainda não há dados para exibir nas importações.'
    };
    tabs.forEach(tab => tab.addEventListener('click', e => {
      e.preventDefault();
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const label = tab.textContent.trim();
      content.textContent = messages[label] || 'Ainda não há dados para exibir.';
    }));
  </script>
</body>
</html>

