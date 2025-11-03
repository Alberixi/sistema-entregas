<?php
include __DIR__ . '/includes/header.php';

// Buscar motoboys
$motoboys = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT * FROM motoboys ORDER BY status, nome");
        $motoboys = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar motoboys: " . $e->getMessage();
    }
}

// Contar pedidos ativos por motoboy
$pedidos_ativos_por_motoboy = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("
            SELECT motoboy_id, COUNT(*) as pedidos_ativos 
            FROM pedidos 
            WHERE motoboy_id IS NOT NULL 
            AND status IN ('pendente', 'em_transito')
            GROUP BY motoboy_id
        ");
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $pedidos_ativos_por_motoboy[$row['motoboy_id']] = $row['pedidos_ativos'];
        }
    } catch (Exception $e) {
        // Ignora erro
    }
}
?>

<div class="card">
    <h2>Gerenciar Motoboys</h2>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        <?php foreach ($motoboys as $motoboy): ?>
            <div style="background: <?php
                                    echo $motoboy['status'] == 'disponivel' ? '#e8f5e8' : ($motoboy['status'] == 'ocupado' ? '#fff3cd' : '#f8d7da');
                                    ?>; 
            border: 2px solid <?php
                                echo $motoboy['status'] == 'disponivel' ? '#28a745' : ($motoboy['status'] == 'ocupado' ? '#ffc107' : '#dc3545');
                                ?>; 
            border-radius: 8px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                    <div>
                        <h3 style="margin: 0 0 5px 0; color: #2c3e50;">🏍️ <?php echo htmlspecialchars($motoboy['nome']); ?></h3>
                        <div style="font-weight: bold; color: <?php
                                                                echo $motoboy['status'] == 'disponivel' ? '#28a745' : ($motoboy['status'] == 'ocupado' ? '#ffc107' : '#dc3545');
                                                                ?>;">
                            ●
                            <?php
                            if ($motoboy['status'] == 'ocupado') {
                                echo 'Em Entrega (' . ($pedidos_ativos_por_motoboy[$motoboy['id']] ?? 0) . ' pedidos)';
                            } else {
                                echo ucfirst($motoboy['status']);
                            }
                            ?>
                        </div>
                    </div>
                    <div style="background: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">
                        ID: <?php echo $motoboy['id']; ?>
                    </div>
                </div>

                <div style="color: #666; margin-bottom: 15px;">
                    <div style="margin-bottom: 5px;">📱 <?php echo $motoboy['telefone']; ?></div>
                    <div>🔢 Placa: <?php echo $motoboy['placa_moto']; ?></div>
                    <div style="margin-top: 10px; font-size: 0.9rem;">
                        <strong>Entregas ativas:</strong> <?php echo $pedidos_ativos_por_motoboy[$motoboy['id']] ?? 0; ?>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="editar_motoboy.php?id=<?php echo $motoboy['id']; ?>" style="background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9rem; display: inline-block;">
                        Editar
                    </a>
                    <?php if ($motoboy['status'] == 'disponivel'): ?>
                        <form method="POST" action="alterar_status_motoboy.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo $motoboy['id']; ?>">
                            <input type="hidden" name="status" value="ocupado">
                            <button type="submit" style="background: #ffc107; color: black; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9rem;">
                                Marcar Ocupado
                            </button>
                        </form>
                    <?php elseif ($motoboy['status'] == 'ocupado'): ?>
                        <form method="POST" action="alterar_status_motoboy.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo $motoboy['id']; ?>">
                            <input type="hidden" name="status" value="disponivel">
                            <button type="submit" style="background: #28a745; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9rem;">
                                Marcar Disponível
                            </button>
                        </form>
                    <?php endif; ?>
                    <form method="POST" action="alterar_status_motoboy.php" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $motoboy['id']; ?>">
                        <input type="hidden" name="status" value="indisponivel">
                        <button type="submit" style="background: #dc3545; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9rem;">
                            Indisponível
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>