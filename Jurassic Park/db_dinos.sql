create database Dino_Banco;
use Dino_Banco;

create table Dino_Dados(
	ID INT AUTO_INCREMENT NOT NULL,
    Nome_Dino VARCHAR(100) NOT NULL,
    Epoca_Dino VARCHAR(100) NOT NULL,
    Alimentacao_Dino VARCHAR(100) NOT NULL,
    Peso_Dino FLOAT NOT NULl,
    Comprimento_Dino INT NOT NULL,
    
    CONSTRAINT Pk_Dino PRIMARY KEY (ID)
);

