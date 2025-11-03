<?php
session_start();

$host = 'localhost';
$dbname = 'sistema_entregas';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("DROP DATABASE IF EXISTS $dbname");
    $pdo->exec("CREATE DATABASE $dbname");
    $pdo->exec("USE $dbname");

    $pdo->exec("
        CREATE TABLE motoboys (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            telefone VARCHAR(20),
            placa_moto VARCHAR(10),
            status ENUM('disponivel', 'ocupado', 'indisponivel') DEFAULT 'disponivel',
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cliente_nome VARCHAR(255) NOT NULL,
            endereco TEXT NOT NULL,
            produto VARCHAR(255) NOT NULL,
            quantidade INT NOT NULL,
            status ENUM('pendente', 'em_transito', 'entregue', 'cancelado') DEFAULT 'pendente',
            motoboy_id INT NULL,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (motoboy_id) REFERENCES motoboys(id) ON DELETE SET NULL
        )
    ");

    $motoboys = [
        ['João Silva', '(11) 99999-1111', 'ABC1D23', 'disponivel'],
        ['Pedro Santos', '(11) 99999-2222', 'DEF4G56', 'disponivel'],
        ['Carlos Oliveira', '(11) 99999-3333', 'GHI7J89', 'disponivel'],
        ['Miguel Costa', '(11) 99999-4444', 'JKL0M12', 'disponivel'],
        ['Rafael Lima', '(11) 99999-5555', 'MNO3P45', 'disponivel']
    ];

    foreach ($motoboys as $motoboy) {
        $stmt = $pdo->prepare("INSERT INTO motoboys (nome, telefone, placa_moto, status) VALUES (?, ?, ?, ?)");
        $stmt->execute($motoboy);
    }

    $pedidos = [
        ['Maria Silva', 'Rua A, 123 - Centro', 'Notebook', 1, 'entregue', 1, date('Y-m-d H:i:s', strtotime('-2 months'))],
        ['Ana Santos', 'Av. B, 456 - Jardim', 'Mouse', 2, 'em_transito', 2, date('Y-m-d H:i:s', strtotime('-1 month'))],
        ['Paula Oliveira', 'Rua C, 789 - Vila', 'Teclado', 1, 'pendente', null, date('Y-m-d H:i:s')],
        ['Juliana Costa', 'Av. D, 101 - Centro', 'Monitor', 1, 'entregue', 3, date('Y-m-d H:i:s', strtotime('-3 months'))],
        ['Fernanda Lima', 'Rua E, 202 - Jardim', 'Webcam', 1, 'cancelado', null, date('Y-m-d H:i:s', strtotime('-1 month'))]
    ];

    foreach ($pedidos as $pedido) {
        $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_nome, endereco, produto, quantidade, status, motoboy_id, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($pedido);
    }

    $_SESSION['install_success'] = true;
} catch (PDOException $e) {
    die("Erro na instalação: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if (isset($_SESSION['install_success'])): ?>
            <div class="success">
                <h2>✅ Instalação Concluída!</h2>
                <p>Banco criado com sucesso. 5 motoboys e dados de exemplo inseridos.</p>
            </div>
            <a href="index.php" class="btn">Acessar Sistema</a>
        <?php else: ?>
            <h2>Instalação</h2>
            <a href="?install=1" class="btn">Instalar Sistema</a>
        <?php endif; ?>
    </div>
</body>

</html>