<?php
require_once 'config/init.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=tags.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID','Nome','Criado em']);
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS tags (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(255) NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $stmt = $pdo->query("SELECT id, nome, created_at FROM tags ORDER BY id ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [$row['id'],$row['nome'],$row['created_at']]);
    }
} catch (Throwable $e) {
    fputcsv($output, ['Erro', $e->getMessage()]);
}
fclose($output);
exit;
?>


