<?php
// --------------------------------------------------------------------
// SEGURANÇA: Proteção de acesso à página de inserção
// Este ficheiro deve ser acedido apenas por utilizadores autenticados.
// Caso não exista sessão iniciada, o utilizador será redirecionado para o login.
// --------------------------------------------------------------------
require_once __DIR__ . '/../../includes/funcoes.php';
require_once __DIR__ . '/../../includes/validacoes.php';
redirect_if_not_logged(); // Inicia a sessão (se necessário) e verifica se o utilizador está autenticado

// --------------------------------------------------------------------
// LEITURA DE MENSAGENS DE ERRO E SUCESSO DA SESSÃO
// --------------------------------------------------------------------
$validation_errors = [];
if (!empty($_SESSION['validation_errors'])) {
    $validation_errors = $_SESSION['validation_errors'];
    unset($_SESSION['validation_errors']);
}

$server_error = '';
if (!empty($_SESSION['server_error'])) {
    $server_error = $_SESSION['server_error'];
    unset($_SESSION['server_error']);
}
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/nav.php'; ?> 
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar.php'; ?>

            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-center mt-4">
                    <div class="card w-100 shadow rounded" style="max-width: 1200px;">
                        <div class="card-body">
                            <h2 class="mb-4"><strong><i class="fa-solid fa-users me-2"></i> Inserir novo cliente</strong></h2>
                            <hr>
                            <form action="processa_novo_cliente.php" method="post" novalidate>
                                
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="texto_nome" class="form-label">Nome Completo</label>
                                        <input type="text" class="form-control" id="texto_nome" name="nome_cliente" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="texto_endereco" class="form-label">Morada <small>(NºPorta, Andar)</small></label>
                                        <input type="text" class="form-control" id="texto_endereco" name="morada_cliente">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="texto_cp" class="form-label">Código Postal</label>
                                        <input type="text" class="form-control" id="texto_cp" name="cp_cliente" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="texto_cidade" class="form-label">Cidade</label>
                                        <input type="text" class="form-control" id="texto_cidade" name="cid_cliente" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="texto_cliente" class="form-label">Telefone</label>
                                        <input type="text" class="form-control" id="texto_cliente" name="tel_cliente" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="texto_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="texto_email" name="email_cliente" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Sexo</label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radio_gender" id="radio_m" value="m" checked>
                                                <label class="form-check-label" for="radio_m">Masculino</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radio_gender" id="radio_f" value="f">
                                                <label class="form-check-label" for="radio_f">Feminino</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="texto_dnasc" class="form-label">Data de nascimento</label>
                                        <input type="text" class="form-control" id="texto_dnasc" name="dnasc_cliente" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="texto_estcivil" class="form-label">Estado Civil</label>
                                        <select class="form-select" id="texto_estcivil" name="estaciv_cliente">
                                            <option selected>Escolha uma opção</option>
                                            <option value="solt">Solteiro</option>
                                            <option value="casd">Casado</option>
                                            <option value="ufat">União de Facto</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="texto_SSaude" class="form-label">Sistema de Saúde</label>
                                        <input type="text" class="form-control" id="texto_SSaude" name="campo_opcao" list="sistemasaude">
                                        <datalist id="sistemasaude">
                                            <option value="SNS">
                                            <option value="ADSE">
                                            <option value="SMAS">
                                            <option value="CTT">
                                            <option value="PSP">
                                        </datalist>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="profissao" class="form-label">Profissão</label>
                                        <input type="text" class="form-control" id="profissao" name="profissao_cliente">
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end gap-2 mb-4">
                                    <a href="lista.php" class="btn btn-outline-secondary">
                                        <i class="fa-solid fa-xmark me-1"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-regular fa-floppy-disk me-1"></i> Guardar
                                    </button>
                                </div>
                                
                                <?php if (!empty($validation_errors)) : ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?php foreach ($validation_errors as $error) : ?>
                                            <div><?= htmlspecialchars($error) ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($server_error)) : ?>
                                    <div class="alert alert-danger text-center" role="alert">
                                        <?= htmlspecialchars($server_error) ?>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
<?php include '../../includes/footer.php'; ?>
