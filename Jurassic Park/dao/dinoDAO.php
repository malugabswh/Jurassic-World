<?php

require_once(__DIR__ . "/../modelo/Dino.php");
require_once(__DIR__ . "/../modelo/Triassico.php");
require_once(__DIR__ . "/../modelo/Jurassico.php");
require_once(__DIR__ . "/../modelo/Cretaceo.php");
require_once(__DIR__ . "/../util/conexao.php");

class DinoDAO
{

    public function inserirDino(Dino $Dino)
    {
        $sql = "INSERT INTO Dino_Dados 
                (Nome_Dino, Epoca_Dino, Peso_Dino, Alimentacao_Dino, Comprimento_Dino)          
            VALUES (?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(array(
            $Dino->getNome_Dino(),
            $Dino->getEpoca_Dino(),
            $Dino->getPeso_Dino(),
            $Dino->getAlimentacao_Dino(),
            $Dino->getComprimento_Dino()
        ));
    }

    public function removerDino(int $id)
    {

        $sql = "DELETE FROM Dino_Dados WHERE ID = ?";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(array($id));

        return $stm->rowCount() > 0;
    }


public function listarTodos()
{
    $sql = "SELECT * FROM Dino_Dados";

    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute();

    $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

    return $this->mapear($dados);
}


public function listarPorEpoca(string $epoca)
{
    $sql = "SELECT * FROM Dino_Dados WHERE Epoca_Dino = ?";

    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute(array($epoca));

    $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

    return $this->mapear($dados);
}


public function listarPorAlimentacao(string $alimentacao)
{
    $sql = "SELECT * FROM Dino_Dados WHERE Alimentacao_Dino = ?";

    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute(array($alimentacao));

    $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

    return $this->mapear($dados);
}


    public function buscarPorID(int $id)
    {
        $sql = "SELECT * FROM Dino_Dados WHERE ID = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array($id));

        $dados = $stm->fetchAll(PDO::FETCH_ASSOC);

        if (count($dados) == 0) {
            return null;
        }

        $dinos = $this->mapear($dados);

        return $dinos[0];
    }

    public function mapear(array $dados)
    {

        $dinos = [];

        foreach ($dados as $d) {

            $Epoca_Dino = $d["Epoca_Dino"];

            $dino = null;

            if ($Epoca_Dino == "Triassico") {
                $dino = new Triassico(
                    $d["Nome_Dino"],
                    $d["Epoca_Dino"],
                    $d["Alimentacao_Dino"],
                    $d["Peso_Dino"],
                    $d["Comprimento_Dino"]
                );
            }

            else if ($Epoca_Dino == "Jurassico") {
                $dino = new Jurassico(
                    $d["Nome_Dino"],
                    $d["Epoca_Dino"],
                    $d["Alimentacao_Dino"],
                    $d["Peso_Dino"],
                    $d["Comprimento_Dino"]
                );
            }
            else if ($Epoca_Dino == "Cretaceo") {
                $dino = new Cretaceo(
                    $d["Nome_Dino"],
                    $d["Epoca_Dino"],
                    $d["Alimentacao_Dino"],
                    $d["Peso_Dino"],
                    $d["Comprimento_Dino"]
                );
            }

            else {
                continue;
            }

            $dino->setID($d["ID"]);

            array_push($dinos, $dino);

        }

        return $dinos;
    }
}
