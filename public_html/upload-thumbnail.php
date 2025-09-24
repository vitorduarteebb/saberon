<?php
require_once 'config/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    if (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Nenhum arquivo enviado ou erro no upload');
    }
    
    $file = $_FILES['thumbnail'];
    $produto_id = $_POST['produto_id'] ?? null;
    
    if (!$produto_id) {
        throw new Exception('ID do produto é obrigatório');
    }
    
    // Validar tipo de arquivo
    $allowed_types = ['image/jpeg', 'image/png'];
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Apenas arquivos JPG e PNG são permitidos');
    }
    
    // Validar tamanho (5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Arquivo deve ter no máximo 5MB');
    }
    
    // Criar diretório de uploads se não existir
    $upload_dir = 'uploads/thumbnails/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Gerar nome único para o arquivo
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'produto_' . $produto_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Mover arquivo para diretório de uploads
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Erro ao salvar arquivo no servidor');
    }
    
    // Salvar URL no banco de dados
    $thumbnail_url = $filepath;
    
    // Verificar se já existe configuração para este produto
    $stmt = $pdo->prepare("SELECT id FROM produto_configuracoes WHERE produto_id = ?");
    $stmt->execute([$produto_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Atualizar configuração existente
        $stmt = $pdo->prepare("UPDATE produto_configuracoes SET miniatura_url = ?, updated_at = CURRENT_TIMESTAMP WHERE produto_id = ?");
        $stmt->execute([$thumbnail_url, $produto_id]);
    } else {
        // Criar nova configuração
        $stmt = $pdo->prepare("INSERT INTO produto_configuracoes (produto_id, miniatura_url) VALUES (?, ?)");
        $stmt->execute([$produto_id, $thumbnail_url]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Miniatura salva com sucesso!',
        'thumbnail_url' => $thumbnail_url,
        'filename' => $filename
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}
?>
