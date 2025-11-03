<?php
// processar_contato.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';
    $assunto = $_POST['assunto'] ?? $_POST['departamento'] ?? 'Contato';

    // Simular processamento (em produção, enviaria email)
    $_SESSION['contato_sucesso'] = true;
    $_SESSION['mensagem_contato'] = "Sua mensagem foi enviada com sucesso! Entraremos em contato em breve.";
}

// Redirecionar de volta para a página de origem
$pagina_origem = $_SERVER['HTTP_REFERER'] ?? 'contato.php';
header('Location: ' . $pagina_origem);
exit;
