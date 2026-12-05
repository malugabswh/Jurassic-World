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

}
