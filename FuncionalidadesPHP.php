php<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo da Média - 3 Notas</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
            font-size: 1.5rem;
        }
        .form-area {
            padding: 30px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #495057;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
        }
        button {
            margin-top: 25px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
        }
        button:hover {
            background-color: #0056b3;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            border-radius: 6px;
            text-align: center;
            font-size: 1.1rem;
        }
        .erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cálculo da Média de 3 Notas</h1>

        <div class="form-area">
            <form method="POST">
                <label for="nota1">Nota 1:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota1" name="nota1" placeholder="Ex: 7.5" required value="<?php echo isset($_POST['nota1']) ? $_POST['nota1'] : ''; ?>">

                <label for="nota2">Nota 2:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota2" name="nota2" placeholder="Ex: 8.0" required value="<?php echo isset($_POST['nota2']) ? $_POST['nota2'] : ''; ?>">

                <label for="nota3">Nota 3:</label>
                <input type="number" step="0.1" min="0" max="10" id="nota3" name="nota3" placeholder="Ex: 6.5" required value="<?php echo isset($_POST['nota3']) ? $_POST['nota3'] : ''; ?>">

                <button type="submit">Calcular Média</button>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Captura e valida as notas
                $nota1 = floatval($_POST['nota1']);
                $nota2 = floatval($_POST['nota2']);
                $nota3 = floatval($_POST['nota3']);

                // Validação: notas entre 0 e 10
                if ($nota1 >= 0 && $nota1 <= 10 && $nota2 >= 0 && $nota2 <= 10 && $nota3 >= 0 && $nota3 <= 10) {
                    $media = ($nota1 + $nota2 + $nota3) / 3;
                    $media_formatada = number_format($media, 2);

                    // Status de aprovação
                    $status = $media >= 6.0 ? "Aprovado" : "Reprovado";
                    $classe = $media >= 6.0 ? "sucesso" : "erro";

                    echo "<div class='resultado $classe'>";
                    echo "<strong>Média: $media_formatada</strong><br>";
                    echo "<strong>Situação: $status</strong>";
                    echo "</div>";
                } else {
                    echo "<div class='resultado erro'>";
                    echo "<strong>Erro:</strong> Todas as notas devem estar entre 0 e 10!";
                    echo "</div>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>