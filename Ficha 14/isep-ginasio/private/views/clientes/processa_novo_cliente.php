<?php
require_once __DIR__ . '/../../includes/funcoes.php';
start_session();
redirect_if_not_logged();
require_once __DIR__ . '/../../includes/validacoes.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ' . BASE_URL . '/private/views/clientes/novo.php');
    exit;
}

$nome = isset($_POST['nome_cliente']) ? trim($_POST['nome_cliente']) : '';
$morada = isset($_POST['morada_cliente']) ? trim($_POST['morada_cliente']) : '';
$cidade = isset($_POST['cid_cliente']) ? trim($_POST['cid_cliente']) : '';
$telefone = isset($_POST['tel_cliente']) ? trim($_POST['tel_cliente']) : '';
$email = isset($_POST['email_cliente']) ? trim($_POST['email_cliente']) : '';
$sexo = isset($_POST['radio_gender']) ? trim($_POST['radio_gender']) : '';
$dnasc = isset($_POST['dnasc_cliente']) ? trim($_POST['dnasc_cliente']) : '';
$ssaude = isset($_POST['campo_opcao']) ? trim($_POST['campo_opcao']) : null;

$dnasc_formatada = null;
$validation_errors = array_merge(
    validar_nome($nome),
    validar_email($email),
    validar_telefone($telefone),
    validar_cidade($cidade),
    validar_sexo($sexo),
    validar_data_nascimento($dnasc, $dnasc_formatada)
);

if (!empty($validation_errors)) {
    $_SESSION['validation_errors'] = $validation_errors;
    header('Location: ' . BASE_URL . '/private/views/clientes/novo.php');
    exit;
}

try {
    $ligacao = new PDO(
        "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DATABASE . ";charset=utf8",
        MYSQL_USERNAME,
        MYSQL_PASSWORD
    );
    $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO clientes (nome, sexo, data_nascimento, email, telefone, morada, cidade, cliente_ativo, sistema_saude)
            VALUES (:nome, :sexo, :data_nascimento, :email, :telefone, :morada, :cidade, :cliente_ativo, :sistema_saude)";

    $stmt = $ligacao->prepare($sql);
    $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
    $stmt->bindParam(':sexo', $sexo, PDO::PARAM_STR);
    $stmt->bindParam(':data_nascimento', $dnasc_formatada, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':telefone', $telefone, PDO::PARAM_STR);
    $stmt->bindParam(':morada', $morada, PDO::PARAM_STR);
    $stmt->bindParam(':cidade', $cidade, PDO::PARAM_STR);
    $stmt->bindValue(':cliente_ativo', 1, PDO::PARAM_INT);
    $stmt->bindValue(':sistema_saude', !empty($ssaude) ? $ssaude : null, PDO::PARAM_STR);
    $stmt->execute();

    $ligacao = null;
    $_SESSION['success_message'] = 'Cliente inserido com sucesso!';
    header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
    exit;
} catch (PDOException $err) {
    $ligacao = null;
    $_SESSION['server_error'] = 'Ocorreu um erro ao guardar o cliente. Tente novamente.';
    header('Location: ' . BASE_URL . '/private/views/clientes/novo.php');
    exit;
}
