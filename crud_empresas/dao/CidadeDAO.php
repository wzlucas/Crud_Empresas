<?php

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Cidade.php");

class CidadeDAO {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();        
    }

    public function listar() {
        $sql = "SELECT * FROM cidades ORDER BY nome";
        $stm = $this->conexao->prepare($sql);
        $stm->execute();
        $resultado = $stm->fetchAll();

        return $this->map($resultado);
    }

    private function map($resultado) {
        $cidades = array();
        foreach($resultado as $r) {
            $cidade = new Cidade();
            $cidade->setId($r['id']);
            $cidade->setNome($r['nome']);

            array_push($cidades, $cidade);
        }
        return $cidades;        
    }
}
