<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Ordens de Serviço</title>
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
            max-width: 800px;
        }

        h2 {
            color: #7f49a3;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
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

        .print-button {
            background-color: #7f49a3;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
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

        .dark-mode th {
            background-color: #40204a;
        }

        .dark-mode .print-button,
        .dark-mode .back-button {
            background-color: #7f49a3;
            color: #fff;
        }
    </style>
</head>
<body>
    <a href="cadastro_os.html" class="back-button">Voltar</a>
    <div class="container">
        <h2>Listagem de Ordens de Serviço</h2>
        <?php
            if (!empty($_GET)) {
                echo "<table>";
                echo "<tr><th>Campo</th><th>Valor</th></tr>";
                foreach ($_GET as $key => $value) {
                    echo "<tr><td>" . htmlspecialchars(str_replace('_', ' ', $key)) . "</td><td>" . htmlspecialchars($value) . "</td></tr>";
                }
                echo "</table>";
                echo '<button class="print-button" onclick="imprimirOS()">Imprimir OS</button>';
            } else {
                echo "<p>Nenhuma ordem de serviço cadastrada ainda.</p>";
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

        function imprimirOS() {
            let printWindow = window.open('', '_blank');
            let content = '<html><head><title>Ordem de Serviço</title><style>body { font-family: sans-serif; }</style></head><body><h1>Ordem de Serviço</h1>';
            <?php
                if (!empty($_GET)) {
                    foreach ($_GET as $key => $value) {
                        echo "content += '<p><strong>" . htmlspecialchars(str_replace('_', ' ', $key)) . ":</strong> " . htmlspecialchars($value) . "</p>';";
                    }
                }
            ?>
            content += '</body></html>';
            printWindow.document.write(content);
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>
</html>