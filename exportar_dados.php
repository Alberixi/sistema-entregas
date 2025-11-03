<?php
// exportar_dados.php
session_start();

$tipo = $_GET['tipo'] ?? 'pedidos';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $tipo . '_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

if ($tipo === 'pedidos') {
    fputcsv($output, ['ID', 'Cliente', 'Produto', 'Quantidade', 'Status', 'Motoboy', 'Data']);
    // Aqui você adicionaria os dados reais do banco
} else {
    fputcsv($output, ['ID', 'Nome', 'Telefone', 'Placa', 'Status']);
}

fclose($output);
exit;
?><?php
// includes/footer.php