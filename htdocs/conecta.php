<?php
session_start(); // Inicia a sessão em todas as páginas que incluírem este arquivo

// ALTERE AQUI os dados de conexão se usar outro ambiente.
$host = "127.0.0.1";
$banco = "sistema";
$usuario = "root";
$senha = "";

// Conexão com o banco de dados usando PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Usa consultas preparadas nativas do MySQL.
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // Opcional: configuração que retorna os dados como array associativo por padrão
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Não foi possível conectar ao banco de dados.";
    exit;
}
