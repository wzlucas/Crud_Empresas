<?php

require_once(__DIR__ . "/../../model/Empresas.php");
require_once(__DIR__ . "/../../controller/EmpresaController.php");

$msgErro = "";
$empresa = null;

// Receber os dados do formulário
if(isset($_POST['nome'])) {
    $nome      = trim($_POST['nome']) ? trim($_POST['nome']) : NULL;
    $descricao = trim($_POST['descricao']) ? trim($_POST['descricao']) : NULL;
    $telefone  = trim($_POST['telefone']) ? trim($_POST['telefone']) : NULL;
    $email     = trim($_POST['email']) ? trim($_POST['email']) : NULL;
    $idTipo    = is_numeric($_POST['tipo']) ? $_POST['tipo'] : NULL;
    $idCidade  = is_numeric($_POST['cidade']) ? $_POST['cidade'] : NULL;

    // Criar um objeto Empresa para persistir
    $empresa = new Empresa();
    $empresa->setId(0);
    $empresa->setNome($nome);
    $empresa->setDescricao($descricao);
    $empresa->setTelefone($telefone);
    $empresa->setEmail($email);

    if($idTipo) {
        $tipo = new TipoTurismo();
        $tipo->setId($idTipo);
        $empresa->setTipo($tipo);
    } else {
        $empresa->setTipo(NULL);
    }

    if($idCidade) {
        $cidade = new Cidade();
        $cidade->setId($idCidade);
        $empresa->setCidade($cidade);
    } else {
        $empresa->setCidade(NULL);
    }

    // Chamar o controller para inserir
    $empresaCont = new EmpresaController();
    $erros = $empresaCont->inserir($empresa);

    if(!$erros) {
        header("location: listar.php");
    } else {
        $msgErro = implode("<br>", $erros);
    }
}

include_once(__DIR__ . "/form.php");
