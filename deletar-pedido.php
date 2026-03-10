<?php
session_start();

// Se não houver sessão ativa, manda de volta para o login
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

require_once 'config.php';

// Validar se o ID foi fornecido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$pedido_id = intval($_GET['id']);

try {
    // Iniciar transação para garantir que tudo seja deletado junto
    $pdo->beginTransaction();

    // Deletar os itens do pedido
    $stmt = $pdo->prepare("DELETE FROM pedido_itens WHERE pedido_id = ?");
    $stmt->execute([$pedido_id]);

    // Deletar o pedido
    $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id = ?");
    $stmt->execute([$pedido_id]);

    // Confirmar a transação
    $pdo->commit();

    // Redirecionar de volta ao painel com mensagem de sucesso
    header("Location: admin.php?deletado=1");
    exit;

} catch (Exception $e) {
    // Reverter transação em caso de erro
    $pdo->rollBack();
    
    // Redirecionar de volta ao painel com mensagem de erro
    header("Location: admin.php?erro=1");
    exit;
}
?>
