<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - Ordenação Decrescente</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container { 
            background: rgba(255,255,255,0.95); 
            padding: 30px; 
            border-radius: 15px; 
            margin-top: 20px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .back-link { 
            display: inline-block; 
            margin-top: 20px; 
            color: #667eea; 
            text-decoration: none; 
            font-weight: bold;
            padding: 10px 20px;
            border: 2px solid #667eea;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .back-link:hover { 
            background: #667eea;
            color: white;
        }
        h1 {
            color: white;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .result {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
        }
        .numbers {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 10px 0;
        }
        .number-box {
            background: #667eea;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <h1>Exercício 4: Ordenação Decrescente</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Entre com 3 números e imprima-os em ordem decrescente (suponha números diferentes).</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="num1">Primeiro número:</label>
                <input type="number" id="num1" name="num1" step="any" required>
            </div>
            <div class="form-group">
                <label for="num2">Segundo número:</label>
                <input type="number" id="num2" name="num2" step="any" required>
            </div>
            <div class="form-group">
                <label for="num3">Terceiro número:</label>
                <input type="number" id="num3" name="num3" step="any" required>
            </div>
            <input type="submit" value="Ordenar">
        </form>

        <?php
        if ($_POST) {
            $num1 = (float)$_POST['num1'];
            $num2 = (float)$_POST['num2'];
            $num3 = (float)$_POST['num3'];

            echo "<div class='result'>";
            echo "<p>Números originais:</p>";
            echo "<div class='numbers'>";
            echo "<div class='number-box'>$num1</div>";
            echo "<div class='number-box'>$num2</div>";
            echo "<div class='number-box'>$num3</div>";
            echo "</div>";

            $numeros = array($num1, $num2, $num3);
            rsort($numeros);

            echo "<p>Números em ordem decrescente:</p>";
            echo "<div class='numbers'>";
            foreach($numeros as $num) {
                echo "<div class='number-box'>$num</div>";
            }
            echo "</div>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>