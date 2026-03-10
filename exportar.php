<?php
require_once 'config.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=pedidos_ong_'.date('Y-m-d').'.csv');

$output = fopen('php://output', 'w');

// Cabeçalhos (Ajustado para o Google Sheets ler bem)
fputcsv($output, ['ID', 'Comprador', 'Email', 'WhatsApp', 'Endereco', 'Indicado Por', 'Valor Total', 'Data']);

$query = $pdo->query("SELECT id, nome_comprador, email, whatsapp, endereco, indicado_por, valor_total, data_criacao FROM pedidos ORDER BY id DESC");

while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit;