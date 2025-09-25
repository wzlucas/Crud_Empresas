<?php

require_once(__DIR__ . "/../dao/EmpresaDAO.php");
require_once(__DIR__ . "/../model/Empresas.php");
require_once(__DIR__ . "/../service/EmpresaService.php");

class EmpresaController {

    private EmpresaDAO $empresaDAO;
    private EmpresaService $empresaService;

    public function __construct() {
        $this->empresaDAO = new EmpresaDAO();
        $this->empresaService = new EmpresaService();
    }

    public function listar() {
        return $this->empresaDAO->listar();
    }

    public function buscarPorId(int $id) {
        return $this->empresaDAO->buscarPorId($id);
    }

    public function inserir(Empresa $empresa) {
        $erros = $this->empresaService->validarEmpresa($empresa);
        if (count($erros) > 0) 
            return $erros;

        $erro = $this->empresaDAO->inserir($empresa);
        if ($erro) {
            array_push($erros, "Erro ao salvar a empresa!");
            if (AMB_DEV)
                array_push($erros, $erro->getMessage());
        }

        return $erros;
    }

    public function alterar(Empresa $empresa) {
        $erros = $this->empresaService->validarEmpresa($empresa);
        if (count($erros) > 0) 
            return $erros;

        $erro = $this->empresaDAO->alterar($empresa);
        if ($erro) {
            array_push($erros, "Erro ao atualizar a empresa!");
            if (AMB_DEV)
                array_push($erros, $erro->getMessage());
        }

        return $erros;
    }

    public function excluirPorId(int $id) {
        $erros = array();

        $erro = $this->empresaDAO->excluirPorId($id);
        if ($erro) {
            array_push($erros, "Erro ao excluir a empresa!");
            if (AMB_DEV)
                array_push($erros, $erro->getMessage());
        }

        return $erros;
    }
}
