<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header('Content-Type: application/json');

$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Erro na conexão: " . $conn->connect_error]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$nome = $data["nome"] ?? '';

if (empty($nome)) {
    echo json_encode(["status" => "error", "message" => "Nome do produto não informado."]);
    exit();
}

$stmt = $conn->prepare("SELECT preco, imagem FROM produtos WHERE nome = ?");
$stmt->bind_param("s", $nome);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "preco" => $row["preco"],
        "imagem" => $row["imagem"] ?? null, // ← Retorna a URL da imagem
    ]);
} else {
    echo json_encode(["status" => "not_found"]);
}

$stmt->close();
$conn->close();
?>
