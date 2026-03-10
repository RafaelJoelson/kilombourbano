<?php
session_start();

// Se não houver sessão ativa, manda de volta para o login
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

require_once 'config.php';

// Busca o resumo (Total arrecadado e total de itens)
$resumo = $pdo->query("SELECT SUM(valor_total) as total, COUNT(*) as qtd_pedidos FROM pedidos")->fetch();
$total_pecas = $pdo->query("SELECT SUM(quantidade) as total FROM pedido_itens")->fetch();

// Busca todos os pedidos com seus itens concatenados para facilitar a visão
$sql = "SELECT p.*, 
        GROUP_CONCAT(CONCAT(i.quantidade, 'x ', i.produto_tipo, ' (', i.cor, ' ', i.tamanho, ')') SEPARATOR '<br>') as detalhes
        FROM pedidos p
        LEFT JOIN pedido_itens i ON p.id = i.pedido_id
        GROUP BY p.id
        ORDER BY p.data_criacao DESC";
$pedidos = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - ONG</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Painel de Pedidos</h1>
            <a href="logout.php" class="text-red-500 underline text-sm">Sair do Sistema</a>
            <a href="exportar.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-bold">
                📊 Exportar para Planilha (CSV)
            </a>
        </div>

        <?php if (isset($_GET['deletado'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            ✅ Pedido deletado com sucesso!
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['erro'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            ❌ Erro ao deletar o pedido. Tente novamente.
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
                <p class="text-gray-500 text-sm">Total Arrecadado</p>
                <p class="text-2xl font-bold text-blue-600">R$ <?php echo number_format($resumo['total'], 2, ',', '.'); ?></p>
            </div>
            <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
                <p class="text-gray-500 text-sm">Total de Pedidos</p>
                <p class="text-2xl font-bold text-green-600"><?php echo $resumo['qtd_pedidos']; ?></p>
            </div>
            <div class="bg-white p-4 rounded shadow border-l-4 border-orange-500">
                <p class="text-gray-500 text-sm">Total de Peças Vendidas</p>
                <p class="text-2xl font-bold text-orange-600"><?php echo $total_pecas['total'] ?? 0; ?></p>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white text-sm">
                        <th class="p-3">Comprador / Contato</th>
                        <th class="p-3">Itens</th>
                        <th class="p-3">Valor</th>
                        <th class="p-3">Indicado por</th>
                        <th class="p-3">Comprovante</th>
                        <th class="p-3">Data</th>
                        <th class="p-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach ($pedidos as $p): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">
                            <span class="font-bold"><?php echo $p['nome_comprador']; ?></span><br>
                            <span class="text-gray-500 text-xs"><?php echo $p['email']; ?></span><br>
                            <a href="https://wa.me/55<?php echo preg_replace('/\D/', '', $p['whatsapp']); ?>" target="_blank" class="text-green-600 font-medium">
                                WhatsApp
                            </a>
                        </td>
                        <td class="p-3"><?php echo $p['detalhes']; ?></td>
                        <td class="p-3 font-bold text-blue-700 text-base">R$ <?php echo number_format($p['valor_total'], 2, ',', '.'); ?></td>
                        <td class="p-3"><?php echo $p['indicado_por']; ?></td>
                        <td class="p-3">
                            <a href="<?php echo $p['comprovante_path']; ?>" target="_blank" class="bg-gray-200 px-2 py-1 rounded text-xs hover:bg-gray-300">
                                Ver Arquivo 📄
                            </a>
                        </td>
                        <td class="p-3 text-gray-500"><?php echo date('d/m/H:i', strtotime($p['data_criacao'])); ?></td>
                        <td class="p-3">
                            <button onclick="confirmarExclusao(<?php echo $p['id']; ?>)" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-700 font-bold">
                                🗑️ Deletar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmarExclusao(pedidoId) {
            if (confirm('⚠️ Tem certeza que deseja deletar este pedido? Esta ação não pode ser desfeita!')) {
                window.location.href = 'deletar-pedido.php?id=' + pedidoId;
            }
        }
    </script>

</body>
</html>