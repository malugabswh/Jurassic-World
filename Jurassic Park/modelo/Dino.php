<?php

abstract class Dino {

    protected INT $ID;
    protected STRING $Nome_Dino;
    protected STRING $Epoca_Dino;
    protected STRING $Alimentacao_Dino;
    protected FLOAT $Peso_Dino;
    protected INT $Comprimento_Dino;

    public function __construct(string $Nome_Dino, string $Epoca_Dino, string $Alimentacao_Dino, float $Peso_Dino, int $Comprimento_Dino)
    {
        $this->Nome_Dino = $Nome_Dino;
        $this->Epoca_Dino = $Epoca_Dino;
        $this->Alimentacao_Dino = $Alimentacao_Dino;
        $this->Peso_Dino = $Peso_Dino;
        $this->Comprimento_Dino = $Comprimento_Dino;

    }

    public function getEpoca()
    {
     return $this->Epoca_Dino;
    }


    // GETTERS

    public function getID() {
        return $this->ID;
    }

    public function getNome_Dino() {
        return $this->Nome_Dino;
    }

    public function getEpoca_Dino() {
        return $this->Epoca_Dino;
    }

    public function getAlimentacao_Dino() {
        return $this->Alimentacao_Dino;
    }

    public function getPeso_Dino() {
        return $this->Peso_Dino;
    }

    public function getComprimento_Dino() {
        return $this->Comprimento_Dino;
    }


    // SETTERS

    public function setID(int $ID) {
        $this->ID= $ID;
    }

    public function setNome_Dino(string $Nome_Dino) {
        $this->Nome_Dino = $Nome_Dino;
    }

    public function setEpoca_Dino(string $Epoca_Dino) {
        $this->Epoca_Dino = $Epoca_Dino;
    }

    public function setAlimentacao_Dino(string $Alimentacao_Dino) {
        $this->Alimentacao_Dino = $Alimentacao_Dino;
    }

    public function setPeso_Dino(float $Peso_Dino) {
        $this->Peso_Dino = $Peso_Dino;
    }

    public function setComprimento_Dino(string $Comprimento_Dino) {
        $this->Comprimento_Dino = $Comprimento_Dino;
    }

}

