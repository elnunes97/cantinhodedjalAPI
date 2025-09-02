<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Content-Type: application/json');

$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

// Conecta ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Recebe os dados do POST
$produto = $_POST['produto'] ?? '';
$quantidade = (int) ($_POST['quantidade'] ?? 0);
$preco = (float) ($_POST['preco'] ?? 0);
$usuario_id = isset($_POST['usuario_id']) ? (int)$_POST['usuario_id'] : null;

if (empty($produto) || $quantidade <= 0 || $preco <= 0 || empty($usuario_id)) {
    echo json_encode(["status" => "error", "message" => "Dados inválidos"]);
    exit;
}

// Verifica a quantidade em estoque
$stmt = $conn->prepare("SELECT quantidade FROM produtos WHERE nome = ?");
$stmt->bind_param("s", $produto);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Produto não encontrado"]);
    exit;
}

$row = $result->fetch_assoc();
$quantidadeEstoque = (int)$row['quantidade'];

if ($quantidadeEstoque < $quantidade) {
    echo json_encode(["status" => "error", "message" => "Estoque insuficiente"]);
    exit;
}

// Atualiza o estoque
$stmt = $conn->prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE nome = ?");
$stmt->bind_param("is", $quantidade, $produto);
$stmt->execute();

// Busca o nome do usuário
$stmt = $conn->prepare("SELECT nome FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$nome_usuario = null;

if ($row = $result->fetch_assoc()) {
    $nome_usuario = $row['nome'];
} else {
    $nome_usuario = "Desconhecido"; // fallback
}

// Registra a venda com nome do usuário
$stmt = $conn->prepare("INSERT INTO vendas (produto, quantidade, preco, usuario_id, nome_usuario, data) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sidis", $produto, $quantidade, $preco, $usuario_id, $nome_usuario);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Venda registrada com sucesso"]);
} else {
    echo json_encode(["status" => "error", "message" => "Erro ao registrar venda"]);
}

$conn->close();
?>
