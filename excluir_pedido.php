<?php
include __DIR__ . '/includes/header.php';

$id = $_GET['id'] ?? 0;

if (isset($pdo) && $id) {
    try {
        // Verificar se o pedido existe
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
        $stmt->execute([$id]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pedido) {
            // Excluir o pedido
            $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Pedido excluído com sucesso!";
        } else {
            $error = "Pedido não encontrado!";
        }
    } catch (Exception $e) {
        $error = "Erro ao excluir pedido: " . $e->getMessage();
    }
} else {
    $error = "ID do pedido não especificado!";
}
?>

<div class="card">
    <h2>Excluir Pedido</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
        <p>O pedido foi excluído do sistema.</p>
        <a href="pedidos.php" style="display: inline-block; background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-top: 1rem;">
            Voltar para Pedidos
        </a>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-error">
            <?php echo $error; ?>
        </div>
        <a href="pedidos.php" style="display: inline-block; background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-top: 1rem;">
            Voltar para Pedidos
        </a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>