<?php
include __DIR__ . '/includes/header.php';

$id = $_GET['id'] ?? 0;

// Buscar motoboy existente
$motoboy = null;
if (isset($pdo) && $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM motoboys WHERE id = ?");
        $stmt->execute([$id]);
        $motoboy = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Erro ao carregar motoboy: " . $e->getMessage();
    }
}

// Se motoboy não existe, redirecionar
if (!$motoboy) {
    header('Location: motoboys.php');
    exit;
}

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $placa_moto = $_POST['placa_moto'] ?? '';
    $status = $_POST['status'] ?? 'disponivel';

    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("UPDATE motoboys SET nome = ?, telefone = ?, placa_moto = ?, status = ? WHERE id = ?");
            $stmt->execute([$nome, $telefone, $placa_moto, $status, $id]);

            $success = "Motoboy atualizado com sucesso!";
            // Atualizar dados do motoboy
            $motoboy = array_merge($motoboy, [
                'nome' => $nome,
                'telefone' => $telefone,
                'placa_moto' => $placa_moto,
                'status' => $status
            ]);
        } catch (Exception $e) {
            $error = "Erro ao atualizar motoboy: " . $e->getMessage();
        }
    }
}
?>

<div class="card">
    <h2>Editar Motoboy</h2>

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

    <form method="POST" style="max-width: 500px;">
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($motoboy['nome']); ?>"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Telefone:</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($motoboy['telefone']); ?>"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Placa da Moto:</label>
            <input type="text" name="placa_moto" value="<?php echo htmlspecialchars($motoboy['placa_moto']); ?>"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Status:</label>
            <select name="status" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="disponivel" <?php echo $motoboy['status'] == 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                <option value="ocupado" <?php echo $motoboy['status'] == 'ocupado' ? 'selected' : ''; ?>>Ocupado</option>
                <option value="indisponivel" <?php echo $motoboy['status'] == 'indisponivel' ? 'selected' : ''; ?>>Indisponível</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                Atualizar Motoboy
            </button>
            <a href="motoboys.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>