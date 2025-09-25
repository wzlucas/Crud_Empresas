<?php

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/TipoTurismo.php");

class TipoTurismoDAO {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();        
    }

    public function listar() {
        $sql = "SELECT * FROM tipo_turismo ORDER BY nome";
        $stm = $this->conexao->prepare($sql);
        $stm->execute();
        $resultado = $stm->fetchAll();

        return $this->map($resultado);
    }

    private function map($resultado) {
        $tipos = array();
        foreach($resultado as $r) {
            $tipo = new TipoTurismo();
            $tipo->setId($r['id']);
            $tipo->setNome($r['nome']);

            array_push($tipos, $tipo);
        }
        return $tipos;        
    }
}
