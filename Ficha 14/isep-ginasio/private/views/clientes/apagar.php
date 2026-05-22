<?php
require_once __DIR__ . '/../../includes/funcoes.php';
redirect_if_not_logged();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
    exit;
}

$idClientEncrypted = $_GET['id_cliente'] ?? null;
$idClient = aes_decrypt($idClientEncrypted);

if (!$idClient || !is_numeric($idClient)) {
    header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
    exit;
}

$erro = '';

try {
    $ligacao = new PDO(
        "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DATABASE . ";charset=utf8",
        MYSQL_USERNAME,
        MYSQL_PASSWORD
    );
    $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $ligacao->prepare("SELECT * FROM clientes WHERE id = :id");
    $stmt->bindParam(':id', $idClient, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$cliente) {
        header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
        exit;
    }
} catch (PDOException $err) {
    $erro = "Erro na ligação à base de dados.";
    $cliente = null;
}

$ligacao = null;
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/nav.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar.php'; ?>
            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-center mt-4">
                    <div class="card w-100 shadow rounded text-center p-4" style="max-width: 700px;">
                        <?php if (!empty($erro)) : ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($cliente)) : ?>
                            <div class="text-warning display-4 mb-3">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <p class="mb-2 fs-5">Deseja eliminar o cliente?</p>
                            <h4 class="mb-4"><strong><?= htmlspecialchars($cliente->nome ?? '') ?></strong></h4>
                            <div class="mb-4">
                                <span class="d-block mb-1"><i class="fa-solid fa-at me-2"></i><strong><?= htmlspecialchars($cliente->email ?? '') ?></strong></span>
                                <span class="d-block"><i class="fa-solid fa-phone me-2"></i><strong><?= htmlspecialchars($cliente->telefone ?? '') ?></strong></span>
                            </div>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="lista.php" class="btn btn-outline-secondary px-4">
                                    <i class="fa-solid fa-xmark me-2"></i> Não
                                </a>
                                <a href="confirmar_apagar.php?id_cliente=<?= urlencode($idClientEncrypted) ?>" class="btn btn-danger px-4">
                                    <i class="fa-solid fa-check me-2"></i> Sim
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
<?php include '../../includes/footer.php'; ?>
