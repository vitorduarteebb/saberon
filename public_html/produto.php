<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

header('Content-Type: text/html; charset=utf-8');

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($productId <= 0) {
    http_response_code(400);
    echo 'Produto inválido';
    exit;
}

// Buscar produto
$produto = null;
try {
    $stmt = $pdo->prepare("SELECT vp.* , v.name AS vitrine_nome
                            FROM vitrine_produtos vp
                            LEFT JOIN vitrines v ON v.id = vp.vitrine_id
                            WHERE vp.id = :id AND vp.status = 'published' AND v.status = 'published'");
    $stmt->execute([':id' => $productId]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}

if (!$produto) {
    http_response_code(404);
    echo 'Produto não encontrado';
    exit;
}

// Configurações de exibição
function parseConfig($json) {
    $defaults = [
        'ocultar_barra_secoes' => false,
        'exibir_progresso' => true,
        'exibir_indices' => false,
        'exibir_lista_modulos_reduzida' => false,
        'marcar_visto_ativar' => true,
        'marcar_visto_ocultar_progresso' => false,
        'tempo_para_progresso' => 30,
        'navegacao_tipo' => 'padrao',
        'navegacao_miniatura' => false,
        'navegacao_formato' => 'horizontal',
        'navegacao_automatico' => false,
        'navegacao_exibir_titulo' => false,
        'alias_conteudos_plural' => 'aulas',
        'alias_conteudos_singular' => 'aula',
        'modo_teatro_padrao' => false,
        'video_em_destaque' => false,
    ];
    if (!$json) return $defaults;
    $cfg = json_decode($json, true);
    if (!is_array($cfg)) return $defaults;
    return array_merge($defaults, $cfg);
}
$config = parseConfig($produto['configuracoes_exibicao'] ?? null);

// Carregar módulos e aulas (placeholder simples até termos tabelas de módulos/aulas)
$modulos = [];
try {
    // Placeholder: quando existir tabela de módulos/aulas, trocar aqui.
    // Usamos um módulo genérico com uma única "aula" baseada no produto.
    $modulos = [[
        'id' => 1,
        'nome' => 'Introdução',
        'aulas' => [[
            'id' => 1,
            'titulo' => $produto['produto_titulo'] ?: $produto['produto_nome'],
            'tem_video' => true,
            'duracao' => '04:17'
        ]]
    ]];
} catch (Throwable $e) {}

?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produto['produto_titulo'] ?: $produto['produto_nome']); ?> - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0f0f0f; color: white; }
        .container { max-width: 1280px; margin: 0 auto; padding: 1.5rem; }
        .breadcrumb { display: flex; gap: .5rem; align-items: center; color: #9ca3af; font-size: .875rem; }
        .breadcrumb a { color: #9ca3af; text-decoration: none; }
        .breadcrumb a:hover { color: #fff; }
        .layout { display: grid; grid-template-columns: 1.8fr .9fr; gap: 2rem; margin-top: 1rem; }
        .player { background: #111; border: 1px solid #333; border-radius: .75rem; overflow: hidden; }
        .player .thumb { width: 100%; aspect-ratio: 16/9; background: #1f2937; display: flex; align-items: center; justify-content: center; }
        .player .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .title { font-size: 1.25rem; font-weight: 700; margin: 1rem 0 .5rem; }
        .desc { color: #cbd5e0; font-size: .95rem; line-height: 1.6; }
        .sidebar { position: sticky; top: 1rem; align-self: start; }
        .sidebar-card { background: #111; border: 1px solid #333; border-radius: .75rem; overflow: hidden; }
        .sidebar-header { padding: 1rem; border-bottom: 1px solid #333; font-weight: 700; }
        .list { padding: .5rem 0; }
        .item { display: flex; gap: .75rem; align-items: start; padding: .75rem 1rem; border-left: 3px solid transparent; cursor: pointer; }
        .item:hover { background: #151515; }
        .item.active { background: #111827; border-left-color: #60a5fa; }
        .item .dot { width: .75rem; height: .75rem; border-radius: 999px; border: 2px solid #60a5fa; margin-top: .35rem; }
        .progress { display: flex; justify-content: space-between; padding: 1rem; color: #9ca3af; font-size: .875rem; }
        .actions { display: flex; gap: .5rem; padding: 1rem; border-top: 1px solid #333; }
        .btn { padding: .6rem .9rem; border-radius: .5rem; border: 1px solid #374151; background: #1f2937; color: #fff; cursor: pointer; }
        .btn.primary { background: #10b981; border-color: #10b981; }
        .badge { display: inline-flex; gap: .35rem; align-items: center; background: #dc2626; color: #fff; padding: .25rem .5rem; border-radius: .4rem; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container">
    <nav class="breadcrumb">
        <a href="area-aluno.php">Início</a>
        <span>/</span>
        <a href="#"><?php echo htmlspecialchars($produto['vitrine_nome'] ?: 'Vitrine'); ?></a>
        <span>/</span>
        <span><?php echo htmlspecialchars($produto['produto_nome']); ?></span>
    </nav>

    <div class="layout">
        <section>
            <div class="player" id="player">
                <div class="thumb">
                    <?php if (!empty($produto['miniatura_url'])): ?>
                        <img src="<?php echo htmlspecialchars($produto['miniatura_url']); ?>" alt="Capa">
                    <?php else: ?>
                        <i class="fas fa-play" style="font-size:3rem;color:#60a5fa;"></i>
                    <?php endif; ?>
                </div>
            </div>
            <div class="title"><?php echo htmlspecialchars($produto['produto_titulo'] ?: $produto['produto_nome']); ?></div>
            <div class="desc">
                <?php echo htmlspecialchars($produto['descricao'] ?? ''); ?>
            </div>
            <div class="actions">
                <?php if (!empty($produto['certificado_ativo'])): ?>
                    <span class="badge"><i class="fas fa-certificate"></i> Certificado</span>
                <?php endif; ?>
                <?php if (!empty($config['marcar_visto_ativar'])): ?>
                    <button class="btn" id="markSeenBtn"><i class="fas fa-check"></i> Marcar como visto</button>
                <?php endif; ?>
                <button class="btn" id="favBtn" data-id="<?php echo $productId; ?>">
                    <i class="fas fa-heart"></i> Favoritar
                </button>
                <button class="btn"><i class="fas fa-share"></i> Compartilhar</button>
            </div>
        </section>

        <aside class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-header">Meu Progresso - <span id="progressPct">0%</span></div>
                <div class="list" id="lessonsList">
                    <?php foreach ($modulos as $mi => $mod): ?>
                        <div class="item active">
                            <div class="dot"></div>
                            <div>
                                <div style="font-weight:700;"><?php echo htmlspecialchars($mod['nome']); ?></div>
                                <?php foreach ($mod['aulas'] as $ai => $aula): ?>
                                    <div style="margin-top:.35rem;color:#9ca3af;font-size:.875rem;">
                                        <?php echo ($ai+1).'. '.htmlspecialchars($aula['titulo']); ?>
                                        <?php if (!empty($aula['duracao'])): ?>
                                            <span style="margin-left:.5rem;color:#6b7280;">• <?php echo htmlspecialchars($aula['duracao']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="progress">
                    <span>0 de 1 <?php echo htmlspecialchars($config['alias_conteudos_plural']); ?></span>
                    <span id="progressLabel">0%</span>
                </div>
            </div>
        </aside>
    </div>
</div>
<script>
(function(){
    const STORAGE_KEY = 'produto_progress_<?php echo $productId; ?>';
    const seenBtn = document.getElementById('markSeenBtn');
    const progressPct = document.getElementById('progressPct');
    const progressLabel = document.getElementById('progressLabel');

    function loadProgress(){
        try{ return JSON.parse(localStorage.getItem(STORAGE_KEY) || '0'); }catch(e){ return 0; }
    }
    function saveProgress(v){ localStorage.setItem(STORAGE_KEY, JSON.stringify(v)); }
    function render(){
        const pct = loadProgress();
        if(progressPct) progressPct.textContent = pct + '%';
        if(progressLabel) progressLabel.textContent = pct + '%';
    }
    render();

    if (seenBtn){
        seenBtn.addEventListener('click', function(){
            let pct = loadProgress();
            pct = 100; // conteúdo único de exemplo
            saveProgress(pct);
            render();
            seenBtn.disabled = true;
        });
    }
    const favBtn = document.getElementById('favBtn');
    if (favBtn){
        favBtn.addEventListener('click', function(){
            const id = favBtn.dataset.id;
            fetch('/favoritos/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ produto_id: parseInt(id,10) })
            })
            .then(r => r.json())
            .then(res => {
                if (res.success){
                    favBtn.classList.toggle('primary', !!res.favorited);
                    favBtn.innerHTML = (res.favorited ? '<i class="fas fa-heart"></i> Favorito' : '<i class="fas fa-heart"></i> Favoritar');
                } else {
                    alert(res.message || 'Erro ao atualizar favorito');
                }
            })
            .catch(e => alert('Erro de rede'));
        });
    }
})();
</script>
</body>
</html>
