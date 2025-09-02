<?php
header("Access-Control-Allow-Origin: *"); // permite qualquer origem
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");


header('Content-Type: application/json');
$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

// Conecta ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Consulta o estoque de produtos
//$sql = "SELECT nome, quantidade FROM produtos";
$sql = "SELECT id, nome, preco, quantidade, imagem FROM produtos";
//$sql = "SELECT id, nome, preco, quantidade FROM produtos";
$result = $conn->query($sql);

$produtos = [];
while ($row = $result->fetch_assoc()) {
    $produtos[] = $row;
}

echo json_encode(["status" => "success", "produtos" => $produtos]);

$conn->close();
?>
