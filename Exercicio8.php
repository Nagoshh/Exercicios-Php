<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8 - Sequência e Produto</title>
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
        .sequence {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }
        .number-item {
            background: #667eea;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 1.1em;
        }
        .product-display {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <h1>Exercício 8: Sequência e Produto</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo que leia um número e imprima todos os números de 1 até ele e o seu produto (fatorial).</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="numero">Digite um número:</label>
                <input type="number" id="numero" name="numero" min="1" max="100" required>
            </div>
            <input type="submit" value="Calcular Sequência e Produto">
        </form>

        <?php
        if ($_POST) {
            $numero = (int)$_POST['numero'];
            $produto = 1;

            echo "<div class='result'>";
            echo "<h3>Sequência de 1 até $numero:</h3>";
            echo "<div class='sequence'>";
            
            for ($i = 1; $i <= $numero; $i++) {
                echo "<div class='number-item'>$i</div>";
                $produto *= $i;
            }
            
            echo "</div>";
            echo "<div class='product-display'>";
            echo "Produto (Fatorial): $produto";
            echo "</div>";
            
            // Mostrar o cálculo
            echo "<p><strong>Cálculo:</strong> ";
            for ($i = 1; $i <= $numero; $i++) {
                echo $i;
                if ($i < $numero) echo " × ";
            }
            echo " = $produto</p>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>