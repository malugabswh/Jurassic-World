<?php

require_once("Dino.php");

class Jurassico extends Dino 
{

    public function __construct(string $Nome_Dino, string $Epoca_Dino, string $Alimentacao_Dino, float $Peso_Dino, int $Comprimento_Dino)
    {
        return parent::__construct($Nome_Dino, $Epoca_Dino, $Alimentacao_Dino, $Peso_Dino, $Comprimento_Dino);

        $this->Epoca_Dino = "Jurassico";
    }
}