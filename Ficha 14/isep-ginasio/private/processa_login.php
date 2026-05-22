<?php
require_once __DIR__ . '/includes/funcoes.php';
start_session();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ' . BASE_URL . '/public/login.php');
    return;
}

$username = isset($_POST['text_username']) ? trim($_POST['text_username']) : '';
$password = isset($_POST['text_password']) ? trim($_POST['text_password']) : '';

$validation_errors = [];

if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
    $validation_errors[] = 'O username tem que ser um email válido.';
}

if (strlen($username) < 5 || strlen($username) > 50) {
    $validation_errors[] = 'O username deve ter entre 5 e 50 caracteres.';
}

if (strlen($password) < 6 || strlen($password) > 12) {
    $validation_errors[] = 'A password deve ter entre 6 e 12 caracteres.';
}

if (!empty($validation_errors)) {
    $_SESSION['validation_errors'] = $validation_errors;
    header('Location: ' . BASE_URL . '/public/login.php');
    return;
}

try {
    $ligacao = new PDO(
        "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DATABASE . ";charset=utf8",
        MYSQL_USERNAME,
        MYSQL_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $comando = $ligacao->prepare("
        SELECT *, AES_DECRYPT(name, :chave) AS email
        FROM agents
        WHERE AES_DECRYPT(name, :chave) = :u
    ");
    $comando->execute([
        ':chave' => MYSQL_AES_KEY,
        ':u' => $username
    ]);
    $agente = $comando->fetch(PDO::FETCH_OBJ);

    if (!$agente || $password !== $agente->passwrd) {
        $_SESSION['server_error'] = 'Login inválido';
        header('Location: ' . BASE_URL . '/public/login.php');
        return;
    }

    $stmt = $ligacao->prepare("UPDATE agents SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$agente->id]);

    $_SESSION['utilizador'] = $agente->email;
    $_SESSION['profile'] = $agente->profile;

    header('Location: home.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['server_error'] = 'Erro ao ligar à base de dados.';
    header('Location: ' . BASE_URL . '/public/login.php');
    return;
}
