<?php
// exportar_relatorios.php
session_start();

// Conexão com o banco de dados
try {
    require_once __DIR__ . '/config/database.php';
    $database = new Database();
    $pdo = $database->getConnection();
} catch (Exception $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// Buscar dados para o relatório
$relatorio_data = [];
if (isset($pdo)) {
    try {
        // Dados gerais
        $relatorio_data['total_pedidos'] = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
        $relatorio_data['pedidos_entregues'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'entregue'")->fetchColumn();
        $relatorio_data['pedidos_pendentes'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'pendente'")->fetchColumn();
        $relatorio_data['pedidos_transito'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'em_transito'")->fetchColumn();
        $relatorio_data['pedidos_cancelados'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'cancelado'")->fetchColumn();

        // Pedidos dos últimos 6 meses
        $stmt = $pdo->query("
            SELECT DATE_FORMAT(criado_em, '%Y-%m') as mes, 
                   COUNT(*) as total,
                   SUM(CASE WHEN status = 'entregue' THEN 1 ELSE 0 END) as entregues,
                   SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as pendentes,
                   SUM(CASE WHEN status = 'em_transito' THEN 1 ELSE 0 END) as em_transito
            FROM pedidos 
            WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY mes 
            ORDER BY mes
        ");
        $relatorio_data['pedidos_mes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Top motoboys
        $stmt = $pdo->query("
            SELECT m.nome, m.telefone, m.placa_moto,
                   COUNT(p.id) as total_entregas,
                   SUM(CASE WHEN p.status = 'entregue' THEN 1 ELSE 0 END) as entregues_concluidas
            FROM motoboys m 
            LEFT JOIN pedidos p ON m.id = p.motoboy_id
            GROUP BY m.id 
            ORDER BY total_entregas DESC
        ");
        $relatorio_data['motoboys'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Todos os pedidos para detalhamento
        $stmt = $pdo->query("
            SELECT p.*, m.nome as motoboy_nome 
            FROM pedidos p 
            LEFT JOIN motoboys m ON p.motoboy_id = m.id 
            ORDER BY p.criado_em DESC
        ");
        $relatorio_data['todos_pedidos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die("Erro ao buscar dados: " . $e->getMessage());
    }
}

// Configurar headers para download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="relatorio_entregas_' . date('Y-m-d') . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 30px;
        }

        .stat-number {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>

<body>
    <div class="title">Relatório de Entregas - <?php echo date('d/m/Y'); ?></div>

    <div class="section">
        <table>
            <tr>
                <th colspan="4" style="background-color: #3498db; color: white;">📊 ESTATÍSTICAS GERAIS</th>
            </tr>
            <tr>
                <th>Total de Pedidos</th>
                <th>Entregues</th>
                <th>Pendentes</th>
                <th>Em Trânsito</th>
                <th>Cancelados</th>
            </tr>
            <tr>
                <td class="stat-number"><?php echo $relatorio_data['total_pedidos']; ?></td>
                <td class="stat-number"><?php echo $relatorio_data['pedidos_entregues']; ?></td>
                <td class="stat-number"><?php echo $relatorio_data['pedidos_pendentes']; ?></td>
                <td class="stat-number"><?php echo $relatorio_data['pedidos_transito']; ?></td>
                <td class="stat-number"><?php echo $relatorio_data['pedidos_cancelados']; ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table>
            <tr>
                <th colspan="5" style="background-color: #27ae60; color: white;">📈 PEDIDOS POR MÊS (Últimos 6 meses)</th>
            </tr>
            <tr>
                <th>Mês/Ano</th>
                <th>Total</th>
                <th>Entregues</th>
                <th>Pendentes</th>
                <th>Em Trânsito</th>
            </tr>
            <?php foreach ($relatorio_data['pedidos_mes'] as $mes): ?>
                <tr>
                    <td><?php echo date('m/Y', strtotime($mes['mes'] . '-01')); ?></td>
                    <td><?php echo $mes['total']; ?></td>
                    <td><?php echo $mes['entregues']; ?></td>
                    <td><?php echo $mes['pendentes']; ?></td>
                    <td><?php echo $mes['em_transito']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="section">
        <table>
            <tr>
                <th colspan="5" style="background-color: #e74c3c; color: white;">🏍️ DESEMPENHO DOS MOTOBOYS</th>
            </tr>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Placa</th>
                <th>Total de Entregas</th>
                <th>Entregues Concluídas</th>
            </tr>
            <?php foreach ($relatorio_data['motoboys'] as $motoboy): ?>
                <tr>
                    <td><?php echo htmlspecialchars($motoboy['nome']); ?></td>
                    <td><?php echo $motoboy['telefone']; ?></td>
                    <td><?php echo $motoboy['placa_moto']; ?></td>
                    <td><?php echo $motoboy['total_entregas']; ?></td>
                    <td><?php echo $motoboy['entregues_concluidas']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="section">
        <table>
            <tr>
                <th colspan="8" style="background-color: #f39c12; color: white;">📋 DETALHAMENTO DE TODOS OS PEDIDOS</th>
            </tr>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Status</th>
                <th>Motoboy</th>
                <th>Data Criação</th>
                <th>Endereço</th>
            </tr>
            <?php foreach ($relatorio_data['todos_pedidos'] as $pedido): ?>
                <tr>
                    <td><?php echo $pedido['id']; ?></td>
                    <td><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                    <td><?php echo htmlspecialchars($pedido['produto']); ?></td>
                    <td><?php echo $pedido['quantidade']; ?></td>
                    <td>
                        <?php
                        $status_labels = [
                            'pendente' => 'Pendente',
                            'em_transito' => 'Em Trânsito',
                            'entregue' => 'Entregue',
                            'cancelado' => 'Cancelado'
                        ];
                        echo $status_labels[$pedido['status']] ?? $pedido['status'];
                        ?>
                    </td>
                    <td><?php echo $pedido['motoboy_nome'] ? htmlspecialchars($pedido['motoboy_nome']) : 'Não atribuído'; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($pedido['criado_em'])); ?></td>
                    <td><?php echo htmlspecialchars($pedido['endereco']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div style="margin-top: 30px; font-style: italic;">
        Relatório gerado em: <?php echo date('d/m/Y H:i:s'); ?><br>
        Sistema de Entregas - <?php echo $_SESSION['empresa_nome'] ?? 'Sistema de Entregas'; ?>
    </div>
</body>

</html>