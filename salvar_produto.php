<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados do Produto Salvos</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #e493fa;
            color: #000;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px;
            text-align: center;
        }

        h2 {
            color: #7f49a3;
        }

        .back-button {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #7f49a3;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

        .dark-mode {
            background-color: #4f195e;
            color: #eee;
        }

        .dark-mode .container {
            background-color: #33133f;
            color: #eee;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .dark-mode h2 {
            color: #a87dc2;
        }
    </style>
</head>
<body>
    <a href="cadastro_produto.html" class="back-button">Voltar</a>
    <div class="container">
        <h2>Dados do Produto Cadastrados:</h2>
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<p><strong>Nome do Produto:</strong> " . $_POST["nome_produto"] . "</p>";
                echo "<p><strong>Descrição:</strong> " . $_POST["descricao"] . "</p>";
                echo "<p><strong>Preço:</strong> " . $_POST["preco"] . "</p>";
            } else {
                echo "<p>Nenhum dado foi recebido.</p>";
            }
        ?>
    </div>

    <script>
        const body = document.body;
        const modoEscuroBotao = document.querySelector('#modo-escuro'); // Se você adicionar o botão aqui

        if (modoEscuroBotao) {
            modoEscuroBotao.addEventListener('click', () => {
                body.classList.toggle('dark-mode');
            });
        }
    </script>
</body>
</html>