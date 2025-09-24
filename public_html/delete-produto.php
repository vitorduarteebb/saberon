<?php
require_once 'config/init.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$produto_id = (int)($_POST['produto_id'] ?? 0);

if ($produto_id) {
    try {
        // Remover filhos
        $pdo->prepare('DELETE FROM produto_aulas WHERE produto_id=?')->execute([$produto_id]);
        $pdo->prepare('DELETE FROM produto_modulos WHERE produto_id=?')->execute([$produto_id]);
        // Remover produto
        $pdo->prepare('DELETE FROM vitrine_produtos WHERE id=?')->execute([$produto_id]);
        $_SESSION['success_message'] = 'Produto deletado com sucesso.';
        header('Location: vitrines.php');
        exit;
    } catch (Throwable $e) {
        $_SESSION['error_message'] = 'Erro ao deletar: ' . $e->getMessage();
        header('Location: produto-detalhes.php?id=' . $produto_id);
        exit;
    }
}

$_SESSION['error_message'] = 'Produto inválido';
header('Location: vitrines.php');
exit;
?>


