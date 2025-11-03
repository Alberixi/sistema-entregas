<?php
// alterar_status_motoboy.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $status = $_POST['status'] ?? '';

    if ($id && $status) {
        // Conexão com o banco de dados
        try {
            require_once __DIR__ . '/config/database.php';
            $database = new Database();
            $pdo = $database->getConnection();

            $stmt = $pdo->prepare("UPDATE motoboys SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);

            $_SESSION['success'] = "Status do motoboy atualizado com sucesso!";
        } catch (Exception $e) {
            $_SESSION['error'] = "Erro ao atualizar status: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Dados inválidos!";
    }
}

header('Location: motoboys.php');
exit;
