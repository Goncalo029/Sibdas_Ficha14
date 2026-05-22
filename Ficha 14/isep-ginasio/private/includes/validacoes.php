<?php

function validar_nome(string $nome): array
{
    $erros = [];

    if (empty(trim($nome))) {
        $erros[] = "O campo Nome é obrigatório.";
    } elseif (preg_match('/\d/', $nome)) {
        $erros[] = "O campo Nome não pode conter números.";
    } elseif (strlen($nome) > 100) {
        $erros[] = "O Nome não pode ter mais de 100 caracteres.";
    }

    return $erros;
}

function validar_email(string $email): array
{
    $erros = [];

    if (empty(trim($email))) {
        $erros[] = "O campo Email é obrigatório.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "O Email introduzido não é válido.";
    } elseif (strlen($email) > 50) {
        $erros[] = "O Email não pode ter mais de 50 caracteres.";
    }

    return $erros;
}

function validar_telefone(string $telefone): array
{
    $erros = [];

    if (empty(trim($telefone))) {
        $erros[] = "O campo Telefone é obrigatório.";
    } elseif (!preg_match('/^\d{9}$/', $telefone)) {
        $erros[] = "O Telefone deve ter exatamente 9 dígitos.";
    }

    return $erros;
}

function validar_cidade(string $cidade): array
{
    return empty(trim($cidade)) ? ["O campo Cidade é obrigatório."] : [];
}

function validar_sexo(string $sexo): array
{
    return in_array($sexo, ['m', 'f']) ? [] : ["O campo Sexo tem um valor inválido."];
}

function validar_data_nascimento(string $data, ?string &$data_formatada = null): array
{
    $erros = [];
    $data_formatada = null;

    if (empty(trim($data))) {
        return ["O campo Data de Nascimento é obrigatório."];
    }

    $data_obj = DateTime::createFromFormat('d/m/Y', $data);
    if ($data_obj === false) {
        $data_obj = DateTime::createFromFormat('Y-m-d', $data);
    }

    if ($data_obj === false) {
        $erros[] = "A Data de Nascimento tem um formato inválido.";
    } else {
        $data_formatada = $data_obj->format('Y-m-d');
    }

    return $erros;
}
