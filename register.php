<?php
// === Configurações de cabeçalho para CORS e tipo de resposta ===
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Content-Type: application/json');

// === 1. Conexão com o banco de dados ===
$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// === 2. Recebe os dados via POST e aplica trim() ===
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');
$tipo = trim($_POST['tipo'] ?? 'usuario'); // se não vier, assume 'usuario'

// === 3. Validação simples ===
if (empty($nome) || empty($email) || empty($senha) || empty($tipo)) {
    echo json_encode(["status" => "error", "message" => "Todos os campos são obrigatórios"]);
    exit();
}

// === 4. Validação do tipo de usuário ===
if (!in_array($tipo, ['admin', 'usuario'])) {
    echo json_encode(["status" => "error", "message" => "Tipo de usuário inválido"]);
    exit();
}

// === 5. Verifica se o email já está cadastrado ===
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email já registrado"]);
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// === 6. Gera hash seguro da senha ===
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// === 7. Insere o novo usuário com senha e tipo ===
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nome, $email, $senhaHash, $tipo);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Usuário registrado com sucesso"]);
} else {
    echo json_encode(["status" => "error", "message" => "Erro ao registrar usuário"]);
}

$stmt->close();
$conn->close();
?>
