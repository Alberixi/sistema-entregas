<?php
// check_database.php
session_start();

// Configurações do banco de dados
$host = 'localhost';
$dbname = 'sistema_entregas';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>Verificação do Banco de Dados</h2>";

    // Verificar tabela motoboys
    $stmt = $pdo->query("SHOW COLUMNS FROM motoboys");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h3>Tabela: motoboys</h3>";
    echo "<table border='1'><tr><th>Campo</th><th>Tipo</th></tr>";
    foreach ($columns as $column) {
        echo "<tr><td>{$column['Field']}</td><td>{$column['Type']}</td></tr>";
    }
    echo "</table>";

    // Verificar tabela pedidos
    $stmt = $pdo->query("SHOW COLUMNS FROM pedidos");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h3>Tabela: pedidos</h3>";
    echo "<table border='1'><tr><th>Campo</th><th>Tipo</th></tr>";
    foreach ($columns as $column) {
        echo "<tr><td>{$column['Field']}</td><td>{$column['Type']}</td></tr>";
    }
    echo "</table>";

    // Verificar dados
    echo "<h3>Motoboys Cadastrados:</h3>";
    $stmt = $pdo->query("SELECT * FROM motoboys");
    $motoboys = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Placa</th><th>Status</th></tr>";
    foreach ($motoboys as $motoboy) {
        echo "<tr><td>{$motoboy['id']}</td><td>{$motoboy['nome']}</td><td>{$motoboy['telefone']}</td><td>{$motoboy['placa_moto']}</td><td>{$motoboy['status']}</td></tr>";
    }
    echo "</table>";

    echo "<h3>Pedidos Cadastrados:</h3>";
    $stmt = $pdo->query("SELECT * FROM pedidos");
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'><tr><th>ID</th><th>Cliente</th><th>Produto</th><th>Motoboy ID</th><th>Status</th></tr>";
    foreach ($pedidos as $pedido) {
        echo "<tr><td>{$pedido['id']}</td><td>{$pedido['cliente_nome']}</td><td>{$pedido['produto']}</td><td>{$pedido['motoboy_id']}</td><td>{$pedido['status']}</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
