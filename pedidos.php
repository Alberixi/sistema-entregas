<?php
include __DIR__ . '/includes/header.php';

// Buscar pedidos do banco de dados com informações do motoboy
$pedidos = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("
            SELECT p.*, m.nome as motoboy_nome, m.placa_moto 
            FROM pedidos p 
            LEFT JOIN motoboys m ON p.motoboy_id = m.id 
            ORDER BY p.criado_em DESC
        ");
        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Se houver erro no JOIN, buscar apenas os pedidos
        try {
            $stmt = $pdo->query("SELECT * FROM pedidos ORDER BY criado_em DESC");
            $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Buscar informações dos motoboys separadamente
            $motoboys = [];
            $stmt = $pdo->query("SELECT id, nome, placa_moto FROM motoboys");
            $motoboys_result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($motoboys_result as $motoboy) {
                $motoboys[$motoboy['id']] = $motoboy;
            }

            // Adicionar informações dos motoboys aos pedidos
            foreach ($pedidos as &$pedido) {
                if ($pedido['motoboy_id'] && isset($motoboys[$pedido['motoboy_id']])) {
                    $pedido['motoboy_nome'] = $motoboys[$pedido['motoboy_id']]['nome'];
                    $pedido['placa_moto'] = $motoboys[$pedido['motoboy_id']]['placa_moto'];
                } else {
                    $pedido['motoboy_nome'] = null;
                    $pedido['placa_moto'] = null;
                }
            }
            unset($pedido); // Quebrar a referência

        } catch (Exception $e2) {
            $error = "Erro ao carregar pedidos: " . $e2->getMessage();
        }
    }
}
?>

<div class="card">
    <h2>Gerenciar Pedidos</h2>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">ID</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Cliente</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Produto</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Quantidade</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Status</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Motoboy</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Data</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;"><?php echo $pedido['id']; ?></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                    <td style="padding: 12px;"><?php echo htmlspecialchars($pedido['produto']); ?></td>
                    <td style="padding: 12px;"><?php echo $pedido['quantidade']; ?></td>
                    <td style="padding: 12px;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; 
                            <?php
                            switch ($pedido['status']) {
                                case 'entregue':
                                    echo 'background: #d4edda; color: #155724;';
                                    break;
                                case 'em_transito':
                                    echo 'background: #fff3cd; color: #856404;';
                                    break;
                                case 'pendente':
                                    echo 'background: #d1ecf1; color: #0c5460;';
                                    break;
                                case 'cancelado':
                                    echo 'background: #f8d7da; color: #721c24;';
                                    break;
                            }
                            ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $pedido['status'])); ?>
                        </span>
                    </td>
                    <td style="padding: 12px;">
                        <?php if (!empty($pedido['motoboy_nome'])): ?>
                            <div style="font-size: 0.9rem;">
                                <div style="font-weight: bold;">🏍️ <?php echo htmlspecialchars($pedido['motoboy_nome']); ?></div>
                                <div style="color: #666; font-size: 0.8rem;"><?php echo $pedido['placa_moto']; ?></div>
                            </div>
                        <?php else: ?>
                            <span style="color: #6c757d; font-style: italic;">Não atribuído</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 12px;"><?php echo date('d/m/Y H:i', strtotime($pedido['criado_em'])); ?></td>
                    <td style="padding: 12px;">
                        <a href="editar_pedido.php?id=<?php echo $pedido['id']; ?>" style="color: #007bff; text-decoration: none; margin-right: 10px;">Editar</a>
                        <a href="excluir_pedido.php?id=<?php echo $pedido['id']; ?>" style="color: #dc3545; text-decoration: none;" onclick="return confirm('Tem certeza que deseja excluir este pedido?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($pedidos)): ?>
                <tr>
                    <td colspan="8" style="padding: 20px; text-align: center; color: #6c757d;">
                        Nenhum pedido encontrado.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>