<?php

require_once(__DIR__ . "/../dao/CidadeDAO.php");

class CidadeController {

    private CidadeDAO $cidadeDAO;

    public function __construct() {
        $this->cidadeDAO = new CidadeDAO();
    }

    public function listar() {
        return $this->cidadeDAO->listar();
    }
}

