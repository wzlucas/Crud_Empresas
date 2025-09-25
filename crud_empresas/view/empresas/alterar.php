<?php

require_once(__DIR__ . "/../../model/Empresas.php");
require_once(__DIR__ . "/../../controller/EmpresaController.php");

$msgErro = "";
$empresa = null;

if(isset($_POST['nome'])) {
    // Captura os dados
    $id        = $_POST["id"];
    $nome      = trim($_POST['nome']) ?: NULL;
    $descricao = trim($_POST['descricao']) ?: NULL;
    $telefone  = trim($_POST['telefone']) ?: NULL;
    $email     = trim($_POST['email']) ?: NULL;
    $idTipo    = is_numeric($_POST['tipo']) ? $_POST['tipo'] : NULL;
    $idCidade  = is_numeric($_POST['cidade']) ? $_POST['cidade'] : NULL;

    // Cria objeto
    $empresa = new Empresa();
    $empresa->setId($id);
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

    // Chama controller
    $empresaCont = new EmpresaController();
    $erros = $empresaCont->alterar($empresa);

    if(!$erros) {
        header("location: listar.php");
    } else {
        $msgErro = implode("<br>", $erros);
    }

} else {
    $id = 0;
    if(isset($_GET["id"]))
        $id = $_GET["id"];

    $empresaCont = new EmpresaController();
    $empresa = $empresaCont->buscarPorId($id);

    if(!$empresa) {
        echo "ID da empresa é inválido!<br>";
        echo "<a href='listar.php'>Voltar</a>";
        exit;
    }
}

include_once(__DIR__ . "/form.php");
