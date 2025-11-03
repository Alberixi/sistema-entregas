<?php
include __DIR__ . '/includes/header.php';

$id = $_GET['id'] ?? 0;

// Buscar motoboys
$motoboys = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT * FROM motoboys ORDER BY status, nome LIMIT 10");
        $motoboys = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar motoboys: " . $e->getMessage();
    }
}

// Buscar pedido existente
$pedido = null;
if (isset($pdo) && $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
        $stmt->execute([$id]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar pedido: " . $e->getMessage();
    }
}

// Se pedido não existe, redirecionar
if (!$pedido) {
    header('Location: pedidos.php');
    exit;
}

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_nome = $_POST['cliente_nome'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $produto = $_POST['produto'] ?? '';
    $quantidade = $_POST['quantidade'] ?? '';
    $status = $_POST['status'] ?? 'pendente';
    $motoboy_id = $_POST['motoboy_id'] ?? null;

    if (isset($pdo)) {
        try {
            // Atualizar pedido
            $stmt = $pdo->prepare("UPDATE pedidos SET cliente_nome = ?, endereco = ?, produto = ?, quantidade = ?, status = ?, motoboy_id = ? WHERE id = ?");
            $stmt->execute([$cliente_nome, $endereco, $produto, $quantidade, $status, $motoboy_id, $id]);

            // Atualizar status do motoboy se necessário
            if ($motoboy_id) {
                $novo_status = ($status == 'em_transito') ? 'ocupado' : 'disponivel';
                $stmt = $pdo->prepare("UPDATE motoboys SET status = ? WHERE id = ?");
                $stmt->execute([$novo_status, $motoboy_id]);
            }

            $success = "Pedido atualizado com sucesso!";
            // Atualizar dados do pedido
            $pedido = array_merge($pedido, [
                'cliente_nome' => $cliente_nome,
                'endereco' => $endereco,
                'produto' => $produto,
                'quantidade' => $quantidade,
                'status' => $status,
                'motoboy_id' => $motoboy_id
            ]);
        } catch (Exception $e) {
            $error = "Erro ao atualizar pedido: " . $e->getMessage();
        }
    }
}
?>

<div class="card">
    <h2>Editar Pedido #<?php echo $pedido['id']; ?></h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div>
            <form method="POST">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nome do Cliente:</label>
                    <input type="text" name="cliente_nome" value="<?php echo htmlspecialchars($pedido['cliente_nome']); ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Endereço:</label>
                    <textarea name="endereco" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; height: 80px;" required><?php echo htmlspecialchars($pedido['endereco']); ?></textarea>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Produto:</label>
                    <input type="text" name="produto" value="<?php echo htmlspecialchars($pedido['produto']); ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Quantidade:</label>
                    <input type="number" name="quantidade" value="<?php echo $pedido['quantidade']; ?>"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" min="1" required>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status:</label>
                    <select name="status" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="pendente" <?php echo $pedido['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                        <option value="em_transito" <?php echo $pedido['status'] == 'em_transito' ? 'selected' : ''; ?>>Em Trânsito</option>
                        <option value="entregue" <?php echo $pedido['status'] == 'entregue' ? 'selected' : ''; ?>>Entregue</option>
                        <option value="cancelado" <?php echo $pedido['status'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Motoboy:</label>
                    <select name="motoboy_id" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="">-- Nenhum motoboy atribuído --</option>
                        <?php foreach ($motoboys as $motoboy): ?>
                            <option value="<?php echo $motoboy['id']; ?>" <?php echo $pedido['motoboy_id'] == $motoboy['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($motoboy['nome']); ?> - <?php echo $motoboy['placa_moto']; ?>
                                (<?php echo ucfirst($motoboy['status']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                        Atualizar Pedido
                    </button>
                    <a href="pedidos.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>

        <div>
            <h3>Status dos Motoboys</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($motoboys as $motoboy): ?>
                    <div style="background: <?php
                                            echo $motoboy['status'] == 'disponivel' ? '#e8f5e8' : ($motoboy['status'] == 'ocupado' ? '#fff3cd' : '#f8d7da');
                                            ?>; 
                    border: 2px solid <?php
                                        echo $motoboy['status'] == 'disponivel' ? '#28a745' : ($motoboy['status'] == 'ocupado' ? '#ffc107' : '#dc3545');
                                        ?>; 
                    border-radius: 8px; padding: 15px;">
                        <div style="font-weight: bold; margin-bottom: 5px;">
                            🏍️ <?php echo htmlspecialchars($motoboy['nome']); ?>
                        </div>
                        <div style="font-size: 0.9rem; color: #666;">
                            <div>📱 <?php echo $motoboy['telefone']; ?></div>
                            <div>🔢 Placa: <?php echo $motoboy['placa_moto']; ?></div>
                            <div style="font-weight: bold; color: <?php
                                                                    echo $motoboy['status'] == 'disponivel' ? '#28a745' : ($motoboy['status'] == 'ocupado' ? '#ffc107' : '#dc3545');
                                                                    ?>;">
                                ● <?php echo ucfirst($motoboy['status']); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>