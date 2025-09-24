<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Forbidden']);
    exit;
}

$produto_id = (int)($_POST['produto_id'] ?? 0);
$status_atual = $_POST['status'] ?? 'published';
$novo_status = $status_atual === 'published' ? 'draft' : 'published';

try {
    $stmt = $pdo->prepare('ALTER TABLE vitrine_produtos ADD COLUMN IF NOT EXISTS status VARCHAR(20) DEFAULT "published"');
    @$stmt->execute();
} catch (Throwable $e) { /* ignora */ }

if ($produto_id) {
    try {
        $stmt = $pdo->prepare('UPDATE vitrine_produtos SET status=? WHERE id=?');
        $stmt->execute([$novo_status, $produto_id]);
        $_SESSION['success_message'] = 'Status do produto atualizado para ' . $novo_status . '.';
        header('Location: produto-detalhes.php?id=' . $produto_id);
        exit;
    } catch (Throwable $e) {
        $_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
        header('Location: produto-detalhes.php?id=' . $produto_id);
        exit;
    }
}

$_SESSION['error_message'] = 'Parâmetros inválidos';
header('Location: vitrines.php');
exit;
?>


