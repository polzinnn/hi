<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados da OS Salvos</title>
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
    <a href="cadastro_os.html" class="back-button">Voltar</a>
    <div class="container">
        <h2>Dados da Ordem de Serviço Salvos:</h2>
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<p><strong>Número da OS:</strong> " . $_POST["numero_os"] . "</p>";
                echo "<p><strong>Nome do Cliente:</strong> " . $_POST["nome_cliente"] . "</p>";
                echo "<p><strong>Telefone:</strong> " . $_POST["telefone_cliente"] . "</p>";
                echo "<p><strong>Data OS:</strong> " . $_POST["data_os"] . "</p>";
                echo "<p><strong>Data Prev. Término:</strong> " . $_POST["data_previsao"] . "</p>";
                echo "<p><strong>Tipo de Equipamento:</strong> " . $_POST["tipo_equipamento"] . "</p>";
                echo "<p><strong>Descrição do Problema:</strong> " . $_POST["descricao_problema"] . "</p>";
                echo "<p><strong>Valor do Serviço:</strong> " . $_POST["valor_servico"] . "</p>";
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