<?php
include __DIR__ . '/includes/header.php';

// Buscar dados para relatórios
$stats = [];
if (isset($pdo)) {
    try {
        // Estatísticas básicas
        $stats['total_pedidos'] = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
        $stats['pedidos_entregues'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'entregue'")->fetchColumn();
        $stats['pedidos_pendentes'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'pendente'")->fetchColumn();
        $stats['pedidos_transito'] = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'em_transito'")->fetchColumn();

        // Top motoboys
        $stmt = $pdo->query("
            SELECT m.nome, COUNT(p.id) as total_entregas 
            FROM motoboys m 
            LEFT JOIN pedidos p ON m.id = p.motoboy_id AND p.status = 'entregue'
            GROUP BY m.id 
            ORDER BY total_entregas DESC 
            LIMIT 5
        ");
        $stats['top_motoboys'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Pedidos por mês
        $stmt = $pdo->query("
            SELECT DATE_FORMAT(criado_em, '%Y-%m') as mes, 
                   COUNT(*) as total,
                   SUM(CASE WHEN status = 'entregue' THEN 1 ELSE 0 END) as entregues
            FROM pedidos 
            WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY mes 
            ORDER BY mes DESC
            LIMIT 6
        ");
        $stats['pedidos_mes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar relatórios: " . $e->getMessage();
    }
}
?>

<div class="card">
    <h2>📈 Relatórios e Estatísticas</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
            <div class="stat-number"><?php echo $stats['total_pedidos'] ?? 0; ?></div>
            <div class="stat-label">Total de Pedidos</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #27ae60, #219a52);">
            <div class="stat-number"><?php echo $stats['pedidos_entregues'] ?? 0; ?></div>
            <div class="stat-label">Pedidos Entregues</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <div class="stat-number"><?php echo $stats['pedidos_pendentes'] ?? 0; ?></div>
            <div class="stat-label">Pedidos Pendentes</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
            <div class="stat-number"><?php echo $stats['pedidos_transito'] ?? 0; ?></div>
            <div class="stat-label">Em Trânsito</div>
        </div>
    </div>
</div>
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div class="card">
        <h3>🏆 Top Motoboys</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php if (!empty($stats['top_motoboys'])): ?>
                <?php foreach ($stats['top_motoboys'] as $index => $motoboy): ?>
                    <div style="display: flex; justify-content: between; align-items: center; padding: 1rem; background: var(--card-bg); border-radius: 10px; border: 1px solid var(--border-color);">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="font-size: 1.5rem;">
                                <?php
                                $medals = ['🥇', '🥈', '🥉', '4️⃣', '5️⃣'];
                                echo $medals[$index] ?? '🔹';
                                ?>
                            </div>
                            <div>
                                <div style="font-weight: bold;"><?php echo htmlspecialchars($motoboy['nome']); ?></div>
                                <div style="color: #666; font-size: 0.9rem;"><?php echo $motoboy['total_entregas']; ?> entregas</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; color: #666; padding: 2rem;">
                    Nenhum dado disponível
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h3>📊 Pedidos dos Últimos 6 Meses</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php if (!empty($stats['pedidos_mes'])): ?>
                <?php foreach (array_reverse($stats['pedidos_mes']) as $mes): ?>
                    <div style="padding: 1rem; background: var(--card-bg); border-radius: 10px; border: 1px solid var(--border-color);">
                        <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 0.5rem;">
                            <div style="font-weight: bold;">
                                <?php echo date('M/Y', strtotime($mes['mes'] . '-01')); ?>
                            </div>
                            <div style="background: #3498db; color: white; padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem;">
                                Total: <?php echo $mes['total']; ?>
                            </div>
                        </div>
                        <div style="background: #dff5faff; height: 10px; border-radius: 5px; overflow: hidden;">
                            <div style="background: #27ae60; height: 100%; width: <?php echo $mes['total'] > 0 ? ($mes['entregues'] / $mes['total'] * 100) : 0; ?>%; border-radius: 5px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: #666; margin-top: 0.5rem;">
                            <span>✅ <?php echo $mes['entregues']; ?> entregues</span>
                            <span>📦 <?php echo $mes['total'] - $mes['entregues']; ?> outros</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; color: #666; padding: 2rem;">
                    Nenhum dado disponível
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<a href="exportar_relatorios.php" class="fab" title="Exportar Relatórios">
    📥
</a>

<?php include __DIR__ . '/includes/footer.php'; ?>