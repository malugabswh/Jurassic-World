
<?php

echo "=====================================\n";
echo "       MUSEU DE DINOSSAUROS\n";
echo "=====================================\n";

echo "\n========== MENU PRINCIPAL ==========\n";
echo "1 - Adicionar um dino\n";
echo "2 - Remover um dino\n";
echo "3 - Mostrar dinossauros\n";
echo "4 - Sair\n";

echo "\nEscolha uma opção: ";

$opcao = readline();

switch ($opcao) {

    case 1:
        echo "\nADICIONAR UM DINO\n";
        break;

    case 2:
        echo "\nREMOVER UM DINO\n";
        break;

    case 3:

        echo "\n====== MOSTRAR DINOSSAUROS ======\n";
        echo "1 - Listar por época\n";
        echo "2 - Listar por alimentação\n";
        echo "3 - Listar por nome específico\n";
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
                break;

            case 2:
                echo "\n====== TIPO DE ALIMENTAÇÃO ======\n";
                echo "1 - Carnívoro\n";
                echo "2 - Herbívoro\n";
                echo "3 - Voltar\n";
                break;

            case 3:
                echo "\nLISTAR POR NOME ESPECÍFICO\n";
                break;

            case 4:
                echo "\nLISTANDO TODOS OS DINOSSAUROS\n";
                break;

            case 5:
                echo "\nVoltando ao menu principal...\n";
                break;

            default:
                echo "\nOpção inválida!\n";
        }

        break;

    case 4:
        echo "\nEncerrando o Dino Database...\n";
        break;

    default:
        echo "\nOpção inválida!\n";
}

?>
