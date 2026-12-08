<?php

require_once("modelo/Dino.php");
require_once("modelo/Triassico.php");
require_once("modelo/Jurassico.php");
require_once("modelo/Cretaceo.php");
require_once("dao/dinoDAO.php");
require_once("util/conexao.php");


function listarDinos($dinos)
{
    if (empty($dinos)) {
        echo "\nNenhum dinossauro encontrado!\n";
        return;
    }

    foreach ($dinos as $dino) {

        echo "\n------------------------------\n";
        echo "ID: " . $dino->getID() . "\n";
        echo "Nome: " . $dino->getNome_Dino() . "\n";
        echo "Época: " . $dino->getEpoca_Dino() . "\n";
        echo "Alimentação: " . $dino->getAlimentacao_Dino() . "\n";
        echo "Peso: " . $dino->getPeso_Dino() . " kg\n";
        echo "Comprimento: " . $dino->getComprimento_Dino() . " metros\n";
        echo "------------------------------\n";
    }
}


//Testar a conexão com o banco de dados
// require_once("util/Conexao.php");

// $conexao = Conexao::getConexao();
// print_r($conexao);
// exit;

do {

    echo "=====================================\n";
    echo "       MUSEU DE DINOSSAUROS\n";
    echo "=====================================\n";

    echo "\n========== MENU PRINCIPAL ==========\n";
    echo "1 - Adicionar um Dinossauro\n";
    echo "2 - Remover um dino\n";
    echo "3 - Mostrar dinossauros\n";
    echo "4 - Sair\n";

    echo "\nEscolha uma opção: ";

    $opcao = readline();

    switch ($opcao) {

        case 1:
            //ADICIONAR DINOSSAURO
            echo "\nAdiciona um dinossauro\n";

            $nome = readline("Informe o nome do dinossauro: ");
            $alimentacao = readline("Informe a alimentação do dinossauro: ");
            $peso = readline("Informe o peso do dinossauro: ");
            $comprimento = readline("Informe o comprimento do dinossauro: ");

            echo "\n========== ÉPOCAS JURASSICAS ==========\n";
            echo "1 - Adicionar um Dinossauro do Triassíco\n";
            echo "2 - Adicionar um Dinossauro do Jurassíco\n";
            echo "3 - Adicionar um Dinossauro do Cretáceo\n";
            echo "4 - Voltar\n";

            $opcao = readline();

            $dinoDAO = new DinoDAO();

            switch ($opcao) {

                case 1:
                    //Adicioando Dinossauro Triassico
                    $dino = new Triassico($nome, "Triassico", $alimentacao, $peso, $comprimento);

                    $dinoDAO->inserirDino($dino);

                    echo "Dinossauro inserido!!!\n\n";

                    break;


                case 2:
                    //Adicionando Dinossauro Jurassico
                    $dino = new Jurassico($nome, "Jurassico", $alimentacao, $peso, $comprimento);

                    $dinoDAO->inserirDino($dino);

                    echo "Dinossauro inserido!!!\n\n";

                    break;

                case 3:
                    //Adicionando Dinossauro Creataceo
                    $dino = new Cretaceo($nome, "Cretaceo", $alimentacao, $peso, $comprimento);

                    $dinoDAO->inserirDino($dino);

                    echo "Dinossauro inserido!!!\n\n";

                    break;

                case 4:
                    //Voltar
                    echo "Volando\n\n";
                    break;
            }
            break;

        case 2:
            echo "\nRemover um dinossauro\n";

            echo "Informe o ID do dinossauro que deseja remover: ";
            $id = readline();

            if(!ctype_digit($id) || (int) $id < 0){
                echo "\n\nID inválido!\n";
                break;
            }

            $dinoDAO = new DinoDAO();

            $dino = $dinoDAO->buscarPorID((int)$id);

            if($dino == null){
                echo "\n\n Dinossauro não encontrado\n\n";
                break;
            }

            echo "Você deseja remover o dinossauro: " . $dino->getNome_Dino() . "?\n";

            $confirmacao = readline("Digite S para confirmar ou N para cancelar\n\n");

            if (strtoupper($confirmacao) == "S"){

                if ($dinoDAO->removerDino((int) $id)) {
                    echo "\n\nDinossauro removido com sucesso!!\n\n";
                }

            }else {
                echo "\n\n Remoção cancelada\n\n";
            }

            break;

        

        case 3:

            $dinoDAO = new DinoDAO();

            echo "\n====== MOSTRAR DINOSSAUROS ======\n";
            echo "1 - Listar por época\n";
            echo "2 - Listar por alimentação\n";
            echo "3 - Listar por ID\n";
            echo "4 - Listar todos\n";
            echo "5 - Voltar\n";

            $mostrar = readline("\nEscolha uma opção: ");

            switch ($mostrar) {

                case 1:

                    echo "\n====== ESCOLHA A ÉPOCA ======\n";
                    echo "1 - Triássico\n";
                    echo "2 - Jurássico\n";
                    echo "3 - Cretáceo\n";
                    echo "4 - Voltar\n";

                    $epoca = readline("\nEscolha uma opção: ");

                    $epocas = [
                        1 => "Triassico",
                        2 => "Jurassico",
                        3 => "Cretaceo"
                    ];

                    if (isset($epocas[$epoca])) {

                        $dinos = $dinoDAO->listarPorEpoca($epocas[$epoca]);

                        listarDinos($dinos);

                    } elseif ($epoca == 4) {

                        echo "\nVoltando...\n";

                    } else {

                        echo "\nOpção inválida!\n";

                    }

                    break;

                case 2:

                    echo "\n====== TIPO DE ALIMENTAÇÃO ======\n";
                    echo "1 - Carnívoro\n";
                    echo "2 - Herbívoro\n";

                    $alimentacoes = [
                        1 => "Carnivoro",
                        2 => "Herbivoro"
                    ];

                    $alimentacao = readline("\nEscolha uma opção: ");

                    if (isset($alimentacoes[$alimentacao])) {

                        $dinos = $dinoDAO->listarPorAlimentacao(
                            $alimentacoes[$alimentacao]
                        );

                        listarDinos($dinos);

                    } else {

                        echo "\nOpção inválida!\n";

                    }

                    break;

                case 3:

                    $id = readline("\nDigite o ID do dinossauro: ");

                    if (!ctype_digit($id) || (int)$id <= 0) {
                        echo "\nID inválido!\n";
                        break;
                    }

                    $dino = $dinoDAO->buscarPorID((int)$id);

                    if ($dino == null) {

                        echo "\nDinossauro não encontrado!\n";

                    } else {

                        listarDinos([$dino]);

                    }

                    break;

                case 4:

                    $dinos = $dinoDAO->listarTodos();

                    listarDinos($dinos);

                    break;

                case 5:

                    echo "\nVoltando ao menu principal...\n";

                    break;

                default:

                    echo "\nOpção inválida!\n";

                    break;
            }

            break;


        case 4:
            echo "\n- Encerrando -\n";
            break;

        default:
            echo "\n- Opção inválida -\n";
    }
} while ($opcao != 4);
