<?php

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";
$sql = "SELECT * FROM tb_produtos WHERE nome LIKE :pesquisa";
$consulta = $conexao->prepare($sql);
$consulta->execute(["pesquisa" => "%" . $pesquisa . "%"]);
$resultado = $consulta;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Produtos | Estoque Fácil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Estoque Fácil</h1>
        <p class="subtitulo">Produtos cadastrados na loja</p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Digite o nome do produto">
                <button type="submit">🔎Pesquisar</button>
                <a href="listar.php">Limpar</a>
                <br><br>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Ação</th>
                    </tr>

                    <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id"]; ?></td>

                        <td>
                            <?php if ($produto["imagem"]):  ?>
                            <img width="70px" src="uploads/<?= $produto["imagem"] ?>" <?php else: ?> <span>Sem
                            imagem</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["categoria"]); ?></td>
                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
                        <td><?php echo $produto["qtd"]; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $produto["id"]; ?>">
                                Editar
                            </a>
                            |
                            <a href="excluir.php?id=<?php echo $produto["id"]; ?>"
                                onclick="return confirm ('Deseja mesmo excluir esse produto?')">
                                Excluir
                            </a>
                        </td>

                    </tr>

                    <?php } ?>

                </table>

                <a href="cadastrar.html" class="botao">Voltar</a>

        </div>


    </div>

</body>

</html>