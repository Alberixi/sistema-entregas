<?php
include __DIR__ . '/includes/header.php';

// Buscar motoboys disponíveis (LIMIT 5 para garantir)
$motoboys = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT * FROM motoboys WHERE status = 'disponivel' ORDER BY nome LIMIT 5");
        $motoboys = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar motoboys: " . $e->getMessage();
    }
}

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_nome = $_POST['cliente_nome'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $produto = $_POST['produto'] ?? '';
    $quantidade = $_POST['quantidade'] ?? '';
    $status = $_POST['status'] ?? 'pendente';
    $motoboy_id = $_POST['motoboy_id'] ?? null;

    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_nome, endereco, produto, quantidade, status, motoboy_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$cliente_nome, $endereco, $produto, $quantidade, $status, $motoboy_id]);

            // Se um motoboy foi atribuído e status é em_transito, atualizar seu status para ocupado
            if ($motoboy_id && $status == 'em_transito') {
                $stmt = $pdo->prepare("UPDATE motoboys SET status = 'ocupado' WHERE id = ?");
                $stmt->execute([$motoboy_id]);
            }

            $success = "Pedido criado com sucesso!";
            // Limpar formulário
            $_POST = [];
        } catch (Exception $e) {
            $error = "Erro ao criar pedido: " . $e->getMessage();
        }
    }
}
?>

<div class="card">
    <h2>Novo Pedido</h2>

    <?php if (isset($success)): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div>
            <h3>Informações do Pedido</h3>
            <form method="POST">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nome do Cliente:</label>
                    <input type="text" name="cliente_nome" value="<?php echo $_POST['cliente_nome'] ?? ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Endereço:</label>
                    <textarea name="endereco" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; height: 80px;" required><?php echo $_POST['endereco'] ?? ''; ?></textarea>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Produto:</label>
                    <input type="text" name="produto" value="<?php echo $_POST['produto'] ?? ''; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Quantidade:</label>
                    <input type="number" name="quantidade" value="<?php echo $_POST['quantidade'] ?? 1; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" min="1" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status:</label>
                    <select name="status" id="statusSelect" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="pendente" <?php echo ($_POST['status'] ?? 'pendente') == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                        <option value="em_transito" <?php echo ($_POST['status'] ?? '') == 'em_transito' ? 'selected' : ''; ?>>Em Trânsito</option>
                        <option value="entregue" <?php echo ($_POST['status'] ?? '') == 'entregue' ? 'selected' : ''; ?>>Entregue</option>
                        <option value="cancelado" <?php echo ($_POST['status'] ?? '') == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                </div>

                <div style="margin-bottom: 1rem;" id="motoboyField">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Atribuir Motoboy:</label>
                    <select name="motoboy_id" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="">-- Selecionar Motoboy --</option>
                        <?php foreach ($motoboys as $motoboy): ?>
                            <option value="<?php echo $motoboy['id']; ?>" <?php echo ($_POST['motoboy_id'] ?? '') == $motoboy['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($motoboy['nome']); ?> - <?php echo $motoboy['placa_moto']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color: #666;">Apenas motoboys disponíveis são mostrados (máx. 5)</small>
                </div>

                <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                    Criar Pedido
                </button>
            </form>
        </div>

        <div>
            <h3>Motoboys Disponíveis (<?php echo count($motoboys); ?>)</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if (empty($motoboys)): ?>
                    <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; text-align: center;">
                        Nenhum motoboy disponível no momento
                    </div>
                <?php else: ?>
                    <?php foreach ($motoboys as $motoboy): ?>
                        <div style="background: #e8f5e8; border: 2px solid #28a745; border-radius: 8px; padding: 15px;">
                            <div style="font-weight: bold; color: #155724; margin-bottom: 5px;">
                                🏍️ <?php echo htmlspecialchars($motoboy['nome']); ?>
                            </div>
                            <div style="font-size: 0.9rem; color: #666;">
                                <div>📱 <?php echo $motoboy['telefone']; ?></div>
                                <div>🔢 Placa: <?php echo $motoboy['placa_moto']; ?></div>
                                <div style="color: #28a745; font-weight: bold;">● Disponível</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Mostrar/ocultar campo de motoboy baseado no status
    document.getElementById('statusSelect').addEventListener('change', function() {
        const motoboyField = document.getElementById('motoboyField');
        if (this.value === 'em_transito') {
            motoboyField.style.display = 'block';
        } else {
            motoboyField.style.display = 'block'; // Mantém visível, mas opcional
        }
    });

    // Inicializar visibilidade
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('statusSelect');
        const motoboyField = document.getElementById('motoboyField');
        if (statusSelect.value !== 'em_transito') {
            // Mantém visível para todos os status
            motoboyField.style.display = 'block';
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>