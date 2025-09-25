<?php

require_once(__DIR__ . "/../dao/TipoTurismoDAO.php");

class TipoTurismoController {

    private TipoTurismoDAO $tipoTurismoDAO;

    public function __construct() {
        $this->tipoTurismoDAO = new TipoTurismoDAO();
    }

    public function listar() {
        return $this->tipoTurismoDAO->listar();
    }
}
