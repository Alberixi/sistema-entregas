<?php
include __DIR__ . '/includes/header.php';

// Processar configurações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['empresa_nome'])) {
        $_SESSION['empresa_nome'] = $_POST['empresa_nome'];
        $success = "Configurações salvas com sucesso!";
    }
}
?>

<div class="card">
    <h2>⚙️ Configurações do Sistema</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="max-width: 600px;">
        <div style="margin-bottom: 2rem;">
            <h3>Informações da Empresa</h3>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nome da Empresa:</label>
                <input type="text" name="empresa_nome" value="<?php echo $_SESSION['empresa_nome'] ?? 'Sistema de Entregas'; ?>"
                    style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <h3>Preferências de Interface</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tema:</label>
                    <div style="display: flex; gap: 1rem;">
                        <form method="POST" style="display: inline;">
                            <button type="submit" name="toggle_dark_mode" class="btn" style="background: <?php echo $dark_mode ? '#95a5a6' : '#3498db'; ?>;">
                                <?php echo $dark_mode ? '☀️ Modo Claro' : '🌙 Modo Escuro'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <h3>Exportação de Dados</h3>
            <div style="display: flex; gap: 1rem;">
                <a href="exportar_dados.php?tipo=pedidos" class="btn btn-success">📥 Exportar Pedidos</a>
                <a href="exportar_dados.php?tipo=motoboys" class="btn btn-success">📥 Exportar Motoboys</a>
            </div>
        </div>

        <button type="submit" class="btn" style="background: var(--success-color);">
            💾 Salvar Configurações
        </button>
    </form>
</div>

<div class="card">
    <h3>📊 Estatísticas do Sistema</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div style="text-align: center; padding: 1rem; background: var(--card-bg); border-radius: 10px; border: 1px solid var(--border-color);">
            <div style="font-size: 2rem;">📦</div>
            <div style="font-weight: bold;">Total de Pedidos</div>
            <div style="font-size: 1.5rem; color: var(--primary-color);">
                <?php
                if (isset($pdo)) {
                    echo $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
                } else {
                    echo "0";
                }
                ?>
            </div>
        </div>

        <div style="text-align: center; padding: 1rem; background: var(--card-bg); border-radius: 10px; border: 1px solid var(--border-color);">
            <div style="font-size: 2rem;">🏍️</div>
            <div style="font-weight: bold;">Motoboys</div>
            <div style="font-size: 1.5rem; color: var(--primary-color);">
                <?php
                if (isset($pdo)) {
                    echo $pdo->query("SELECT COUNT(*) FROM motoboys")->fetchColumn();
                } else {
                    echo "0";
                }
                ?>
            </div>
        </div>

        <div style="text-align: center; padding: 1rem; background: var(--card-bg); border-radius: 10px; border: 1px solid var(--border-color);">
            <div style="font-size: 2rem;">✅</div>
            <div style="font-weight: bold;">Taxa de Entrega</div>
            <div style="font-size: 1.5rem; color: var(--success-color);">
                <?php
                if (isset($pdo)) {
                    $total = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
                    $entregues = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE status = 'entregue'")->fetchColumn();
                    echo $total > 0 ? round(($entregues / $total) * 100) : 0;
                    echo "%";
                } else {
                    echo "0%";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>