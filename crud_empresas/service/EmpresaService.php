<?php

require_once(__DIR__ . "/../model/Empresas.php");

class EmpresaService {

    public function validarEmpresa(Empresa $empresa) {
        $erros = array();

        if(! $empresa->getNome()) {
            array_push($erros, "Informe o nome da empresa!");
        }

        if(! $empresa->getDescricao()) {
            array_push($erros, "Informe a descrição da empresa!");
        }

        if(! $empresa->getTelefone()) {
            array_push($erros, "Informe o telefone da empresa!");
        }

        if(! $empresa->getEmail()) {
            array_push($erros, "Informe o email da empresa!");
        }

        if(! $empresa->getTipo()) {
            array_push($erros, "Informe o tipo de turismo!");
        }

        if(! $empresa->getCidade()) {
            array_push($erros, "Informe a cidade da empresa!");
        }

        return $erros;
    }
}
