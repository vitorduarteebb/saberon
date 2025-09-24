<?php
require_once 'config/init.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=usuarios.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID','Nome','Email','Categoria','Criado em']);
try {
    $stmt = $pdo->query("SELECT id, nome, email, `role`, created_at FROM usuarios ORDER BY id ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [$row['id'],$row['nome'],$row['email'],$row['role'],$row['created_at']]);
    }
} catch (Throwable $e) {
    // Em caso de erro, gerar CSV com mensagem
    fputcsv($output, ['Erro', $e->getMessage()]);
}
fclose($output);
exit;
?>


