<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

// Conectar ao banco de dados
$host = 'localhost';
$dbname = 'cabazdb';
$username = 'nunes';
$password = 'nunes';
$conn = new mysqli($host, $username, $password, $dbname);

// Verificar a conexão
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verificar se o usuário é admin
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Acesso restrito para administradores.']);
    exit();
}

// Consultar vendas por data
$query = "SELECT produto, SUM(quantidade) AS total_quantidade, SUM(preco * quantidade) AS total_vendas, DATE(data) AS data_venda 
          FROM vendas 
          GROUP BY DATE(data) ORDER BY data_venda DESC";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    $vendasPorDia = [];
    while ($row = $result->fetch_assoc()) {
        $vendasPorDia[] = $row;
    }

    // Retornar os dados em formato JSON
    echo json_encode(['status' => 'success', 'vendas' => $vendasPorDia]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No sales data found']);
}

$conn->close();
?>
