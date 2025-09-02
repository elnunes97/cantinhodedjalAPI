<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Erro de conexão"]));
}
$data_inicio = $_POST['data_inicio'] ?? '';
$data_fim = $_POST['data_fim'] ?? '';

//$data_inicio = $_GET['data_inicio'] ?? '';
//$data_fim = $_GET['data_fim'] ?? '';

if (empty($data_inicio) || empty($data_fim)) {
    echo json_encode(["status" => "error", "message" => "Datas inválidas"]);
    exit;
}

$sql = "SELECT id, produto, quantidade, preco, nome_usuario, data 
        FROM vendas 
        WHERE DATE(data) BETWEEN ? AND ? 
        ORDER BY data DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $data_inicio, $data_fim);
$stmt->execute();
$result = $stmt->get_result();

$vendas = [];
while ($row = $result->fetch_assoc()) {
    $vendas[] = $row;
}

echo json_encode(["status" => "success", "vendas" => $vendas]);

$conn->close();
?>
