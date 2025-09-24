<?php
require_once 'config/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Dados inválidos');
    }
    
    $produto_id = $input['produto_id'] ?? null;
    if (!$produto_id) {
        throw new Exception('ID do produto é obrigatório');
    }
    
    // Verificar se já existe configuração para este produto
    $stmt = $pdo->prepare("SELECT id FROM produto_configuracoes WHERE produto_id = ?");
    $stmt->execute([$produto_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Atualizar configuração existente
        $sql = "UPDATE produto_configuracoes SET 
                cor_destaque = ?,
                ocultar_barra_secoes = ?,
                exibir_progresso = ?,
                exibir_indices = ?,
                exibir_modulos_reduzida = ?,
                marcar_como_visto = ?,
                ativar_visto = ?,
                ocultar_apos_progresso = ?,
                tempo_progresso = ?,
                navegacao = ?,
                exibir_titulo = ?,
                proximo_produto_texto = ?,
                proximo_produto_id = ?,
                plural_conteudos = ?,
                singular_conteudos = ?,
                modo_teatro = ?,
                video_destaque = ?,
                layout = ?,
                formato = ?,
                carrossel_modulos = ?,
                exibir_titulos = ?,
                formato_miniatura = ?,
                ativar_banner = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE produto_id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $input['highlightColor'] ?? '#ff6b9d',
            $input['hideSectionsBar'] ? 1 : 0,
            $input['showProgress'] ? 1 : 0,
            $input['showIndexes'] ? 1 : 0,
            $input['showReducedModules'] ? 1 : 0,
            $input['markAsViewed'] ? 1 : 0,
            $input['activateViewed'] ? 1 : 0,
            $input['hideAfterProgress'] ? 1 : 0,
            $input['progressTime'] ?? 30,
            $input['navigation'] ?? 'tipo',
            $input['showTitle'] ? 1 : 0,
            $input['nextProductText'] ?? null,
            $input['nextProduct'] ?? null,
            $input['pluralAlias'] ?? 'aulas',
            $input['singularAlias'] ?? 'aula',
            $input['theaterMode'] ? 1 : 0,
            $input['featuredVideo'] ? 1 : 0,
            $input['layout'] ?? '',
            $input['format'] ?? '',
            $input['carouselModules'] ? 1 : 0,
            $input['showTitles'] ? 1 : 0,
            $input['thumbnailFormat'] ?? 'automatico',
            $input['activateBanner'] ? 1 : 0,
            $produto_id
        ]);
    } else {
        // Criar nova configuração
        $sql = "INSERT INTO produto_configuracoes (
                produto_id, cor_destaque, ocultar_barra_secoes,
                exibir_progresso, exibir_indices, exibir_modulos_reduzida,
                marcar_como_visto, ativar_visto, ocultar_apos_progresso,
                tempo_progresso, navegacao, exibir_titulo, proximo_produto_texto,
                proximo_produto_id, plural_conteudos, singular_conteudos,
                modo_teatro, video_destaque, layout, formato, carrossel_modulos,
                exibir_titulos, formato_miniatura, ativar_banner
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $produto_id,
            $input['highlightColor'] ?? '#ff6b9d',
            $input['hideSectionsBar'] ? 1 : 0,
            $input['showProgress'] ? 1 : 0,
            $input['showIndexes'] ? 1 : 0,
            $input['showReducedModules'] ? 1 : 0,
            $input['markAsViewed'] ? 1 : 0,
            $input['activateViewed'] ? 1 : 0,
            $input['hideAfterProgress'] ? 1 : 0,
            $input['progressTime'] ?? 30,
            $input['navigation'] ?? 'tipo',
            $input['showTitle'] ? 1 : 0,
            $input['nextProductText'] ?? null,
            $input['nextProduct'] ?? null,
            $input['pluralAlias'] ?? 'aulas',
            $input['singularAlias'] ?? 'aula',
            $input['theaterMode'] ? 1 : 0,
            $input['featuredVideo'] ? 1 : 0,
            $input['layout'] ?? '',
            $input['format'] ?? '',
            $input['carouselModules'] ? 1 : 0,
            $input['showTitles'] ? 1 : 0,
            $input['thumbnailFormat'] ?? 'automatico',
            $input['activateBanner'] ? 1 : 0
        ]);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Configurações salvas com sucesso!',
        'produto_id' => $produto_id
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}
?>
