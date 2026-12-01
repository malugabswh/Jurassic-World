<?php
require_once __DIR__ . '/src/util/Connection.php';
require_once __DIR__ . '/src/modelo/Dinossauro.php';
require_once __DIR__ . '/src/dao/DinossauroDAO.php';

try {
    $dao = new DinossauroDAO(Connection::getConnection());
    do {
        echo "\n=== Museu dos Dinossauros ===\n1 - Cadastrar dinossauro\n2 - Listar todos\n3 - Buscar por ID\n4 - Excluir por ID\n0 - Sair\nEscolha: ";
        $opcao = trim(fgets(STDIN));
        switch ($opcao) {
            case '1':
                echo 'Nome: '; $nome = trim(fgets(STDIN));
                echo 'Espécie: '; $especie = trim(fgets(STDIN));
                echo 'Período geológico: '; $periodo = trim(fgets(STDIN));
                echo 'Dieta (herbívoro/carnívoro/onívoro): '; $dieta = trim(fgets(STDIN));
                echo 'Altura em metros: '; $altura = (float) trim(fgets(STDIN));
                echo 'Peso em kg: '; $peso = (float) trim(fgets(STDIN));
                $dao->inserir(new Dinossauro($nome, $especie, $periodo, $dieta, $altura, $peso));
                echo "Cadastro salvo!\n";
                break;
            case '2':
                $itens = $dao->listarTodos();
                if (!$itens) echo "Nenhum dinossauro cadastrado.\n";
                foreach ($itens as $d) exibir($d);
                break;
            case '3':
                echo 'ID: '; $d = $dao->buscarPorId((int) trim(fgets(STDIN)));
                $d ? exibir($d) : print("Dinossauro não encontrado.\n");
                break;
            case '4':
                echo 'ID para excluir: '; $ok = $dao->excluir((int) trim(fgets(STDIN)));
                echo $ok ? "Registro excluído.\n" : "ID não encontrado.\n";
                break;
            case '0': echo "Até a próxima!\n"; break;
            default: echo "Opção inválida.\n";
        }
    } while ($opcao !== '0');
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro: ' . $e->getMessage() . "\nVerifique a conexão e o banco de dados.\n");
    exit(1);
}

function exibir(array $d): void
{
    printf("ID %d | %s (%s) | %s | %s | altura %.2f m | peso %.2f kg\n",
        $d['id'], $d['nome'], $d['especie'], $d['periodo'], $d['dieta'], $d['altura_m'], $d['peso_kg']);
}
