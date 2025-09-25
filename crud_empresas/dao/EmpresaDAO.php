<?php

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Empresas.php");
require_once(__DIR__ . "/../model/TipoTurismo.php");
require_once(__DIR__ . "/../model/Cidade.php");

class EmpresaDAO {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();
    }

    public function listar() {
        $sql = "SELECT e.*,     
                       t.id AS id_tipo, t.nome AS nome_tipo, 
                       c.id AS id_cidade, c.nome AS nome_cidade
                FROM empresas e
                JOIN tipo_turismo t ON e.id_tipo = t.id
                JOIN cidades c ON e.id_cidade = c.id
                ORDER BY e.nome";

        $stm = $this->conexao->prepare($sql);
        $stm->execute();
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);

        return $this->map($result);
    }

    public function buscarPorId(int $id) {
        $sql = "SELECT e.*, 
                       t.id AS id_tipo, t.nome AS nome_tipo, 
                       c.id AS id_cidade, c.nome AS nome_cidade
                FROM empresas e
                JOIN tipo_turismo t ON e.id_tipo = t.id
                JOIN cidades c ON e.id_cidade = c.id
                WHERE e.id = ?
                LIMIT 1";

        $stm = $this->conexao->prepare($sql);
        $stm->execute([$id]);
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);

        $empresas = $this->map($result);

        return count($empresas) > 0 ? $empresas[0] : NULL;
    }

    public function inserir(Empresa $empresa) {
        try {
            $sql = "INSERT INTO empresas (nome, descricao, telefone, email, id_tipo, id_cidade)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stm = $this->conexao->prepare($sql);
            $stm->execute([
                $empresa->getNome(),
                $empresa->getDescricao(),
                $empresa->getTelefone(),
                $empresa->getEmail(),
                $empresa->getTipo()->getId(),
                $empresa->getCidade()->getId()
            ]);
            return NULL;
        } catch(PDOException $e) {
            return $e;
        }
    }

    public function alterar(Empresa $empresa) {
        try {
            $sql = "UPDATE empresas
                       SET nome = ?, descricao = ?, telefone = ?, email = ?, id_tipo = ?, id_cidade = ?
                     WHERE id = ?";
            $stm = $this->conexao->prepare($sql);
            $stm->execute([
                $empresa->getNome(),
                $empresa->getDescricao(),
                $empresa->getTelefone(),
                $empresa->getEmail(),
                $empresa->getTipo()->getId(),
                $empresa->getCidade()->getId(),
                $empresa->getId()
            ]);
            return NULL;
        } catch(PDOException $e) {
            return $e;
        }
    }

    public function excluirPorId(int $id) {
        try {
            $sql = "DELETE FROM empresas WHERE id = :id";
            $stm = $this->conexao->prepare($sql);
            $stm->bindValue("id", $id);
            $stm->execute();
            return NULL;
        } catch(PDOException $e) {
            return $e;
        }
    }

    private function map(array $result) {
        $empresas = [];
        foreach($result as $r) {
            $empresa = new Empresa();
            $empresa->setId($r["id"]);
            $empresa->setNome($r["nome"]);
            $empresa->setDescricao($r["descricao"]);
            $empresa->setTelefone($r["telefone"]);
            $empresa->setEmail($r["email"]);

            $tipo = new TipoTurismo();
            $tipo->setId($r["id_tipo"]);
            $tipo->setNome($r["nome_tipo"]);
            $empresa->setTipo($tipo);

            $cidade = new Cidade();
            $cidade->setId($r["id_cidade"]);
            $cidade->setNome($r["nome_cidade"]);
            $empresa->setCidade($cidade);

            $empresas[] = $empresa;
        }
        return $empresas;
    }
}
