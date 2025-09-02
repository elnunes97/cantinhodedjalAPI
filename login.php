<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

session_start();  // Inicia a sessão

header('Content-Type: application/json');

// === 1. Conexão com o banco de dados ===
$servername = "localhost";
$username = "nunes";
$password = "nunes";
$dbname = "cabazdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Erro na conexão: " . $conn->connect_error]);
    exit();
}

// === 2. Recebe os dados do formulário ===
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if (empty($email) || empty($senha)) {
    echo json_encode(["status" => "error", "message" => "Email e senha são obrigatórios"]);
    exit();
}

// === 3. Busca o usuário pelo email (INCLUINDO ID agora) ===
$stmt = $conn->prepare("SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// === 4. Verifica se encontrou o usuário ===
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // === 5. Verifica a senha com hash ===
    if (password_verify($senha, $user['senha'])) {
        // Armazenando os dados do usuário na sessão
        $_SESSION['user'] = [
            "id" => $user['id'],
            "nome" => $user['nome'],
            "email" => $user['email'],
            "tipo" => $user['tipo']
        ];

        echo json_encode([
            "status" => "success",
            "message" => "Usuário autenticado com sucesso",
            "user" => [
                "id" => $user['id'],          // <- ID incluído na resposta
                "nome" => $user['nome'],
                "email" => $user['email'],
                "tipo" => $user['tipo']
            ]
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Senha incorreta"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Usuário não encontrado"
    ]);
}

$stmt->close();
$conn->close();
?>
