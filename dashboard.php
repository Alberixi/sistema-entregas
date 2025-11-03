<?php include __DIR__ . '/includes/header.php';
// Try to fetch data from DB if $pdo exists, otherwise use sample data.
$labels = [];
$counts = [];
if (isset($pdo)) {
    try {
        for ($i = 5; $i >= 0; $i--) {
            $m = date('Y-m', strtotime("-$i months"));
            $labels[] = date('M/Y', strtotime($m . '-01'));
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE DATE_FORMAT(criado_em, '%Y-%m') = ?");
            $stmt->execute([$m]);
            $counts[] = (int)$stmt->fetchColumn();
        }
    } catch (Exception $e) {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $counts = [5, 8, 4, 10, 7, 9];
    }
} else {
    $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $counts = [5, 8, 4, 10, 7, 9];
}
?>
<div class="card">
    <h2>Dashboard</h2>
</div>

<div class="card">
    <h3>Entregas nos últimos 6 meses</h3>
    <canvas id="monthlyChart" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = <?php echo json_encode($labels); ?>;
    const data = <?php echo json_encode($counts); ?>;
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pedidos',
                data: data,
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>