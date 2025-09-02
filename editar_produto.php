<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

// Conexão com o banco
$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Conexão falhou."]));
}

// Verifica método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Método não permitido."]);
    exit;
}

// Recebe os dados
$id = $_POST['id'] ?? null;
$preco = isset($_POST['preco']) ? floatval($_POST['preco']) : null;
$quantidade = isset($_POST['quantidade']) ? intval($_POST['quantidade']) : null;
$caminhoImagem = null;

// Valida ID
if (!$id) {
    echo json_encode(["success" => false, "message" => "ID do produto é obrigatório."]);
    exit;
}

// Lida com nova imagem (se enviada)
if (!empty($_FILES['imagem']['tmp_name'])) {
    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($ext, $permitidas)) {
        echo json_encode(["success" => false, "message" => "Formato de imagem inválido."]);
        exit;
    }

    $nomeImagem = uniqid('prod_') . '.' . $ext;
    $destino = 'imagens/' . $nomeImagem;

    if (!is_dir('imagens')) {
        mkdir('imagens', 0755, true);
    }

    if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
        $dominio = 'http://localhost/cantinhodedjal'; // Em produção, substitua pelo seu domínio
        $caminhoImagem = $dominio . '/' . $destino;
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao salvar imagem."]);
        exit;
    }
}

// Constrói a query dinamicamente
$campos = [];
$params = [];
$tipos = "";

// Adiciona os campos atualizáveis
if ($preco !== null) {
    $campos[] = "preco = ?";
    $params[] = &$preco;
    $tipos .= "d";
}

if ($quantidade !== null) {
    $campos[] = "quantidade = ?";
    $params[] = &$quantidade;
    $tipos .= "i";
}

if ($caminhoImagem) {
    $campos[] = "imagem = ?";
    $params[] = &$caminhoImagem;
    $tipos .= "s";
}

// Se nenhum campo foi enviado
if (empty($campos)) {
    echo json_encode(["success" => false, "message" => "Nenhum dado para atualizar."]);
    exit;
}

// Adiciona o ID no final
$params[] = &$id;
$tipos .= "i";

// Monta SQL
$sql = "UPDATE produtos SET " . implode(", ", $campos) . " WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param($tipos, ...$params);

// Executa
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Produto atualizado com sucesso."]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao atualizar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
