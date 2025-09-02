<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

// Conexão com o banco
$host = 'localhost';
$user = 'nunes';
$pass = 'nunes';
$dbname = 'cabazdb';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Erro na conexão.']);
    exit;
}

// Verifica se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método inválido.']);
    exit;
}

// Recebe campos do formulário
$nome = $_POST['nome'] ?? '';
$quantidade = intval($_POST['quantidade'] ?? 0);
$preco = floatval($_POST['preco'] ?? 0);
$caminhoImagem = null;

// Valida campos
if (empty($nome) || $quantidade <= 0 || $preco <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Campos inválidos.']);
    exit;
}

// Lida com a imagem (se enviada)
if (!empty($_FILES['imagem']['tmp_name'])) {
    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $nomeImagem = uniqid('prod_') . '.' . $ext;
    $destino = 'imagens/' . $nomeImagem;

    if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
	$dominio = 'http://localhost/cantinhodedjal'; // Altere para seu domínio real em produção
        $caminhoImagem = $dominio . '/' . $destino;

//        $caminhoImagem = $destino;

    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao salvar imagem.']);
        exit;
    }
}

// Verifica se produto existe
$stmt = $conn->prepare("SELECT id, quantidade FROM produtos WHERE nome = ?");
$stmt->bind_param("s", $nome);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $produto = $result->fetch_assoc();
    $novaQuantidade = $produto['quantidade'] + $quantidade;

    if ($caminhoImagem) {
        $update = $conn->prepare("UPDATE produtos SET quantidade = ?, preco = ?, imagem = ? WHERE id = ?");
        $update->bind_param("idsi", $novaQuantidade, $preco, $caminhoImagem, $produto['id']);
    } else {
        $update = $conn->prepare("UPDATE produtos SET quantidade = ?, preco = ? WHERE id = ?");
        $update->bind_param("idi", $novaQuantidade, $preco, $produto['id']);
    }

    $ok = $update->execute();
    $update->close();
    echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $ok ? 'Estoque atualizado com sucesso.' : 'Erro ao atualizar.']);
} else {
    $insert = $conn->prepare("INSERT INTO produtos (nome, quantidade, preco, imagem) VALUES (?, ?, ?, ?)");
    $insert->bind_param("sids", $nome, $quantidade, $preco, $caminhoImagem);
    $ok = $insert->execute();
    $insert->close();
    echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $ok ? 'Produto adicionado com sucesso.' : 'Erro ao adicionar produto.']);
}

$stmt->close();
$conn->close();
?>
